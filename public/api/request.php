<?php
declare(strict_types=1);

require __DIR__ . '/../../src/bootstrap.php';
require __DIR__ . '/../../src/requests.php';

requirePost();
$data = input();

$nombre = trim((string) ($data['nombre'] ?? ''));
$email = trim((string) ($data['email'] ?? ''));
$servicio = trim((string) ($data['servicio'] ?? ''));
$descripcion = trim((string) ($data['descripcion'] ?? ''));
$presupuesto = trim((string) ($data['presupuesto'] ?? 'Por definir'));
$fechaEntrega = trim((string) ($data['fechaEntrega'] ?? ''));
$length = static fn(string $value): int => function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);

if ($nombre === '' || $length($nombre) > 120) {
    jsonResponse(['error' => 'Escribe tu nombre (máximo 120 caracteres).'], 422);
}
if ($email === '' || $length($email) > 180 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Escribe un correo electrónico válido.'], 422);
}
if ($servicio === '' || $length($servicio) > 100) {
    jsonResponse(['error' => 'Selecciona el servicio que necesitas.'], 422);
}
if ($descripcion === '' || $length($descripcion) > 2000) {
    jsonResponse(['error' => 'Describe tu proyecto (máximo 2000 caracteres).'], 422);
}
if ($length($presupuesto) > 100 || $length($fechaEntrega) > 20) {
    jsonResponse(['error' => 'Revisa el presupuesto y la fecha deseada.'], 422);
}
if ($fechaEntrega !== '') {
    $date = DateTime::createFromFormat('Y-m-d', $fechaEntrega);
    if (!$date || $date->format('Y-m-d') !== $fechaEntrega) {
        jsonResponse(['error' => 'La fecha deseada no es válida.'], 422);
    }
}

$id = bin2hex(random_bytes(12));
$now = date(DATE_ATOM);
$request = [
    'id' => $id,
    'nombre' => $nombre,
    'email' => $email,
    'servicio' => $servicio,
    'descripcion' => $descripcion,
    'presupuesto' => $presupuesto !== '' ? $presupuesto : 'Por definir',
    'fechaEntrega' => $fechaEntrega,
    'estado' => 'Nuevo',
    'creadoEn' => $now,
    'actualizadoEn' => $now
];

updateRequests(function (&$requests) use ($request) {
    array_unshift($requests, $request);
    return true;
});

jsonResponse([
    'ok' => true,
    'id' => $id,
    'message' => '¡Solicitud enviada! La agencia ya puede verla desde el panel de administración.'
], 201);
