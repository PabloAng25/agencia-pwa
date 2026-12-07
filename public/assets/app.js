/**
 * Controlador público de Agencia Creativa Visual.
 *
 * Este archivo funciona aunque todavía falten secciones del index.php.
 * Los selectores inexistentes se omiten sin romper el resto de la PWA.
 *
 * PENDIENTE DE INTEGRACIÓN CON TUS COMPAÑEROS:
 * - index.php debe cargarlo con: <script type="module" src="./assets/app.js"></script>
 * - El formulario de cotización usará los IDs descritos en GUIA_INTEGRACION.md.
 * - Los botones Push tendrán id="subscribe" e id="unsubscribe".
 * - La Home debe ser PÚBLICA: nunca mostrar datos privados del admin en ella.
 */

import {
  abrirBaseDatos,
  crearCotizacion,
  listarCotizaciones,
  obtenerCotizacion,
  actualizarCotizacion,
  eliminarCotizacion
} from './db.js';

const $ = id => document.getElementById(id);
const PREFERENCES_KEY = 'acv_preferences_v1';
let swRegistrationPromise = null;
let editandoId = null;

function avisar(id, mensaje, tipo = 'info') {
  const nodo = $(id);
  if (nodo) {
    nodo.textContent = mensaje;
    nodo.dataset.estado = tipo;
    nodo.setAttribute('role', 'status');
  }
  if (tipo === 'error') console.warn(mensaje);
}

function mensajeError(error) {
  if (!navigator.onLine || error instanceof TypeError) {
    return 'No hay conexión con el servidor. Las cotizaciones locales siguen disponibles.';
  }
  return error?.message || 'Ocurrió un error inesperado.';
}

function actualizarConexion() {
  const conectado = navigator.onLine;
  avisar('connection-status', conectado ? 'Con conexión' : 'Sin conexión — puedes guardar borradores', conectado ? 'ok' : 'offline');
}

/** El registro del SW es INDEPENDIENTE de IndexedDB y de Web Push. */
async function registrarSW() {
  if (!('serviceWorker' in navigator)) {
    throw new Error('Este navegador no admite Service Workers.');
  }
  if (!window.isSecureContext) {
    throw new Error('La PWA requiere HTTPS o localhost.');
  }
  if (!swRegistrationPromise) {
    swRegistrationPromise = navigator.serviceWorker.register('./sw.js', { scope: './' })
      .then(() => navigator.serviceWorker.ready)
      .catch(error => {
        swRegistrationPromise = null;
        throw error;
      });
  }
  return swRegistrationPromise;
}

async function iniciarPWA() {
  actualizarConexion();
  window.addEventListener('online', actualizarConexion);
  window.addEventListener('offline', actualizarConexion);

  try {
    await registrarSW();
    avisar('pwa-status', 'Aplicación preparada para uso sin conexión tras guardar los recursos.','ok');
  } catch (error) {
    avisar('pwa-status', `Service Worker: ${error.message}`, 'error');
  }
}

function camposCotizacion() {
  return {
    servicio: $('quote-service')?.value || '',
    descripcion: $('quote-description')?.value || '',
    nombre: $('quote-name')?.value || '',
    email: $('quote-email')?.value || '',
    presupuesto: $('quote-budget')?.value || '',
    fechaEntrega: $('quote-deadline')?.value || ''
  };
}

/** Local Storage: conserva preferencias no sensibles entre visitas. */
function leerPreferencias() {
  try {
    const guardado = localStorage.getItem(PREFERENCES_KEY);
    if (!guardado) return {};
    const datos = JSON.parse(guardado);
    return datos && typeof datos === 'object' && !Array.isArray(datos) ? datos : {};
  } catch (error) {
    console.warn('[Local Storage] No se pudieron leer las preferencias:', error);
    return {};
  }
}

