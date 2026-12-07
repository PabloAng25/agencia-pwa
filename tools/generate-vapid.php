<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Solo CLI'); }
require __DIR__ . '/../vendor/autoload.php';
use Minishlink\WebPush\VAPID;
$file=__DIR__ . '/../config/vapid.json';
if (file_exists($file)) { fwrite(STDERR,"Ya existe config/vapid.json. No sobrescribir: invalida suscripciones existentes.\n"); exit(1); }
$keys=VAPID::createVapidKeys();
file_put_contents($file,json_encode($keys,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),LOCK_EX);
@chmod($file,0600);
echo "Claves VAPID generadas correctamente (la privada no se muestra).\n";
