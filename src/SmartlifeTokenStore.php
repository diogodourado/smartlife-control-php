<?php
declare(strict_types=1);

namespace Diogodourado\Smartlife;

final class SmartlifeTokenStore
{
    private static string $file;

    public static function init(string $file): void
    {
        self::$file = $file;
    }

    public static function save(string $token, int $expireTime): void
    {
        if (empty(self::$file)) {
            throw new \RuntimeException('TokenStore não inicializado.');
        }
        $data = [
            'accessToken' => $token,
            'expireTime'  => $expireTime,
            'obtainedAt'  => time(),
        ];
        file_put_contents(self::$file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public static function getToken(): ?string
    {
        if (empty(self::$file) || !file_exists(self::$file)) {
            return null;
        }
        $json = file_get_contents(self::$file);
        $data = json_decode((string)$json, true);
        if (!is_array($data) || empty($data['accessToken']) || empty($data['expireTime']) || empty($data['obtainedAt'])) {
            return null;
        }
        $expiresIn = (int)$data['expireTime'];
        $obtained  = (int)$data['obtainedAt'];
        if (time() >= ($obtained + $expiresIn - 60)) {
            return null;
        }
        return (string)$data['accessToken'];
    }
}
