<?php
declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
requirePost();
adminRequireApi();
require __DIR__ . '/../../src/requests.php';

$data = input();
$id = $data['id'] ?? '';
$estado = $data['estado'] ?? '';
$estadosPermitidos = ['Nuevo', 'En revisión', 'Respondido', 'Cerrado'];

if (!is_string($id) || !preg_match('/^[a-f0-9]{24}$/', $id)) {
    jsonResponse(['error' => 'Identificador de solicitud inválido.'], 422);
}
if (!is_string($estado) || !in_array($estado, $estadosPermitidos, true)) {
    jsonResponse(['error' => 'Estado no válido.'], 422);
}

$updated = updateRequests(function (&$requests) use ($id, $estado) {
    foreach ($requests as &$request) {
        if (($request['id'] ?? '') === $id) {
            $request['estado'] = $estado;
            $request['actualizadoEn'] = date(DATE_ATOM);
            unset($request);
            return true;
        }
    }
    unset($request);
    return false;
});

if (!$updated) jsonResponse(['error' => 'No se encontró la solicitud.'], 404);
jsonResponse(['ok' => true, 'message' => 'Estado actualizado.']);
