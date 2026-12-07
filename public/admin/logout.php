<?php
declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Método no permitido');
}

if (!adminCsrfValid($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit('Token de sesión inválido');
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $params['path'],
        'domain' => $params['domain'],
        'secure' => $params['secure'],
        'httponly' => $params['httponly'],
        'samesite' => $params['samesite'] ?? 'Strict'
    ]);
}

session_destroy();
header('Location: login.php?salio=1', true, 303);
exit;