function aplicarPreferencias() {
  const preferencias = leerPreferencias();
  const servicio = $('quote-service');
  const presupuesto = $('quote-budget');

  if (servicio && preferencias.servicio &&
      Array.from(servicio.options).some(opcion => opcion.value === preferencias.servicio)) {
    servicio.value = preferencias.servicio;
  }
  if (presupuesto && preferencias.presupuesto &&
      Array.from(presupuesto.options).some(opcion => opcion.value === preferencias.presupuesto)) {
    presupuesto.value = preferencias.presupuesto;
  }

  if (localStorageDisponible()) {
    avisar('preferences-feedback', 'Tus preferencias se conservan en este dispositivo.', 'ok');
  }
}

function localStorageDisponible() {
  try {
    const prueba = '__acv_storage_test__';
    localStorage.setItem(prueba, '1');
    localStorage.removeItem(prueba);
    return true;
  } catch {
    return false;
  }
}

function guardarPreferencias() {
  try {
    const preferencias = {
      servicio: $('quote-service')?.value || '',
      presupuesto: $('quote-budget')?.value || ''
    };
    localStorage.setItem(PREFERENCES_KEY, JSON.stringify(preferencias));
    avisar('preferences-feedback', 'Preferencias guardadas en este dispositivo.', 'ok');
  } catch (error) {
    avisar('preferences-feedback', 'El navegador no permitió guardar las preferencias.', 'error');
  }
}

function elemento(etiqueta, texto, clase = '') {
  const nodo = document.createElement(etiqueta);
  if (texto !== undefined) nodo.textContent = String(texto);
  if (clase) nodo.className = clase;
  return nodo;
}

async function pintarCotizaciones() {
  const lista = $('quote-list');
  if (!lista) return; // index.php pendiente: no interrumpir Push ni el SW.
  const registros = await listarCotizaciones();
  lista.replaceChildren();

  if (registros.length === 0) {
    lista.append(elemento('p', 'Todavía no tienes borradores de cotización.'));
    return;
  }

  for (const item of registros) {
    const articulo = elemento('article', undefined, 'cotizacion-card');
    const titulo = elemento('h3', item.servicio);
    const descripcion = elemento('p', item.descripcion);
    const etiqueta = elemento('small', 'Borrador local · No enviado a la agencia');
    const acciones = elemento('div', undefined, 'cotizacion-acciones');

    const editar = elemento('button', 'Editar');
    editar.type = 'button';
    editar.dataset.action = 'edit';
    editar.dataset.id = item.id;
    const borrar = elemento('button', 'Eliminar');
    borrar.type = 'button';
    borrar.dataset.action = 'delete';
    borrar.dataset.id = item.id;

    acciones.append(editar, borrar);
    articulo.append(titulo, descripcion, etiqueta, acciones);
    lista.append(articulo);
  }
}

