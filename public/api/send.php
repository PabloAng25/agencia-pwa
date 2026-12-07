<?php

use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

require __DIR__ . '/../../src/auth.php';

requirePost();
adminRequireApi();

$data = input();
$title = $data['title'] ?? null;
$body = $data['body'] ?? null;

if (!is_string($title) || !is_string($body)) {
    jsonResponse(['error' => 'Título y mensaje deben ser texto.'], 400);
}

$title = trim($title);
$body = trim($body);

if ($title === '' || $body === '' ||
    mb_strlen($title) > 90 || mb_strlen($body) > 250) {
    jsonResponse(['error' => 'Título (1-90) y mensaje (1-250) obligatorios.'], 400);
}

if (!is_file(ROOT_DIR . '/vendor/autoload.php')) {
    jsonResponse(['error' => 'Faltan dependencias de Composer.'], 503);
}

require ROOT_DIR . '/vendor/autoload.php';

$settings = config();
$k = keys();

$all = updateSubscriptions(function (&$stored) {
    return $stored;
});

if (!$all) {
    jsonResponse(['error' => 'No hay usuarios suscritos.'], 400);
}

$webPush = new WebPush([
    'VAPID' => [
        'subject' => $settings['vapid_subject'],
        'publicKey' => $k['publicKey'],
        'privateKey' => $k['privateKey']
    ]
]);

$payload = json_encode([
    'title' => $title,
    'body' => $body,
    'url' => './'
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

$accepted = 0;
$failed = 0;
$expired = [];
$errors = [];

foreach ($all as $i => $item) {
    try {
        $report = $webPush->sendOneNotification(
            Subscription::create($item),
            $payload,
            ['TTL' => 3600]
        );

        if ($report->isSuccess()) {
    $accepted++;
} else {
    $failed++;
    $errors[] = mb_substr($report->getReason(), 0, 130);

    if (
        method_exists($report, 'isSubscriptionExpired') &&
        $report->isSubscriptionExpired()
    ) {
        $expired[] = $item['endpoint'];
    }
}
    } catch (Throwable $e) {
    $failed++;
    $errors[] = mb_substr($e->getMessage(), 0, 130);
}
}

$removed = 0;

if ($expired) {
    $lookup = array_fill_keys($expired, true);

    $removed = updateSubscriptions(function (&$stored) use ($lookup) {
        $before = count($stored);

        $stored = array_values(array_filter(
            $stored,
            fn($item) => !isset($lookup[$item['endpoint'] ?? ''])
        ));

        return $before - count($stored);
    });
}

jsonResponse([
    'ok' => $accepted > 0,
    'accepted' => $accepted,
    'failed' => $failed,
    'removed_expired' => $removed,
    'details' => array_slice($errors, 0, 3)
], $accepted > 0 ? 200 : 502);
