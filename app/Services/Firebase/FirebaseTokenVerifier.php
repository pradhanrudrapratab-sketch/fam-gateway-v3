<?php

namespace App\Services\Firebase;

use Illuminate\Support\Facades\Cache;
use RuntimeException;

class FirebaseTokenVerifier
{
    private const CERT_URL = 'https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com';

    public function verify(string $idToken): array
    {
        $parts = explode('.', $idToken);
        if (count($parts) !== 3) {
            throw new RuntimeException('Malformed Firebase token.');
        }

        [$headerJson, $payloadJson, $signaturePart] = $parts;
        $header = json_decode($this->base64UrlDecode($headerJson), true);
        $payload = json_decode($this->base64UrlDecode($payloadJson), true);
        $signature = $this->base64UrlDecode($signaturePart);

        if (!is_array($header) || !is_array($payload) || $signature === '') {
            throw new RuntimeException('Malformed Firebase token payload.');
        }
        if (($header['alg'] ?? null) !== 'RS256' || ($header['typ'] ?? null) !== 'JWT') {
            throw new RuntimeException('Invalid Firebase token algorithm.');
        }

        $projectId = (string) config('services.firebase.project_id');
        if ($projectId === '') {
            throw new RuntimeException('Firebase project ID is not configured.');
        }

        $now = time();
        if (($payload['aud'] ?? null) !== $projectId || ($payload['iss'] ?? null) !== 'https://securetoken.google.com/'.$projectId) {
            throw new RuntimeException('Firebase token audience or issuer is invalid.');
        }
        if (empty($payload['sub']) || !is_string($payload['sub']) || strlen($payload['sub']) > 128) {
            throw new RuntimeException('Firebase token subject is invalid.');
        }
        if (!isset($payload['exp']) || (int) $payload['exp'] < $now) {
            throw new RuntimeException('Firebase token has expired.');
        }
        if (!isset($payload['iat']) || (int) $payload['iat'] > $now + 60) {
            throw new RuntimeException('Firebase token issued-at time is invalid.');
        }
        if (isset($payload['auth_time']) && (int) $payload['auth_time'] > $now + 60) {
            throw new RuntimeException('Firebase authentication time is invalid.');
        }

        $keyId = $header['kid'] ?? null;
        if (!$keyId || !is_string($keyId)) {
            throw new RuntimeException('Firebase signing key is missing.');
        }

        $certs = $this->certificates();
        $certificate = $certs[$keyId] ?? null;
        if (!$certificate) {
            Cache::forget('firebase_public_certs');
            $certificate = $this->certificates(true)[$keyId] ?? null;
        }
        if (!$certificate) {
            throw new RuntimeException('Firebase signing key is unknown.');
        }

        $publicKey = openssl_pkey_get_public($certificate);
        if ($publicKey === false || openssl_verify($headerJson.'.'.$payloadJson, $signature, $publicKey, OPENSSL_ALGO_SHA256) !== 1) {
            throw new RuntimeException('Firebase token signature is invalid.');
        }

        return $payload;
    }

    private function certificates(bool $forceRefresh = false): array
    {
        if (!$forceRefresh) {
            $cached = Cache::get('firebase_public_certs');
            if (is_array($cached) && $cached !== []) return $cached;
        }

        $context = stream_context_create(['http' => [
            'method' => 'GET', 'timeout' => 5, 'ignore_errors' => true,
            'header' => "Accept: application/json\r\nUser-Agent: FamGateway/2.0\r\n",
        ]]);
        $body = @file_get_contents(self::CERT_URL, false, $context);
        if ($body === false) throw new RuntimeException('Unable to fetch Firebase public certificates.');
        $certs = json_decode($body, true);
        if (!is_array($certs) || $certs === []) throw new RuntimeException('Firebase public certificates response is invalid.');

        $ttl = 3600;
        foreach ($http_response_header ?? [] as $header) {
            if (preg_match('/cache-control:\s*[^\r\n]*max-age=(\d+)/i', $header, $m)) { $ttl = (int) $m[1]; break; }
        }
        Cache::put('firebase_public_certs', $certs, min(max($ttl, 300), 86400));
        return $certs;
    }

    private function base64UrlDecode(string $value): string
    {
        $decoded = base64_decode(strtr($value, '-_', '+/').str_repeat('=', (4 - strlen($value) % 4) % 4), true);
        if ($decoded === false) throw new RuntimeException('Invalid base64url value.');
        return $decoded;
    }
}