async function inicializarCotizaciones() {
  aplicarPreferencias();
  $('quote-service')?.addEventListener('change', guardarPreferencias);
  $('quote-budget')?.addEventListener('change', guardarPreferencias);

  try {
    await abrirBaseDatos();
    await pintarCotizaciones();
  } catch (error) {
    avisar('quote-feedback', `IndexedDB: ${error.message}`, 'error');
    return;
  }

  const formulario = $('quote-form');
  if (formulario) {
    formulario.addEventListener('submit', async event => {
      event.preventDefault();
      const boton = formulario.querySelector('[type="submit"]');
      if (boton) boton.disabled = true;
      try {
        const datos = camposCotizacion();
        if (!datos.nombre.trim() || !datos.email.trim()) {
          throw new Error('Escribe tu nombre y correo electrónico para que podamos responderte.');
        }
        // La solicitud se guarda en el servidor para que el administrador pueda verla.
        const resultado = await api('request.php', datos);
        if (editandoId !== null) {
          await eliminarCotizacion(editandoId);
          editandoId = null;
        }
        formulario.reset();
        aplicarPreferencias();
        await pintarCotizaciones();
        avisar('quote-feedback', resultado.message || '¡Solicitud enviada! La agencia ya puede verla desde el panel de administración.', 'ok');
      } catch (error) {
        avisar('quote-feedback', mensajeError(error), 'error');
      } finally {
        if (boton) boton.disabled = false;
      }
    });
  }

  // Los borradores siguen siendo locales y separados de las solicitudes enviadas.
  $('quote-save-draft')?.addEventListener('click', async () => {
    const boton = $('quote-save-draft');
    if (boton) boton.disabled = true;
    try {
      const datos = camposCotizacion();
      if (!datos.servicio.trim() || !datos.descripcion.trim()) {
        throw new Error('Selecciona un servicio y describe tu proyecto para guardar el borrador.');
      }
      if (editandoId !== null) {
        await actualizarCotizacion(editandoId, datos);
        editandoId = null;
      } else {
        await crearCotizacion(datos);
      }
      formulario?.reset();
      aplicarPreferencias();
      await pintarCotizaciones();
      avisar('quote-feedback', 'Borrador guardado únicamente en este dispositivo. Para enviarlo a la agencia, pulsa «Enviar solicitud».', 'ok');
    } catch (error) {
      avisar('quote-feedback', error.message, 'error');
    } finally {
      if (boton) boton.disabled = false;
    }
  });

  $('quote-list')?.addEventListener('click', async event => {
    const boton = event.target.closest('button[data-action][data-id]');
    if (!boton) return;
    const id = Number(boton.dataset.id);
    try {
      if (boton.dataset.action === 'delete') {
        if (!window.confirm('¿Eliminar este borrador guardado?')) return;
        await eliminarCotizacion(id);
        if (editandoId === id) editandoId = null;
        avisar('quote-feedback', 'Borrador eliminado.', 'ok');
        await pintarCotizaciones();
      } else if (boton.dataset.action === 'edit') {
        const datos = await obtenerCotizacion(id);
        if (!datos) throw new Error('No se encontró el borrador.');
        if (!$('quote-form') || !$('quote-service') || !$('quote-description')) {
          throw new Error('Falta el formulario de edición en index.php.');
        }
        for (const [campo, valor] of Object.entries({
          'quote-service': datos.servicio,
          'quote-description': datos.descripcion,
          'quote-name': datos.nombre,
          'quote-email': datos.email,
          'quote-budget': datos.presupuesto,
          'quote-deadline': datos.fechaEntrega
        })) {
          if ($(campo)) $(campo).value = valor ?? '';
        }
        editandoId = id;
        avisar('quote-feedback', 'Borrador cargado. Pulsa «Enviar solicitud» para enviarlo a la agencia o «Guardar borrador» para conservarlo localmente.');
        $('quote-form').scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    } catch (error) {
      avisar('quote-feedback', error.message, 'error');
    }
  });

  $('quote-cancel-edit')?.addEventListener('click', () => {
    editandoId = null;
    $('quote-form')?.reset();
    aplicarPreferencias();
    avisar('quote-feedback', 'Edición cancelada.');
  });
}

function pushDisponible() {
  return 'serviceWorker' in navigator &&
    'PushManager' in window &&
    'Notification' in window &&
    window.isSecureContext;
}

function convertirClaveVapid(valor) {
  const base64 = valor.replace(/-/g, '+').replace(/_/g, '/');
  const conRelleno = base64 + '='.repeat((4 - base64.length % 4) % 4);
  const texto = atob(conRelleno);
  return Uint8Array.from(texto, caracter => caracter.charCodeAt(0));
}

async function api(ruta, datos) {
  const opciones = {
    credentials: 'same-origin',
    cache: 'no-store',
    headers: { Accept: 'application/json' }
  };
  if (datos !== undefined) {
    // El bootstrap.php exige el CSRF del MISMO navegador/sesión.
    const tokenResponse = await fetch('./api/session.php', {
      credentials: 'same-origin', cache: 'no-store'
    });
    if (!tokenResponse.ok) throw new Error('No se pudo obtener la sesión PHP.');
    const sesion = await tokenResponse.json();
    opciones.method = 'POST';
    opciones.headers['Content-Type'] = 'application/json';
    opciones.headers['X-CSRF-Token'] = sesion.csrf;
    opciones.body = JSON.stringify(datos);
  }
  const response = await fetch(`./api/${ruta}`, opciones);
  const contenido = await response.json().catch(() => ({}));
  if (!response.ok) {
    throw new Error(contenido.error || `Error del servidor (HTTP ${response.status}).`);
  }
  return contenido;
}

async function actualizarEstadoPush() {
  if (!pushDisponible()) {
    avisar('status', 'Push requiere HTTPS/localhost y un navegador compatible.');
    return;
  }
  try {
    const registro = await registrarSW();
    const suscripcion = await registro.pushManager.getSubscription();
    avisar('status', suscripcion
      ? 'Este navegador tiene una suscripción push activa.'
      : 'Puedes activar las notificaciones de la agencia.');
  } catch (error) {
    avisar('status', mensajeError(error), 'error');
  }
}

// Debe ejecutarse a raíz del clic para que el navegador permita solicitar permiso.
async function suscribirsePush() {
  if (!pushDisponible()) {
    avisar('status', 'Tu navegador no admite notificaciones push o no estás en HTTPS/localhost.', 'error');
    return;
  }
  try {
    if (Notification.permission === 'denied') {
      throw new Error('El permiso está bloqueado. Cámbialo en la configuración del navegador.');
    }
    const permiso = Notification.permission === 'granted'
      ? 'granted'
      : await Notification.requestPermission();
    if (permiso !== 'granted') throw new Error('No se otorgó permiso para notificaciones.');

    const registro = await registrarSW();
    let suscripcion = await registro.pushManager.getSubscription();
    if (!suscripcion) {
      const configuracion = await api('config.php');
      suscripcion = await registro.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: convertirClaveVapid(configuracion.publicKey)
      });
    }
    const resultado = await api('subscribe.php', { subscription: suscripcion.toJSON() });
    avisar('status', `Notificaciones activadas. Suscripciones registradas: ${resultado.count}.`, 'ok');
  } catch (error) {
    avisar('status', mensajeError(error), 'error');
  }
}

