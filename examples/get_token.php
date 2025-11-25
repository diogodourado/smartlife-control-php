<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Diogodourado\Smartlife\SmartlifeClient;
use Diogodourado\Smartlife\SmartlifeTokenStore;

$config = require __DIR__ . '/config.php';

$client = new SmartlifeClient($config);
SmartlifeTokenStore::init((string)$config['tokenFile']);

$resp = $client->getToken();

header('Content-Type: text/plain; charset=utf-8');

if (($resp['httpCode'] ?? 0) !== 200 || empty($resp['json']['result']['access_token'])) {
    var_dump($resp);
    exit;
}

$result = $resp['json']['result'];

$token = (string)$result['access_token'];
$expireTime = (int)$result['expire_time'];

SmartlifeTokenStore::save($token, $expireTime);

echo "Token salvo em " . $config['tokenFile'] . "\n";
