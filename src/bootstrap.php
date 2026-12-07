<?php
declare(strict_types=1);

const ROOT_DIR = __DIR__ . '/..';

function jsonResponse(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') jsonResponse(['error'=>'Método no permitido'], 405);
    $origin = $_SERVER['HTTP_ORIGIN'] ?? null;
    if ($origin !== null) {
        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $current = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        if (!hash_equals($current, $origin)) jsonResponse(['error'=>'Origen no autorizado'], 403);
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) jsonResponse(['error'=>'Token de sesión inválido'], 403);
}

function input(): array {
    if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 16000) jsonResponse(['error'=>'Petición demasiado grande'], 413);
    $raw = file_get_contents('php://input');
    $obj = json_decode($raw ?: '', true);
    if (!is_array($obj) || json_last_error() !== JSON_ERROR_NONE) jsonResponse(['error'=>'JSON inválido'], 400);
    return $obj;
}

function config(): array {
    $file = ROOT_DIR . '/config/settings.php';
    if (!is_file($file)) jsonResponse(['error'=>'Falta config/settings.php. Consulte README.'], 503);
    return require $file;
}
function keys(): array {
    $file = ROOT_DIR . '/config/vapid.json';
    if (!is_file($file)) jsonResponse(['error'=>'Faltan las claves VAPID. Ejecute tools/generate-vapid.php.'], 503);
    $k = json_decode(file_get_contents($file), true);
    if (!is_array($k) || !isset($k['publicKey'], $k['privateKey'])) jsonResponse(['error'=>'Claves VAPID inválidas'], 503);
    return $k;
}

function validateSubscription(mixed $s): array {
    if (!is_array($s)) jsonResponse(['error'=>'Suscripción no válida'], 400);
    $endpoint = $s['endpoint'] ?? '';
    $p256dh = $s['keys']['p256dh'] ?? '';
    $auth = $s['keys']['auth'] ?? '';
    if (!is_string($endpoint) || strlen($endpoint)>2048 || !filter_var($endpoint,FILTER_VALIDATE_URL) || parse_url($endpoint,PHP_URL_SCHEME)!=='https') jsonResponse(['error'=>'Endpoint inválido'],400);
    // Limitar a servicios push conocidos para evitar solicitudes a destinos arbitrarios.
    $host = strtolower((string)parse_url($endpoint,PHP_URL_HOST));
    $allow = ['fcm.googleapis.com','fcmregistrations.googleapis.com','updates.push.services.mozilla.com','web.push.apple.com','push.apple.com'];
    $ok = in_array($host,$allow,true) || (bool)preg_match('/(^|\\.)notify\\.windows\\.com$/', $host);
    if (!$ok) jsonResponse(['error'=>'El servicio Push no está en la lista de proveedores permitidos (consulte README).'],400);
    foreach ([$p256dh,$auth] as $value) {
        if (!is_string($value) || !preg_match('/^[A-Za-z0-9_-]{12,180}$/D',$value)) jsonResponse(['error'=>'Claves de suscripción inválidas'],400);
    }
    return ['endpoint'=>$endpoint, 'keys'=>['p256dh'=>$p256dh,'auth'=>$auth]];
}

function updateSubscriptions(callable $callback): mixed {
    $path = ROOT_DIR . '/storage/subscriptions.json';
    $fp = fopen($path, 'c+');
    if (!$fp || !flock($fp, LOCK_EX)) jsonResponse(['error'=>'No se pudo abrir almacenamiento'],500);
    rewind($fp);
    $content = stream_get_contents($fp);
    $all = $content ? json_decode($content,true) : [];
    if (!is_array($all)) $all=[];
    $result = $callback($all);
    rewind($fp); ftruncate($fp,0);
    fwrite($fp,json_encode(array_values($all),JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
    fflush($fp); flock($fp,LOCK_UN); fclose($fp);
    return $result;
}

session_name('PWA_PHP_SESSION');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Strict','secure'=>(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),'path'=>'/']);
session_start();
if (!isset($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(24));
