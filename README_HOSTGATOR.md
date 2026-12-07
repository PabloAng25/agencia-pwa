# Agencia Creativa Visual — preparación para HostGator

## Requisitos del servidor

- PHP 8.2 o superior (se recomienda PHP 8.3).
- Extensiones PHP: cURL, mbstring y OpenSSL.
- HTTPS activo para el dominio.
- Carpeta `storage/` con permiso de escritura para PHP.

## Estructura y seguridad

La carpeta `public/` debe ser la raíz pública del dominio (document root). Las carpetas `config/`, `src/`, `storage/`, `tools/` y `vendor/` deben permanecer fuera de la raíz pública. No subas `config/settings.php` ni `config/vapid.json` a `public_html`.

Ejemplo de estructura en la cuenta de hosting:

```text
/home/USUARIO/agencia-visual/
  config/
  src/
  storage/
  tools/
  vendor/
  public/       <- document root del dominio
```

Si HostGator no permite cambiar el document root del dominio principal, no copies todo el proyecto dentro de `public_html`: primero configura un subdominio o solicita adaptar las rutas para mantener los archivos privados fuera de la carpeta pública.

## Preparación

1. En cPanel abre **MultiPHP Manager** (o la opción **Cambiar versión de PHP** del portal HostGator).
2. Selecciona el dominio y aplica PHP 8.3, o PHP 8.2 si 8.3 no está disponible.
3. Confirma que cURL, mbstring y OpenSSL estén habilitadas.
4. Copia `config/settings.example.php` como `config/settings.php`.
5. En `config/settings.php`, coloca un correo real en `vapid_subject`, define un usuario administrativo nuevo y pega el hash de una contraseña fuerte.
6. Genera un hash de contraseña en una terminal con PHP:

   ```bash
   php -r "echo password_hash('CAMBIA_ESTA_CONTRASENA', PASSWORD_DEFAULT), PHP_EOL;"
   ```

   No uses literalmente el ejemplo; crea una contraseña única y no la compartas.
7. Genera un par VAPID NUEVO (no reutilices claves que hayan sido compartidas o publicadas):

   ```bash
   php tools/generate-vapid.php
   ```

   El comando crea `config/vapid.json`. Conserva la clave privada fuera de `public/`.
8. Asegura que `storage/` sea escribible por PHP. Si el servidor no puede crear `storage/subscriptions.json`, crea ese archivo con el contenido `[]` y concede permisos de escritura al propietario/usuario del servidor, sin usar permisos 777.
9. Sube la carpeta del proyecto fuera del document root y configura el document root del dominio para apuntar a `public/`.
10. Activa/valida el certificado SSL y abre la PWA mediante `https://`.

## Dependencias

Esta copia para GitHub no incluye `vendor/`. Para instalar las dependencias, ejecuta desde la raíz del proyecto:

```bash
composer install --no-dev --optimize-autoloader
```

No ejecutes Composer con una versión de PHP inferior a la indicada en `composer.json`.

## Pruebas después de publicar

1. Abre la página principal y confirma que no haya errores PHP ni JavaScript.
2. En Chrome/Edge abre DevTools → Application y comprueba el manifiesto y el Service Worker.
3. Guarda un borrador, recarga y comprueba que siga en la lista; edítalo y elimínalo.
4. Cambia servicio y presupuesto, recarga y comprueba que Local Storage restaure esas preferencias.
5. Abre la PWA una vez con Internet; después usa DevTools → Network → Offline y recarga. Verifica que la Home, CSS, JS e imágenes sigan disponibles.
6. Activa Push desde la página pública. Inicia sesión en `/admin/login.php` y envía un aviso de prueba.
7. Comprueba que la notificación llegue incluso después de cerrar la pestaña. La entrega depende también del navegador, permisos y servicio Push.
8. Vuelve a cancelar la suscripción y confirma que desaparezca del servidor y del navegador.

## Importante

- IndexedDB y Local Storage son almacenamiento local por navegador/dispositivo; no sincronizan datos entre usuarios.
- En esta versión de trabajo, las cotizaciones todavía se guardan como borradores locales. El envío real al servidor, la notificación por correo y el listado de clientes en el panel administrativo se implementarán y probarán en la siguiente etapa.
- El Service Worker no debe almacenar respuestas privadas de `/admin/` ni `/api/`.
- Nunca publiques `config/`, `storage/`, `.env`, claves privadas, hashes o credenciales dentro de `public/`.
