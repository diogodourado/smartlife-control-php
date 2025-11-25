<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Diogodourado\Smartlife\SmartlifeClient;
use Diogodourado\Smartlife\SmartlifeTokenStore;

$config = require __DIR__ . '/config.php';

$client = new SmartlifeClient($config);
SmartlifeTokenStore::init((string)$config['tokenFile']);

header('Content-Type: text/plain; charset=utf-8');

try {
    $uid = (string)$config['userId'];
    $resp = $client->getDevicesByUser($uid);

    if (($resp['httpCode'] ?? 0) !== 200) {
        var_dump($resp);
        exit;
    }

    $list = $resp['json']['result'] ?? [];

    foreach ($list as $d) {
        $id   = $d['id']   ?? '';
        $name = $d['name'] ?? 'sem-nome';
        echo "Device: {$name} ({$id})\n";
    }
} catch (\Throwable $e) {
    echo 'Erro: ' . $e->getMessage() . "\n";
}
