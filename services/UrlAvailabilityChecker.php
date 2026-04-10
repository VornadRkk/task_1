<?php

declare(strict_types=1);

namespace app\services;

class UrlAvailabilityChecker
{
    public function __construct(
        private int $timeout = 10
    ) {
    }

    public function isAvailable(string $url): bool
    {
        $curlResult = $this->checkWithCurl($url);

        if ($curlResult !== null) {
            return $curlResult;
        }

        $streamResult = $this->checkWithStreams($url);

        return $streamResult ?? false;
    }

    private function checkWithCurl(string $url): ?bool
    {
        if (!function_exists('curl_init')) {
            return null;
        }

        $headStatus = $this->executeCurlRequest($url, true);

        if ($this->isSuccessfulStatus($headStatus)) {
            return true;
        }

        $getStatus = $this->executeCurlRequest($url, false);

        if ($getStatus !== null) {
            return $this->isSuccessfulStatus($getStatus);
        }

        return $headStatus === null ? null : false;
    }

    private function executeCurlRequest(string $url, bool $headRequest): ?int
    {
        $handle = curl_init($url);

        if ($handle === false) {
            return null;
        }

        curl_setopt_array($handle, [
            CURLOPT_NOBODY => $headRequest,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_USERAGENT => 'Yii2 URL Shortener Checker/1.0',
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ]);

        curl_exec($handle);

        if (curl_errno($handle) !== 0) {
            curl_close($handle);
            return null;
        }

        $statusCode = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        curl_close($handle);

        return $statusCode > 0 ? (int) $statusCode : null;
    }

    private function checkWithStreams(string $url): ?bool
    {
        $headStatus = $this->executeStreamRequest($url, 'HEAD');

        if ($this->isSuccessfulStatus($headStatus)) {
            return true;
        }

        $getStatus = $this->executeStreamRequest($url, 'GET');

        if ($getStatus !== null) {
            return $this->isSuccessfulStatus($getStatus);
        }

        return $headStatus === null ? null : false;
    }

    private function executeStreamRequest(string $url, string $method): ?int
    {
        $context = stream_context_create([
            'http' => [
                'method' => $method,
                'timeout' => $this->timeout,
                'ignore_errors' => true,
                'follow_location' => 1,
                'max_redirects' => 5,
                'user_agent' => 'Yii2 URL Shortener Checker/1.0',
            ],
            'ssl' => [
                'verify_peer' => true,
                'verify_peer_name' => true,
            ],
        ]);

        $headers = @get_headers($url, true, $context);

        if ($headers === false) {
            return null;
        }

        $statusLine = $headers[0] ?? null;

        if (is_array($statusLine)) {
            $statusLine = end($statusLine);
        }

        if (!is_string($statusLine)) {
            return null;
        }

        if (preg_match('/\s(\d{3})\s/', $statusLine, $matches) !== 1) {
            return null;
        }

        return (int) $matches[1];
    }

    private function isSuccessfulStatus(?int $statusCode): bool
    {
        if ($statusCode === null) {
            return false;
        }

        return ($statusCode >= 200 && $statusCode < 400) || in_array($statusCode, [401, 403], true);
    }
}
