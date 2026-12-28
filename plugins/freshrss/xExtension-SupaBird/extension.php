<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/SupaBirdApi.php';

final class SupaBirdExtension extends Minz_Extension {
	/** Networks that can take a post made of a title and a link, without pictures or video. */
	public const NETWORKS = [
		'x' => 'X',
		'linkedin' => 'LinkedIn',
		'threads' => 'Threads',
		'bluesky' => 'Bluesky',
	];

	public const DEFAULT_TEMPLATE = "{title}\n\n{link}";

	/** @var list<array{id:string,name:string}> */
	public array $socialSets = [];

	public string $socialSetsError = '';

	#[\Override]
	public function init(): void {
		parent::init();
		$this->registerTranslates();
		$this->registerController('supabird');

		if (FreshRSS_Auth::hasAccess()) {
			$this->registerHook(Minz_HookType::JsVars, [$this, 'jsVars']);
			Minz_View::appendStyle($this->getFileUrl('supabird.css'));
			Minz_View::appendScript($this->getFileUrl('supabird.js'));
		}
	}

	/**
	 * What the script needs to know. The API key never leaves the server.
	 *
	 * @param array<string,mixed> $vars
	 * @return array<string,mixed>
	 */
	public function jsVars(array $vars): array {
		$texts = [];
		foreach (['save', 'schedule', 'schedule_title', 'schedule_when', 'schedule_confirm', 'cancel', 'sending', 'failed', 'no_time'] as $key) {
			$texts[$key] = _t('ext.supabird.button.' . $key);
		}
		$vars['supabird'] = [
			'url' => Minz_Url::display(['c' => 'supabird', 'a' => 'save'], 'php'),
			'icon' => htmlspecialchars_decode($this->getFileUrl('supabird.svg'), ENT_QUOTES),
			'clock' => htmlspecialchars_decode($this->getFileUrl('clock.svg'), ENT_QUOTES),
			'schedule' => $this->getUserConfigurationBool('schedule') ?? false,
			'shortcut' => $this->getUserConfigurationString('shortcut') ?? '',
			'i18n' => $texts,
		];
		return $vars;
	}

	public function apiKey(): string {
		return $this->getUserConfigurationString('api_key') ?? '';
	}

	public function api(): SupaBirdApi {
		return new SupaBirdApi($this->apiKey());
	}

	public function template(): string {
		return $this->getUserConfigurationString('template') ?? self::DEFAULT_TEMPLATE;
	}

	/** @return list<string> */
	public function networks(): array {
		$saved = $this->getUserConfigurationArray('networks') ?? ['x'];
		$networks = array_values(array_intersect(array_keys(self::NETWORKS), array_filter($saved, 'is_string')));
		return $networks === [] ? ['x'] : $networks;
	}

	#[\Override]
	public function handleConfigureAction(): void {
		parent::handleConfigureAction();
		$this->registerTranslates();

		if (FreshRSS_Auth::requestReauth()) {
			return;
		}

		if (Minz_Request::isPost() && $this->saveSettings() && Minz_Request::paramString('supabird_action') === 'test') {
			$this->testConnection();
		}

		$this->loadSocialSets();
	}

	private function saveSettings(): bool {
		$key = Minz_Request::paramString('api_key', plaintext: true);
		if ($key !== '' && preg_match('/^[\x21-\x7E]{8,200}$/', $key) !== 1) {
			Minz_Request::setBadNotification(_t('ext.supabird.config.bad_key'));
			return false;
		}

		$template = str_replace("\r\n", "\n", Minz_Request::paramString('template', plaintext: true));
		if (mb_strlen($template) > 5000) {
			Minz_Request::setBadNotification(_t('ext.supabird.config.template_long'));
			return false;
		}

		$shortcut = mb_strtolower(Minz_Request::paramString('shortcut', plaintext: true));
		if ($shortcut !== '') {
			$taken = array_map('mb_strtolower', array_values(FreshRSS_Context::userConf()->shortcuts));
			if (preg_match('/^[a-z0-9]$/', $shortcut) !== 1 || in_array($shortcut, $taken, true)) {
				Minz_Request::setBadNotification(_t('ext.supabird.config.bad_shortcut'));
				return false;
			}
		}

		$socialSet = Minz_Request::paramString('social_set', plaintext: true);

		if (Minz_Request::paramBoolean('remove_key')) {
			$this->setUserConfigurationValue('api_key', null);
		} elseif ($key !== '') {
			if ($key !== $this->apiKey()) {
				$socialSet = '';	// A social set belongs to the account of the old key
			}
			$this->setUserConfigurationValue('api_key', $key);
		}
		$this->setUserConfigurationValue('social_set', mb_substr($socialSet, 0, 200));
		$this->setUserConfigurationValue('networks', Minz_Request::paramArrayString('networks', plaintext: true));
		$this->setUserConfigurationValue('template', trim($template) === '' ? self::DEFAULT_TEMPLATE : $template);
		$this->setUserConfigurationValue('shortcut', $shortcut);
		$this->setUserConfigurationValue('schedule', Minz_Request::paramBoolean('schedule'));

		Minz_Request::setGoodNotification(_t('feedback.conf.updated'));
		return true;
	}

	private function testConnection(): void {
		if ($this->apiKey() === '') {
			Minz_Request::setBadNotification(_t('ext.supabird.error.no_key'));
			return;
		}
		try {
			$me = $this->api()->me();
			$name = is_string($me['name'] ?? null) ? $me['name'] : '';
			Minz_Request::setGoodNotification(_t('ext.supabird.config.test_ok', htmlspecialchars($name, ENT_QUOTES, 'UTF-8')));
		} catch (SupaBirdApiException $e) {
			Minz_Request::setBadNotification(htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
		}
	}

	private function loadSocialSets(): void {
		if ($this->apiKey() === '') {
			return;
		}
		try {
			$this->socialSets = $this->api()->socialSets();
		} catch (SupaBirdApiException $e) {
			$this->socialSetsError = $e->getMessage();
		}
	}

	/** The draft text for an article. FreshRSS keeps titles, links and authors HTML-encoded. */
	public function compose(FreshRSS_Entry $entry): string {
		$plain = static function (string $text): string {
			$text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
			return trim(preg_replace('/[\x00-\x1F\x7F]+/', ' ', $text) ?? '');
		};

		$link = $plain($entry->link());
		if (preg_match('#^https?://\S+$#i', $link) !== 1) {
			$link = '';
		}

		// strtr() replaces in one pass, so a title containing "{link}" stays as it is
		$text = strtr($this->template(), [
			'{title}' => $plain($entry->title()),
			'{link}' => $link,
			'{feed}' => $plain($entry->feed()?->name() ?? ''),
			'{author}' => $plain(implode(', ', $entry->authors())),
		]);
		$text = trim(preg_replace("/\n{3,}/", "\n\n", $text) ?? $text);
		return mb_substr($text, 0, 25000);
	}
}
