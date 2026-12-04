<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Config;
use App\Core\Logger;
use RuntimeException;

/** Minimal AWS Signature V4 client for Cloudflare R2 object PUT and DELETE. */
final class CloudflareR2
{
    /** @return array{key:string,url:string} */
    public static function upload(string $filePath, string $contentType, string $extension): array
    {
        $account = Config::string('r2.account_id');
        $bucket = Config::string('r2.bucket');
        $publicUrl = rtrim(Config::string('r2.public_url'), '/');
        if ($account === '' || $bucket === '' || $publicUrl === ''
            || Config::string('r2.access_key_id') === '' || Config::string('r2.secret_access_key') === '') {
            throw new RuntimeException('Cloudflare R2 is not configured. Add the R2 settings to .env.');
        }

        $key = 'articles/' . bin2hex(random_bytes(18)) . '.' . $extension;
        $bytes = file_get_contents($filePath);
        if ($bytes === false) {
            throw new RuntimeException('The selected image could not be read.');
        }
        self::request('PUT', $bucket, $key, $bytes, $contentType);
        return ['key' => $key, 'url' => $publicUrl . '/' . self::encodeKey($key)];
    }

    public static function delete(string $key): void
    {
        if ($key === '') return;
        self::request('DELETE', Config::string('r2.bucket'), $key, '', '');
    }

    private static function request(string $method, string $bucket, string $key, string $body, string $contentType): void
    {
        $account = Config::string('r2.account_id');
        $access = Config::string('r2.access_key_id');
        $secret = Config::string('r2.secret_access_key');
        if ($account === '' || $bucket === '' || $access === '' || $secret === '') {
            throw new RuntimeException('Cloudflare R2 credentials are incomplete.');
        }
        $host = $account . '.r2.cloudflarestorage.com';
        $uri = '/' . rawurlencode($bucket) . '/' . self::encodeKey($key);
        $now = gmdate('Ymd\THis\Z');
        $date = substr($now, 0, 8);
        $payloadHash = hash('sha256', $body);
        $headers = ['host' => $host, 'x-amz-content-sha256' => $payloadHash, 'x-amz-date' => $now];
        if ($contentType !== '') $headers['content-type'] = $contentType;
        ksort($headers);
        $canonicalHeaders = '';
        foreach ($headers as $name => $value) $canonicalHeaders .= $name . ':' . trim($value) . "\n";
        $signedHeaders = implode(';', array_keys($headers));
        $canonicalRequest = $method . "\n" . $uri . "\n\n" . $canonicalHeaders . $signedHeaders . "\n" . $payloadHash;
        $scope = $date . '/auto/s3/aws4_request';
        $stringToSign = "AWS4-HMAC-SHA256\n" . $now . "\n" . $scope . "\n" . hash('sha256', $canonicalRequest);
        $dateKey = hash_hmac('sha256', $date, 'AWS4' . $secret, true);
        $regionKey = hash_hmac('sha256', 'auto', $dateKey, true);
        $serviceKey = hash_hmac('sha256', 's3', $regionKey, true);
        $signingKey = hash_hmac('sha256', 'aws4_request', $serviceKey, true);
        $signature = hash_hmac('sha256', $stringToSign, $signingKey);
        $headers['authorization'] = 'AWS4-HMAC-SHA256 Credential=' . $access . '/' . $scope
            . ', SignedHeaders=' . $signedHeaders . ', Signature=' . $signature;
        $headerLines = [];
        foreach ($headers as $name => $value) $headerLines[] = $name . ': ' . $value;
        $url = 'https://' . $host . $uri;
        if (function_exists('curl_init')) {
            $curl = curl_init($url);
            curl_setopt_array($curl, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_HTTPHEADER => $headerLines,
                CURLOPT_POSTFIELDS => $body, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 45]);
            $response = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            $error = curl_error($curl);
            curl_close($curl);
            if ($response === false || $status < 200 || $status >= 300) {
                self::throwRequestError($method, $status, is_string($response) ? $response : '', $error);
            }
            return;
        }
        $context = stream_context_create(['http' => ['method' => $method, 'header' => implode("\r\n", $headerLines),
            'content' => $body, 'timeout' => 45, 'ignore_errors' => true]]);
        $response = @file_get_contents($url, false, $context);
        $statusLine = $http_response_header[0] ?? '';
        preg_match('/\s([0-9]{3})\s/', $statusLine, $match);
        $status = (int) ($match[1] ?? 0);
        if ($response === false || $status < 200 || $status >= 300) {
            self::throwRequestError($method, $status, is_string($response) ? $response : '', '');
        }
    }

    private static function throwRequestError(string $method, int $status, string $response, string $networkError): never
    {
        preg_match('/<Code>\s*([^<]+)\s*<\/Code>/i', $response, $codeMatch);
        preg_match('/<Message>\s*([^<]+)\s*<\/Message>/i', $response, $messageMatch);
        $code = trim(html_entity_decode((string) ($codeMatch[1] ?? ''), ENT_QUOTES | ENT_XML1, 'UTF-8'));
        $detail = trim(html_entity_decode((string) ($messageMatch[1] ?? ''), ENT_QUOTES | ENT_XML1, 'UTF-8'));

        Logger::error('r2.request', 'Cloudflare R2 rejected an object request.', [
            'method' => $method,
            'status' => $status,
            'code' => $code,
            'detail' => $detail,
            'network_error' => $networkError,
        ]);

        $reason = $code !== '' ? $code : ($status > 0 ? 'HTTP ' . $status : 'network error');
        if ($detail !== '') {
            $reason .= ': ' . $detail;
        }

        $guidance = match (strtolower($code)) {
            'accessdenied' => ' Check that the R2 token has Object Read & Write permission for this bucket.',
            'invalidaccesskeyid' => ' Check that the Access Key ID belongs to this Cloudflare account.',
            'signaturedoesnotmatch' => ' Check the R2 Secret Access Key and Account ID; use the S3 API token keys.',
            'nosuchbucket' => ' Check that the bucket name exists in this Cloudflare account.',
            default => '',
        };

        throw new RuntimeException('Cloudflare R2 request failed (' . $reason . ').' . $guidance);
    }

    private static function encodeKey(string $key): string
    {
        return implode('/', array_map('rawurlencode', explode('/', $key)));
    }
}
