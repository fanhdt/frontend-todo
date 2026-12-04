<?php
class Request
{
    public static function body(): array
    {
        $data = json_decode(file_get_contents('php://input'), true);
        return is_array($data) ? $data : [];
    }

    // Ambil nilai teks; selain string dianggap kosong
    public static function text(array $data, string $key): string
    {
        return is_string($data[$key] ?? null) ? $data[$key] : '';
    }

    public static function bearerToken(): string
    {
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        return preg_match('/^Bearer\s+([a-f0-9]{64})$/i', $header, $m) ? $m[1] : '';
    }

    public static function ip(): string
    {
        $remote = $_SERVER['REMOTE_ADDR'] ?? '';
        // Lewat tunnel, request datang dari localhost; IP asli ada di header Cloudflare
        if (in_array($remote, ['127.0.0.1', '::1'], true)) {
            return $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $remote;
        }
        return $remote;
    }
}
