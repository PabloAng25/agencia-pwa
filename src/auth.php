<?php
declare(strict_types=1);

// Las sesiones y el token CSRF se inicializan en bootstrap.php.
require_once __DIR__ . '/bootstrap.php';

const ADMIN_IDLE_SECONDS = 1800; // 30 minutos.
const ADMIN_MAX_FAILURES = 5;
const ADMIN_LOCK_SECONDS = 900;  // 15 minutos.

function adminIsAuthenticated(): bool {
    if (($_SESSION['is_admin'] ?? false) !== true) {
        return false;
    }

    $lastActivity = (int) ($_SESSION['admin_last_activity'] ?? 0);
    if ($lastActivity === 0 || time() - $lastActivity > ADMIN_IDLE_SECONDS) {
        unset($_SESSION['is_admin'], $_SESSION['admin_name']);
        unset($_SESSION['admin_last_activity']);
        return false;
    }

    $_SESSION['admin_last_activity'] = time();
    return true;
}

function adminRequirePage(): void {
    if (!adminIsAuthenticated()) {
        header('Location: login.php', true, 303);
        exit;
    }
}

function adminRequireApi(): void {
    if (!adminIsAuthenticated()) {
        jsonResponse(['error' => 'Acceso restringido a administradores.'], 403);
    }
}

function adminCsrfValid(mixed $token): bool {
    $stored = $_SESSION['csrf'] ?? null;
    return is_string($token) && is_string($stored)
        && $stored !== '' && hash_equals($stored, $token);
}

function adminCredentialsValid(string $username, string $password): bool {
    $settings = config();
    $validUsername = $settings['admin_username'] ?? null;
    $passwordHash = $settings['admin_password_hash'] ?? null;

    if (!is_string($validUsername) || $validUsername === ''
        || !is_string($passwordHash) || $passwordHash === '') {
        return false;
    }

    $userMatches = hash_equals($validUsername, $username);
    $passwordMatches = password_verify($password, $passwordHash);
    return $userMatches && $passwordMatches;
}

// Bloqueo básico por sesión. En producción, agregar límites a nivel de servidor/IP.
function adminLoginLocked(): bool {
    $lockedUntil = (int) ($_SESSION['admin_lock_until'] ?? 0);
    return $lockedUntil > time();
}

function adminRegisterFailedLogin(): void {
    $failures = (int) ($_SESSION['admin_login_failures'] ?? 0) + 1;
    if ($failures >= ADMIN_MAX_FAILURES) {
        $_SESSION['admin_lock_until'] = time() + ADMIN_LOCK_SECONDS;
        unset($_SESSION['admin_login_failures']);
        return;
    }
    $_SESSION['admin_login_failures'] = $failures;
}

function adminStartSession(string $username): void {
    session_regenerate_id(true);
    $_SESSION['is_admin'] = true;
    $_SESSION['admin_name'] = $username;
    $_SESSION['admin_last_activity'] = time();
    $_SESSION['csrf'] = bin2hex(random_bytes(24));
    unset($_SESSION['admin_login_failures'], $_SESSION['admin_lock_until']);
}
