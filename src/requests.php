<?php
declare(strict_types=1);

/** Lee y modifica solicitudes con bloqueo para evitar escrituras simultáneas. */
function updateRequests(callable $callback): mixed {
    $path = ROOT_DIR . '/storage/requests.json';
    $fp = fopen($path, 'c+');
    if (!$fp || !flock($fp, LOCK_EX)) {
        if (is_resource($fp)) fclose($fp);
        jsonResponse(['error' => 'No se pudo abrir el almacenamiento de solicitudes.'], 500);
    }

    rewind($fp);
    $content = stream_get_contents($fp);
    $requests = $content !== false && trim($content) !== ''
        ? json_decode($content, true)
        : [];

    if (!is_array($requests)) {
        flock($fp, LOCK_UN);
        fclose($fp);
        jsonResponse(['error' => 'El archivo de solicitudes contiene JSON inválido.'], 500);
    }

    $result = $callback($requests);

    rewind($fp);
    ftruncate($fp, 0);
    $written = fwrite($fp, json_encode(array_values($requests), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if ($written === false) {
        jsonResponse(['error' => 'No se pudieron guardar los cambios.'], 500);
    }

    return $result;
}

function readRequests(): array {
    $path = ROOT_DIR . '/storage/requests.json';
    if (!is_file($path)) return [];
    $content = file_get_contents($path);
    if ($content === false || trim($content) === '') return [];
    $requests = json_decode($content, true);
    if (!is_array($requests)) {
        jsonResponse(['error' => 'El archivo de solicitudes contiene JSON inválido.'], 500);
    }
    return array_values($requests);
}