async function cancelarPush() {
  if (!pushDisponible()) {
    avisar('status', 'Este dispositivo no admite notificaciones push.', 'error');
    return;
  }
  try {
    const registro = await registrarSW();
    const suscripcion = await registro.pushManager.getSubscription();
    if (!suscripcion) {
      avisar('status', 'No existe una suscripción local activa.');
      return;
    }
    // Primero informar al servidor; si falla, evitar que quede un estado engañoso.
    await api('unsubscribe.php', { subscription: suscripcion.toJSON() });
    await suscripcion.unsubscribe();
    avisar('status', 'Notificaciones canceladas en servidor y navegador.', 'ok');
  } catch (error) {
    avisar('status', mensajeError(error), 'error');
  }
}

function inicializarPush() {
  $('subscribe')?.addEventListener('click', suscribirsePush);
  $('unsubscribe')?.addEventListener('click', cancelarPush);
  // No hay envío público: api/send.php se usa SOLO desde admin/index.php.
  if ($('status') || $('subscribe') || $('unsubscribe')) actualizarEstadoPush();
}

function inicializarInstalacion() {
  const boton = $('install-button'); // Opcional, lo creará tu compañero si quiere.
  if (!boton) return;
  boton.hidden = true;
  let eventoInstalacion = null;
  window.addEventListener('beforeinstallprompt', event => {
    event.preventDefault();
    eventoInstalacion = event;
    boton.hidden = false;
  });
  boton.addEventListener('click', async () => {
    if (!eventoInstalacion) return;
    eventoInstalacion.prompt();
    await eventoInstalacion.userChoice;
    eventoInstalacion = null;
    boton.hidden = true;
  });
  window.addEventListener('appinstalled', () => { boton.hidden = true; });
}

function iniciar() {
  // No bloquear una función porque otra falle.
  void iniciarPWA();
  void inicializarCotizaciones();
  inicializarPush();
  inicializarInstalacion();
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', iniciar, { once: true });
} else {
  iniciar();
}

// PENDIENTE FUTURO: el área admin utiliza sus propios archivos PHP y JS.
// No se debe colocar aquí el antiguo listener #sendForm de la práctica escolar.
