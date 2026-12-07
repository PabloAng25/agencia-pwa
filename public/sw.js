const CACHE_VERSION = 'agencia-visual-v6';
const CACHE_PREFIX = 'agencia-visual-';
const SCOPE = self.registration.scope;
const HOME = new URL('./', SCOPE).href;
const INDEX_PHP = new URL('./index.php', SCOPE).href;
const OFFLINE = new URL('./offline.html', SCOPE).href;
const APP_PATH = new URL(SCOPE).pathname;
const API_PATH = new URL('./api/', SCOPE).pathname;
const ADMIN_PATH = new URL('./admin/', SCOPE).pathname;
const IMAGES_PATH = new URL('./assets/images/', SCOPE).pathname;

const PRECACHE = [
  './',
  './index.php',
  './offline.html',
  './assets/app.js',
  './assets/db.js',
  './assets/portfolio.js',
  './assets/styles.css',
  './manifest.webmanifest',
  './icons/icon-192.png',
  './icons/icon-512.png',
  './assets/images/fotografia-publicitaria.svg',
  './assets/images/render-producto-3d.svg',
  './assets/images/animacion-3d-concepto.svg'
];

const SHELL_URLS = new Set(PRECACHE.map(path => new URL(path, SCOPE).href));

function enAreaPrivada(url) {
  return url.pathname.startsWith(API_PATH) || url.pathname.startsWith(ADMIN_PATH);
}

function esHome(url) {
  return url.pathname === APP_PATH || url.pathname === new URL(INDEX_PHP).pathname;
}

// La instalación solo termina si TODOS los recursos esenciales se guardan.
// Así evitamos declarar lista una PWA cuyo App Shell esté incompleto.
self.addEventListener('install', event => {
  event.waitUntil((async () => {
    const cache = await caches.open(CACHE_VERSION);
    const recursos = PRECACHE.map(path => new URL(path, SCOPE).href);
    await cache.addAll(recursos);
    await self.skipWaiting();
  })());
});

self.addEventListener('activate', event => {
  event.waitUntil((async () => {
    const keys = await caches.keys();
    await Promise.all(keys
      .filter(key => key !== CACHE_VERSION &&
        (key.startsWith(CACHE_PREFIX) || key === 'avisos-php-v1'))
      .map(key => caches.delete(key)));
    await self.clients.claim();
  })());
});

self.addEventListener('fetch', event => {
  const request = event.request;
  if (request.method !== 'GET') return;
  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;
  if (!url.pathname.startsWith(APP_PATH)) return;

  // Nunca guardar sesiones, configuraciones ni respuestas del administrador.
  if (enAreaPrivada(url)) return;

  // Página principal: usar shell offline, si se ha visitado/precargado.
  if (request.mode === 'navigate' && esHome(url)) {
    event.respondWith((async () => {
      const cache = await caches.open(CACHE_VERSION);
      const local = await cache.match(HOME) || await cache.match(INDEX_PHP);
      if (local) return local;
      try {
        const response = await fetch(request);
        if (response.ok) await cache.put(HOME, response.clone());
        return response;
      } catch {
        return (await cache.match(OFFLINE)) || new Response('Sin conexión', { status: 503 });
      }
    })());
    return;
  }

  // App Shell: cache-first. No hace solicitudes remotas cuando ya está cacheado.
  const shellUrl = [...SHELL_URLS].find(x => new URL(x).pathname === url.pathname);
  if (shellUrl) {
    event.respondWith((async () => {
      const cache = await caches.open(CACHE_VERSION);
      const local = await cache.match(shellUrl);
      if (local) return local;
      try {
        const response = await fetch(request);
        if (response.ok) await cache.put(shellUrl, response.clone());
        return response;
      } catch {
        return Response.error();
      }
    })());
    return;
  }

  // Galería: cache-first en las imágenes públicas vistas previamente.
  if (request.destination === 'image' && url.pathname.startsWith(IMAGES_PATH)) {
    event.respondWith((async () => {
      const cache = await caches.open(CACHE_VERSION);
      const local = await cache.match(request);
      if (local) return local;
      try {
        const response = await fetch(request);
        if (response.ok) {
          try { await cache.put(request, response.clone()); }
          catch (error) { console.warn('[SW] Almacenamiento lleno:', error); }
        }
        return response;
      } catch {
        return Response.error();
      }
    })());
    return;
  }

  // Otra página pública no precargada: intentar red; fallback de solo lectura.
  if (request.mode === 'navigate') {
    event.respondWith((async () => {
      try { return await fetch(request); }
      catch {
        const cache = await caches.open(CACHE_VERSION);
        return (await cache.match(OFFLINE)) || new Response('Sin conexión', { status: 503 });
      }
    })());
  }
});

// Reutiliza el motor Push existente de tu proyecto PHP.
self.addEventListener('push', event => {
  console.log('[PUSH] Evento recibido');

  let message = {
    title: 'LAIT STUDIOS',
    body: 'Tenemos novedades sobre nuestros servicios creativos.',
    url: './'
};

  if (event.data) {
    try {
      message = { ...message, ...event.data.json() };
    } catch (error) {
      console.error('[PUSH] Error leyendo el mensaje:', error);
      message.body = event.data.text();
    }
  }

  let destino = HOME;

  try {
    const candidate = new URL(String(message.url || './'), SCOPE);

    if (
      candidate.origin === self.location.origin &&
      candidate.pathname.startsWith(APP_PATH) &&
      !enAreaPrivada(candidate)
    ) {
      destino = candidate.href;
    }
  } catch (error) {
    console.error('[PUSH] Error en la URL:', error);
  }

  event.waitUntil((async () => {
    try {
      console.log('[PUSH] Intentando mostrar notificación');

      await self.registration.showNotification(
            String(message.title || 'LAIT STUDIOS'),       
        {
          body: String(message.body || 'Tenemos novedades.'),
          icon: new URL('./icons/icon-192.png', SCOPE).href,
          badge: new URL('./icons/icon-192.png', SCOPE).href,
          tag: 'lait-studios',
          renotify: true,
          silent: false,
          data: { url: destino }
        }
      );

      console.log('[PUSH] Notificación mostrada correctamente');
    } catch (error) {
      console.error('[PUSH] ERROR AL MOSTRAR:', error);
    }
  })());
}); 

self.addEventListener('notificationclick', event => {
  event.notification.close();
  const destino = event.notification.data?.url || HOME;
  event.waitUntil((async () => {
    const ventanas = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
    for (const ventana of ventanas) {
      if (ventana.url === destino) {
        await ventana.focus();
        return;
      }
    }
    await self.clients.openWindow(destino);
  })());
});
