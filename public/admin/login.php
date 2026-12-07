<?php
declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';

header('Cache-Control: no-store, private');
header('X-Frame-Options: DENY');

if (adminIsAuthenticated()) {
    header('Location: index.php', true, 303);
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? null;
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!adminCsrfValid($token)) {
        http_response_code(403);
        $error = 'La sesión caducó. Recarga la página e inténtalo nuevamente.';
    } elseif (adminLoginLocked()) {
        $error = 'Demasiados intentos en esta sesión. Inténtalo más tarde.';
    } elseif (adminCredentialsValid($username, $password)) {
        adminStartSession($username);
        header('Location: index.php', true, 303);
        exit;
    } else {
        adminRegisterFailedLogin();
        $error = 'Usuario o contraseña incorrectos.';
    }
} elseif ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Método no permitido');
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Acceso administrativo | Agencia Creativa Visual</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; display: grid; place-items: center;
      padding: 20px; background: #f4f2fa; color: #211c35;
      font: 16px/1.5 system-ui, sans-serif; }
    main { width: min(100%, 420px); background: #fff; padding: 28px;
      border-radius: 18px; box-shadow: 0 10px 35px #211c3518; }
    h1 { margin: 0 0 8px; font-size: 1.6rem; }
    p { color: #595468; }
    label { display: block; margin-top: 14px; font-weight: 600; }
    input { width: 100%; padding: 11px; margin-top: 5px;
      border: 1px solid #c9c4d4; border-radius: 9px; font: inherit; }
    button { width: 100%; margin-top: 20px; padding: 12px; border: 0;
      border-radius: 9px; background: #30265a; color: #fff;
      font: inherit; font-weight: 700; cursor: pointer; }
    .error { padding: 10px; border-radius: 8px; background: #fff0f0;
      color: #8d2020; }
    a { color: #30265a; }
  </style>
</head>
<body>
<main>
  <h1>Acceso administrativo</h1>
  <p>Ingresa para enviar novedades de la agencia a las personas suscritas.</p>
  <?php if ($error !== ''): ?>
    <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <?php if (isset($_GET['salio'])): ?>
    <p>La sesión se cerró correctamente.</p>
  <?php endif; ?>
  <form method="post" action="login.php">
    <input type="hidden" name="csrf"
      value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
    <label for="username">Usuario</label>
    <input id="username" name="username" type="text" required
      maxlength="80" autocomplete="username">
    <label for="password">Contraseña</label>
    <input id="password" name="password" type="password" required
      autocomplete="current-password">
    <button type="submit">Iniciar sesión</button>
  </form>
  <p><a href="../">Volver a la PWA</a></p>
</main>
</body>
</html>
