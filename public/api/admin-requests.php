<?php
declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
adminRequireApi();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Método no permitido.'], 405);
}

require __DIR__ . '/../../src/requests.php';
$requests = readRequests();
usort($requests, static function ($a, $b) {
    return strcmp((string) ($b['creadoEn'] ?? ''), (string) ($a['creadoEn'] ?? ''));
});
jsonResponse(['ok' => true, 'requests' => $requests]);
