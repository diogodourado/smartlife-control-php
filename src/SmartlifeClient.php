<?php
declare(strict_types=1);

namespace Diogodourado\Smartlife;

class SmartlifeClient
{
    private string $accessId;
    private string $accessSecret;
    private string $endpoint;

    public function __construct(array $config)
    {
        $this->accessId     = (string)($config['accessId'] ?? '');
        $this->accessSecret = (string)($config['accessSecret'] ?? '');
        $this->endpoint     = rtrim((string)($config['endpoint'] ?? ''), '/');

        if ($this->accessId === '' || $this->accessSecret === '' || $this->endpoint === '') {
            throw new \InvalidArgumentException('Config inválido: accessId, accessSecret e endpoint são obrigatórios.');
        }
    }

    public function getToken(): array
    {
        $path = '/v1.0/token?grant_type=1';
        return $this->request('GET', $path);
    }

    public function getDevicesByUser(string $uid): array
    {
        $path = '/v1.0/users/' . rawurlencode($uid) . '/devices';
        return $this->requestWithToken('GET', $path);
    }

    public function getDeviceStatus(string $deviceId): array
    {
        $path = '/v1.0/devices/' . rawurlencode($deviceId) . '/status';
        return $this->requestWithToken('GET', $path);
    }

    public function sendDeviceCommand(string $deviceId, array $commands): array
    {
        $path = '/v1.0/devices/' . rawurlencode($deviceId) . '/commands';
        $body = ['commands' => $commands];
        return $this->requestWithToken('POST', $path, $body);
    }

    private function request(string $method, string $path, ?array $body = null, ?string $accessToken = null): array
    {
        $t   = (string)(int)(microtime(true) * 1000);
        $uri = $path;
        $bodyStr = $body ? json_encode($body, JSON_UNESCAPED_SLASHES) : '';

        $stringToSign = $method . "\n" . hash('sha256', $bodyStr) . "\n\n" . $uri;

        $signStr = $this->accessId . $accessToken . $t . $stringToSign;
        $sign    = strtoupper(hash_hmac('sha256', $signStr, $this->accessSecret));

        $headers = [
            't: ' . $t,
            'sign_method: HMAC-SHA256',
            'client_id: ' . $this->accessId,
            'sign: ' . $sign,
            'Content-Type: application/json',
        ];

        if ($accessToken !== null) {
            $headers[] = 'access_token: ' . $accessToken;
        }

        $url = $this->endpoint . $path;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_TIMEOUT        => 20,
        ]);

        if ($bodyStr !== '' && $method !== 'GET') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $bodyStr);
        }

        $resp = curl_exec($ch);
        $err  = curl_error($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [
            'httpCode' => $code,
            'error'    => $err ?: null,
            'raw'      => $resp,
            'json'     => $resp ? json_decode($resp, true) : null,
        ];
    }

    private function requestWithToken(string $method, string $path, ?array $body = null): array
    {
        $token = SmartlifeTokenStore::getToken();
        if (!$token) {
            throw new \RuntimeException('Access token não encontrado. Obtenha o token primeiro e salve no SmartlifeTokenStore.');
        }
        return $this->request($method, $path, $body, $token);
    }
}
