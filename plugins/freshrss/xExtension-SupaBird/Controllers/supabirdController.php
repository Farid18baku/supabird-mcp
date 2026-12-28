<?php

declare(strict_types=1);

final class FreshExtension_supabird_Controller extends Minz_ActionController {
	#[\Override]
	public function firstAction(): void {
		if (!FreshRSS_Auth::hasAccess()) {
			Minz_Error::error(403);
		}
	}

	/** Saves one article as a draft, or schedules it when a time is given. Only ever answers JSON. */
	public function saveAction(): void {
		if (!Minz_Request::isPost() || !FreshRSS_Auth::isCsrfOk()) {
			Minz_Error::error(403);
			return;
		}

		$extension = Minz_ExtensionManager::findExtension('SupaBird');
		if (!($extension instanceof SupaBirdExtension) || !$extension->isEnabled()) {
			Minz_Error::error(404);
			return;
		}

		set_time_limit(120);
		try {
			$this->reply(true, $this->send($extension));
		} catch (SupaBirdApiException $e) {
			$this->reply(false, $e->getMessage());
		}
	}

	private function send(SupaBirdExtension $extension): string {
		if ($extension->apiKey() === '') {
			throw new SupaBirdApiException(_t('ext.supabird.error.no_key'));
		}

		$id = Minz_Request::paramString('id', plaintext: true);
		$entry = ctype_digit($id) ? FreshRSS_Factory::createEntryDao()->searchById($id) : null;
		if ($entry === null) {
			throw new SupaBirdApiException(_t('ext.supabird.error.no_entry'));
		}

		$text = $extension->compose($entry);
		if ($text === '') {
			throw new SupaBirdApiException(_t('ext.supabird.error.empty'));
		}

		$post = ['text' => $text, 'networks' => $extension->networks()];
		$socialSet = $extension->getUserConfigurationString('social_set') ?? '';
		if ($socialSet !== '') {
			$post['social_set'] = $socialSet;
		}

		$time = Minz_Request::paramString('scheduled_at', plaintext: true);
		if ($time === '') {
			$extension->api()->saveDraft($post);
			return _t('ext.supabird.result.draft');
		}

		if (!($extension->getUserConfigurationBool('schedule') ?? false)) {
			throw new SupaBirdApiException(_t('ext.supabird.error.schedule_off'));
		}
		// What the browser sends: ISO 8601 in UTC
		$date = preg_match('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d(\.\d{1,3})?Z$/', $time) === 1 ? strtotime($time) : false;
		if ($date === false || $date <= time()) {
			throw new SupaBirdApiException(_t('ext.supabird.error.time'));
		}
		$post['scheduled_at'] = gmdate('Y-m-d\TH:i:s\Z', $date);

		return _t($extension->api()->schedule($post) ? 'ext.supabird.result.scheduled' : 'ext.supabird.result.running');
	}

	private function reply(bool $ok, string $message): never {
		header('Content-Type: application/json; charset=UTF-8');
		header('Cache-Control: no-store');
		echo json_encode(['ok' => $ok, 'message' => $message], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
		exit();
	}
}
