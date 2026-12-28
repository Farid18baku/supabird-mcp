<?php

declare(strict_types=1);

/** An error whose message can be shown to the user. It never contains the API key. */
final class SupaBirdApiException extends Exception {
}

final class SupaBirdApi {
	private const BASE = 'https://api.supabird.io/v1';
	private const TIMEOUT = 30;
	private const JOB_WAIT = 30;

	public function __construct(private readonly string $key) {
	}

	/**
	 * @return array<mixed>
	 * @throws SupaBirdApiException
	 */
	public function me(): array {
		return $this->request('GET', '/me')['body'];
	}

	/**
	 * @return list<array{id:string,name:string}>
	 * @throws SupaBirdApiException
	 */
	public function socialSets(): array {
		$data = $this->request('GET', '/social-sets')['body']['data'] ?? null;
		$sets = [];
		foreach (is_array($data) ? $data : [] as $set) {
			if (is_array($set) && is_string($set['id'] ?? null)) {
				$sets[] = ['id' => $set['id'], 'name' => is_string($set['name'] ?? null) ? $set['name'] : $set['id']];
			}
		}
		return $sets;
	}

	/**
	 * @param array<string,mixed> $post
	 * @throws SupaBirdApiException
	 */
	public function saveDraft(array $post): void {
		$this->request('POST', '/drafts', $post);
	}

	/**
	 * @param array<string,mixed> $post
	 * @return bool false if SupaBird is still working on it
	 * @throws SupaBirdApiException
	 */
	public function schedule(array $post): bool {
		$response = $this->request('POST', '/posts', $post);
		if ($response['status'] !== 202) {
			return true;
		}
		$job = $response['body']['job_id'] ?? null;
		if (!is_string($job) || preg_match('/^[A-Za-z0-9_-]+$/', $job) !== 1) {
			return false;
		}
		for ($waited = 0; $waited < self::JOB_WAIT; $waited += 3) {
			sleep(3);
			$body = $this->request('GET', '/jobs/' . $job)['body'];
			if (($body['status'] ?? null) === 'completed') {
				return true;
			}
			if (($body['status'] ?? null) === 'failed') {
				$error = is_array($body['error'] ?? null) ? ($body['error']['message'] ?? null) : ($body['error'] ?? null);
				throw new SupaBirdApiException(_t('ext.supabird.error.api', is_string($error) ? mb_substr($error, 0, 300) : 'job failed'));
			}
		}
		return false;
	}

	/**
	 * @param array<string,mixed>|null $payload
	 * @return array{status:int,body:array<mixed>}
	 * @throws SupaBirdApiException
	 */
	private function request(string $method, string $path, ?array $payload = null): array {
		// The environment variable is for testing against a mock server; only the server's administrator can set it
		$base = getenv('SUPABIRD_API_BASE');
		$url = (is_string($base) && $base !== '' ? rtrim($base, '/') : self::BASE) . $path;

		$headers = [
			'Authorization: Bearer ' . $this->key,
			'Accept: application/json',
		];
		$retryAfter = 0;
		$options = [
			CURLOPT_URL => $url,
			CURLOPT_CUSTOMREQUEST => $method,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_FOLLOWLOCATION => false,	// The key is only ever sent to the address above
			CURLOPT_CONNECTTIMEOUT => 10,
			CURLOPT_TIMEOUT => self::TIMEOUT,
			CURLOPT_USERAGENT => 'SupaBird-FreshRSS/1.0.0',
			CURLOPT_HEADERFUNCTION => static function (CurlHandle $curl, string $line) use (&$retryAfter): int {
				if (stripos($line, 'Retry-After:') === 0) {
					$retryAfter = (int)trim(substr($line, 12));
				}
				return strlen($line);
			},
		];
		if ($payload !== null) {
			$headers[] = 'Content-Type: application/json';
			$options[CURLOPT_POSTFIELDS] = json_encode($payload, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
		}
		$options[CURLOPT_HTTPHEADER] = $headers;

		$curl = curl_init();
		if ($curl === false) {
			throw new SupaBirdApiException(_t('ext.supabird.error.network'));
		}
		// The server's cURL settings (e.g. a proxy) apply, ours win
		curl_setopt_array($curl, array_replace(FreshRSS_Context::systemConf()->curl_options, $options));
		$raw = curl_exec($curl);
		$status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

		if (!is_string($raw)) {
			$timedOut = curl_errno($curl) === CURLE_OPERATION_TIMEDOUT;
			Minz_Log::warning('SupaBird: ' . $method . ' ' . $path . ' failed with cURL error ' . curl_errno($curl));
			throw new SupaBirdApiException(_t('ext.supabird.error.' . ($timedOut ? ($method === 'POST' ? 'timeout_write' : 'timeout') : 'network')));
		}

		$body = json_decode($raw, true);
		$body = is_array($body) ? $body : [];

		if ($status >= 200 && $status < 300) {
			return ['status' => $status, 'body' => $body];
		}

		Minz_Log::warning('SupaBird: ' . $method . ' ' . $path . ' answered HTTP ' . $status);
		$code = is_string($body['error'] ?? null) ? $body['error'] : '';
		$message = is_string($body['message'] ?? null) ? mb_substr($body['message'], 0, 300) : 'HTTP ' . $status;

		throw new SupaBirdApiException(match (true) {
			$status === 401 => _t('ext.supabird.error.unauthorized'),
			$status === 402 && $code !== 'credits_exhausted' => _t('ext.supabird.error.plan'),
			$status === 429 => _t('ext.supabird.error.rate_limit', max(1, $retryAfter)),
			$code === 'social_set_required' => _t('ext.supabird.error.social_set'),
			default => _t('ext.supabird.error.api', $message),
		});
	}
}
