<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Diogodourado\Smartlife\SmartlifeClient;
use Diogodourado\Smartlife\SmartlifeTokenStore;

$config = require __DIR__ . '/config.php';

$client = new SmartlifeClient($config);
SmartlifeTokenStore::init((string)$config['tokenFile']);

header('Content-Type: application/json; charset=utf-8');

$deviceId = $_GET['deviceId'] ?? '';
$on       = isset($_GET['on']) ? (bool)$_GET['on'] : true;

if ($deviceId === '') {
    echo json_encode(['ok' => false, 'error' => 'deviceId obrigatório']);
    exit;
}

$commands = [
    [
        'code'  => 'switch',
        'value' => $on,
    ],
];

try {
    $resp = $client->sendDeviceCommand($deviceId, $commands);
    echo json_encode($resp['json'] ?? null, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (\Throwable $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()]);
}
