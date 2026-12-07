<?php
declare(strict_types=1);

require __DIR__ . '/../../src/auth.php';
adminRequirePage();

header('Cache-Control: no-store, private');
header('X-Frame-Options: DENY');
$username = htmlspecialchars((string) ($_SESSION['admin_name'] ?? 'admin'), ENT_QUOTES, 'UTF-8');
$csrf = htmlspecialchars((string) $_SESSION['csrf'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Administrador | Agencia Creativa Visual</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; background: #f4f2fa; color: #211c35; font: 16px/1.5 system-ui, sans-serif; }
    main { width: min(100% - 32px, 980px); margin: 32px auto 60px; }
    header { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 22px; }
    h1 { font-size: 1.8rem; margin: 0 0 4px; }
    h2 { margin: 0 0 8px; }
    h3 { margin: 0 0 8px; }
    p { color: #595468; }
    .card { background: #fff; padding: 24px; border-radius: 18px; box-shadow: 0 10px 35px #211c3515; margin: 18px 0; }
    label { display: block; margin-top: 13px; font-weight: 600; }
    input, textarea, select { width: 100%; padding: 11px; margin-top: 6px; border: 1px solid #c9c4d4; border-radius: 9px; font: inherit; }
    textarea { min-height: 110px; resize: vertical; }
    button, .mail-link { display: inline-block; border: 0; border-radius: 9px; padding: 10px 14px; font: inherit; font-weight: 700; cursor: pointer; text-decoration: none; }
    .primary { background: #30265a; color: #fff; margin-top: 15px; }
    .secondary { background: #e7e4f0; color: #211c35; }
    .mail-link { background: #e9f4ee; color: #17643c; }
    button:disabled { opacity: .6; cursor: wait; }
    #result, #requests-status { white-space: pre-wrap; padding-top: 8px; }
    .request-list { display: grid; gap: 14px; margin-top: 16px; }
    .request-card { border: 1px solid #e5e1ee; border-radius: 14px; padding: 18px; background: #fff; }
    .request-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .request-meta { display: grid; grid-template-columns: repeat(auto-fit,minmax(190px,1fr)); gap: 8px 18px; margin: 12px 0; }
    .request-meta p { margin: 0; overflow-wrap: anywhere; }
    .request-message { background: #f7f6fa; border-radius: 10px; padding: 12px; white-space: pre-wrap; overflow-wrap: anywhere; color: #302b40; }
    .request-actions { display: flex; align-items: end; gap: 10px; flex-wrap: wrap; margin-top: 12px; }
    .request-actions label { flex: 1; min-width: 180px; margin: 0; }
    .request-actions button { margin: 0; }
    .muted { font-size: .9rem; color: #777184; }
    @media (max-width: 560px) { .card { padding: 17px; } }
  </style>
</head>
<body>
<main>
  <header>
    <div>
      <h1>Panel de administración</h1>
      <p>Sesión iniciada como <?= $username ?></p>
    </div>
    <form method="post" action="logout.php">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <button class="secondary" type="submit">Cerrar sesión</button>
    </form>
  </header>

  <section class="card" aria-labelledby="requests-title">
    <div class="request-top">
      <div>
        <h2 id="requests-title">Peticiones de usuarios</h2>
        <p>Consulta los datos y mensajes que envían desde el formulario de la página.</p>
      </div>
      <button class="secondary" id="refresh-requests" type="button">Actualizar lista</button>
    </div>
    <p id="requests-status" role="status" aria-live="polite">Cargando solicitudes...</p>
    <div id="requests-list" class="request-list"></div>
  </section>

  <section class="card" aria-labelledby="send-title">
    <h2 id="send-title">Enviar novedad a los suscriptores</h2>
    <p>El aviso se enviará a las suscripciones guardadas en el servidor.</p>
    <form id="push-form">
      <label for="title">Título (máximo 90 caracteres)</label>
      <input id="title" name="title" maxlength="90" required placeholder="Nuevo servicio de animación 3D">
      <label for="body">Mensaje (máximo 250 caracteres)</label>
      <textarea id="body" name="body" maxlength="250" required placeholder="Conoce nuestros trabajos y promociones."></textarea>
      <button class="primary" id="send-button" type="submit">Enviar notificación</button>
      <p id="result" role="status" aria-live="polite"></p>
    </form>
  </section>
</main>
<script>
'use strict';
const csrf = <?= json_encode((string) $_SESSION['csrf'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const requestsList = document.getElementById('requests-list');
const requestsStatus = document.getElementById('requests-status');
const statusOptions = ['Nuevo', 'En revisión', 'Respondido', 'Cerrado'];

function node(tag, value, className) {
  const el = document.createElement(tag);
  if (value !== undefined && value !== null) el.textContent = String(value);
  if (className) el.className = className;
  return el;
}

async function cargarSolicitudes() {
  requestsStatus.textContent = 'Cargando solicitudes...';
  try {
    const response = await fetch('../api/admin-requests.php', {
      credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json' }
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'No se pudieron cargar las solicitudes.');
    const requests = Array.isArray(data.requests) ? data.requests : [];
    requestsList.replaceChildren();
    requestsStatus.textContent = requests.length
      ? `Solicitudes recibidas: ${requests.length}`
      : 'Todavía no hay peticiones. Cuando un usuario envíe el formulario, aparecerá aquí.';

    for (const item of requests) {
      const card = node('article', undefined, 'request-card');
      const top = node('div', undefined, 'request-top');
      const heading = node('div');
      heading.append(node('h3', item.servicio || 'Solicitud sin servicio'));
      heading.append(node('div', `${item.nombre || 'Sin nombre'} · ${item.email || 'Sin correo'}`, 'muted'));
      const state = node('strong', item.estado || 'Nuevo');
      top.append(heading, state);
      card.append(top);

      const meta = node('div', undefined, 'request-meta');
      meta.append(node('p', `Presupuesto: ${item.presupuesto || 'Por definir'}`));
      meta.append(node('p', `Fecha deseada: ${item.fechaEntrega || 'No especificada'}`));
      const created = item.creadoEn ? new Date(item.creadoEn).toLocaleString('es-MX') : 'Sin fecha';
      meta.append(node('p', `Recibida: ${created}`));
      card.append(meta);
      card.append(node('p', item.descripcion || 'Sin descripción.', 'request-message'));

      const actions = node('div', undefined, 'request-actions');
      const label = node('label', 'Estado de la petición');
      const select = node('select');
      for (const optionValue of statusOptions) {
        const option = node('option', optionValue);
        option.value = optionValue;
        option.selected = (item.estado || 'Nuevo') === optionValue;
        select.append(option);
      }
      label.append(select);
      const update = node('button', 'Guardar estado', 'primary');
      update.type = 'button';
      update.addEventListener('click', () => actualizarEstado(item.id, select.value, update));
      const mail = node('a', 'Responder por correo', 'mail-link');
      mail.href = `mailto:${item.email || ''}?subject=${encodeURIComponent('Respuesta a tu solicitud - Agencia Creativa Visual')}`;
      actions.append(label, update, mail);
      card.append(actions);
      requestsList.append(card);
    }
  } catch (error) {
    requestsStatus.textContent = error.message;
  }
}

async function actualizarEstado(id, estado, button) {
  button.disabled = true;
  try {
    const response = await fetch('../api/admin-request-status.php', {
      method: 'POST', credentials: 'same-origin', cache: 'no-store',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf, Accept: 'application/json' },
      body: JSON.stringify({ id, estado })
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error || 'No se pudo actualizar el estado.');
    await cargarSolicitudes();
  } catch (error) {
    requestsStatus.textContent = error.message;
    button.disabled = false;
  }
}

document.getElementById('refresh-requests').addEventListener('click', cargarSolicitudes);
void cargarSolicitudes();

const form = document.getElementById('push-form');
const result = document.getElementById('result');
const sendButton = document.getElementById('send-button');
form.addEventListener('submit', async event => {
  event.preventDefault();
  const title = document.getElementById('title').value.trim();
  const body = document.getElementById('body').value.trim();
  if (!title || !body) return;
  sendButton.disabled = true;
  result.textContent = 'Enviando notificaciones...';
  try {
    const response = await fetch('../api/send.php', {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
      body: JSON.stringify({ title, body })
    });
    const data = await response.json();
    if (!response.ok) {
      result.textContent = data.error || 'No fue posible enviar el aviso.';
      return;
    }
    result.textContent = `Aceptadas: ${data.accepted}. Fallidas: ${data.failed}.`;
  } catch (error) {
    result.textContent = 'Error de conexión con el servidor.';
  } finally {
    sendButton.disabled = false;
  }
});
</script>
</body>
</html>
