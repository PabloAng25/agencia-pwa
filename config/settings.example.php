<?php
declare(strict_types=1);

// Copia este archivo como config/settings.php y cambia los tres valores.
return [
    'vapid_subject' => 'mailto:tu-correo-real@ejemplo.com',
    'admin_username' => 'cambia_este_usuario',
    // Sustituye el texto por el resultado de password_hash(..., PASSWORD_DEFAULT).
    'admin_password_hash' => 'PEGA_AQUI_EL_HASH_DE_TU_CONTRASENA',
];
