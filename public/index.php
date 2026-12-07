<?php
// Página pública de Agencia Creativa Visual.
$nombreAgencia = 'LAIT STUDIOS';
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#10091f">
  <meta name="description" content="Agencia creativa especializada en edición fotográfica, diseño visual, modelado y animación 3D, desarrollo de páginas PWA y análisis de datos con Power BI.">
  <meta name="color-scheme" content="dark">
  <title><?= htmlspecialchars($nombreAgencia, ENT_QUOTES, 'UTF-8') ?> | Creatividad sin límites</title>
  <link rel="manifest" href="./manifest.webmanifest">
  <link rel="icon" href="./icons/icon-192.png" type="image/png">
<link rel="stylesheet" href="./assets/styles.css?v=20261127c">
</head>
<body>

<!-- SPLASH SCREEN - Pantalla de presentación -->
<div id="splash-screen" class="splash-screen"
     aria-hidden="true">

  <div class="splash-content">

  <div class="splash-logo">
    <img src="./icons/icon-192.png" alt="LAIT STUDIOS">
  </div>

    <h2>LAIT STUDIOS</h2>

    <p>CREATIVIDAD SIN LÍMITES</p>

    <div class="splash-loader"></div>

  </div>

</div>

<noscript>
  <style>
    #splash-screen { display: none; }
  </style>
</noscript>

  <div class="ambient ambient-one" aria-hidden="true"></div>
  <div class="ambient ambient-two" aria-hidden="true"></div>

  

<header class="site-header">
    <a class="brand" href="#inicio" aria-label="LAIT STUDIOS, inicio">
        <img class="brand-logo" src="./icons/icon-192.png" alt="LAIT STUDIOS">
        <span class="brand-name">LAIT<span>STUDIOS</span></span>
    </a>


    <button class="menu-toggle" id="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false">☰</button>

    <nav class="main-nav" id="main-nav" aria-label="Navegación principal">
      <a href="#inicio">Inicio</a>
      <a href="#nosotros">¿Quiénes somos?</a>
      <a href="#servicios">Servicios</a>
      <a href="#portafolio">Portafolio</a>
      <a href="#cotizacion">Cotiza tu proyecto</a>
      <a href="./admin/login.php" aria-label="Acceso de administrador">Admin</a>
    </nav>

    <a class="header-cta" href="#cotizacion">Hablemos <span>↗</span></a>
</header>


  <main>
    <!-- INICIO -->
    <section class="hero section-wrap" id="inicio">
      <div class="hero-copy">
        <p class="eyebrow"><span class="pulse-dot"></span> ESTUDIO CREATIVO DIGITAL</p>
        <h1>Ideas que se ven.<br><span class="neon-text">Experiencias</span> que impactan.</h1>
        <p class="hero-description">
          Transformamos ideas en soluciones digitales y contenido visual.
          Creamos edición fotográfica, diseño digital, modelado y animación 3D,
          páginas PWA y análisis de datos con Power BI para marcas que quieren destacar.
        </p>

        <div class="hero-actions">
          <a class="button button-primary" href="#portafolio">Explorar proyectos <span>↗</span></a>
          <a class="button button-ghost" href="#servicios">Conocer servicios</a>
        </div>

        <div class="hero-stats">
          <div><strong>2D<span>+</span></strong><small>Edición visual</small></div>
          <i></i>
          <div><strong>3D</strong><small>Creatividad en movimiento</small></div>
          <i></i>
          <div><strong>∞</strong><small>Posibilidades</small></div>
        </div>
      </div>

      <div class="hero-art" aria-label="Composición abstracta de creatividad digital" role="img">
        <div class="art-orbit orbit-a"></div>
        <div class="art-orbit orbit-b"></div>
        <div class="art-core">
    <img src="./icons/icon-512.png" alt="LAIT STUDIOS">
</div>
        <div class="art-chip chip-top">✦ VISUAL DESIGN</div>
        <div class="art-chip chip-bottom">3D MOTION / PHOTO</div>
        <div class="art-spark spark-one">✳</div>
        <div class="art-spark spark-two">✦</div>
      </div>

      <a class="scroll-cue" href="#nosotros"><span></span> DESLIZA PARA DESCUBRIR</a>
    </section>

    <!-- QUIÉNES SOMOS -->
    <section class="section-wrap team-section" id="nosotros">
      <div class="section-heading">
        <div>
          <p class="eyebrow">CONOCE A NUESTRO EQUIPO</p>
          <h2>Personas detrás de <span class="neon-text">cada idea.</span></h2>
          <p>
            Somos un equipo creativo que combina tecnología, diseño y desarrollo
            digital para transformar ideas en soluciones visuales y funcionales.
          </p>
        </div>
      </div>

      <div class="service-grid team-grid">
        <article class="service-card team-card">
          <div class="team-photo">
           <img class="integrante-foto" src="./assets/images/integrante1.jpeg" alt="Pablo Quiroz" loading="lazy">
          </div>
         <h3>Pablo Quiroz</h3>
          <p>Especialista en modelado y animación 3D.</p>
        </article>

        <article class="service-card team-card">
          <div class="team-photo">
           <img class="integrante-foto" src="./assets/images/integrante2.jpeg" alt="Eduardo Gutierrez" loading="lazy">
          </div>
          <h3>Eduardo Gutierrez</h3>
          <p>Especialista en diseño gráfico y contenido visual.</p>
        </article>

        <article class="service-card team-card">
          <div class="team-photo">
           <img class="integrante-foto" src="./assets/images/integrante3.JPG" alt="Nicolas Cortez" loading="lazy">
          </div>
            <h3>Nicolas Cortez</h3>
          <p>Especialista en desarrollo web y soluciones digitales.</p>
        </article>
      </div>
    </section>

    <!-- SERVICIOS -->
    <section class="section-wrap services-section" id="servicios">
      <div class="section-heading">
        <div>
          <p class="eyebrow">LO QUE HACEMOS</p>
          <h2>Creatividad en <span class="neon-text">cada detalle.</span></h2>
        </div>
      </div>

      <div class="service-grid">
        <article class="service-card photo-card">
          <div class="service-icon">◈</div>
          <span class="card-index">01 / IMAGEN</span>
          <h3>Edición fotográfica</h3>
          <p>Retoque profesional, corrección de color, composición y fotografía publicitaria para comunicar la esencia de tu marca.</p>
          <a href="#cotizacion" class="text-link">Solicitar servicio <span>↗</span></a>
          <div class="service-glow"></div>
        </article>

        <article class="service-card three-card">
          <div class="service-icon">⬡</div>
          <span class="card-index">02 / MOVIMIENTO</span>
          <h3>Animación y modelado 3D</h3>
          <p>Modelado de productos, renders, escenas y animaciones tridimensionales que convierten conceptos en experiencias.</p>
          <a href="#cotizacion" class="text-link">Solicitar servicio <span>↗</span></a>
          <div class="service-glow"></div>
        </article>

        <article class="service-card design-card">
          <div class="service-icon">✳</div>
          <span class="card-index">03 / IDENTIDAD</span>
          <h3>Contenido visual</h3>
          <p>Piezas gráficas y recursos digitales pensados para redes sociales, campañas y comunicación de negocios.</p>
          <a href="#cotizacion" class="text-link">Solicitar servicio <span>↗</span></a>
          <div class="service-glow"></div>
        </article>

        <article class="service-card pwa-card">
          <div class="service-icon">⌘</div>
          <span class="card-index">04 / DESARROLLO WEB</span>
          <h3>Páginas PWA</h3>
          <p>Desarrollo de aplicaciones web progresivas, adaptables a celulares y computadoras, con funciones como instalación y acceso sin conexión.</p>
          <a href="#cotizacion" class="text-link">Solicitar servicio <span>↗</span></a>
          <div class="service-glow"></div>
        </article>

        <article class="service-card powerbi-card">
          <div class="service-icon">▥</div>
          <span class="card-index">05 / INTELIGENCIA DE NEGOCIOS</span>
          <h3>Análisis de datos en Power BI</h3>
          <p>Diseño de dashboards, indicadores y reportes interactivos para visualizar información y apoyar la toma de decisiones.</p>
          <a href="#cotizacion" class="text-link">Solicitar servicio <span>↗</span></a>
          <div class="service-glow"></div>
        </article>
      </div>
    </section>

    <!-- PORTAFOLIO -->
    <section class="portfolio-section" id="portafolio">
      <div class="section-wrap">
        <div class="section-heading">
          <div>
            <p class="eyebrow">UNA MUESTRA DE NUESTRA VISIÓN</p>
            <h2>Proyectos que <span class="neon-text">inspiran.</span></h2>
          </div>
        </div>

        <div class="portfolio-filters" role="group" aria-label="Filtrar portafolio">
          <button type="button" data-portfolio-filter="todos" aria-pressed="true">Todos</button>
          <button type="button" data-portfolio-filter="fotografia" aria-pressed="false">Fotografía</button>
          <button type="button" data-portfolio-filter="3d" aria-pressed="false">Diseño 3D</button>
          <button type="button" data-portfolio-filter="pwa" aria-pressed="false">Páginas PWA</button>
          <button type="button" data-portfolio-filter="powerbi" aria-pressed="false">Power BI</button>
        </div>

        
<div class="portfolio-grid">

  <!-- FOTOGRAFÍA PUBLICITARIA -->
  <article class="portfolio-item" data-portfolio-category="fotografia">
    <div class="portfolio-carousel">
      <img src="./assets/images/fotografia/edicion.png" alt="Fotografía publicitaria 1">
      <button class="carousel-btn prev" type="button" aria-label="Imagen anterior">❮</button>
      <button class="carousel-btn next" type="button" aria-label="Imagen siguiente">❯</button>
      <span class="carousel-counter">1 / 3</span>
    </div>
    <div class="portfolio-caption">
      <h3>Fotografía publicitaria</h3>
    </div>
    <script type="application/json" class="carousel-images">
      ["./assets/images/fotografia/edicion.png","./assets/images/fotografia/edicion2.jpeg","./assets/images/fotografia/edicion3.jpeg"]
    </script>
  </article>

  <!-- MODELADO 3D -->
  <article class="portfolio-item" data-portfolio-category="3d">
    <div class="portfolio-carousel">
      <img src="./assets/images/modelo3d/modelo.png" alt="Render de producto 3D 1">
      <button class="carousel-btn prev" type="button" aria-label="Imagen anterior">❮</button>
      <button class="carousel-btn next" type="button" aria-label="Imagen siguiente">❯</button>
      <span class="carousel-counter">1 / 3</span>
    </div>
    <div class="portfolio-caption">
      <h3>Modelado y renderizado 3D</h3>
    </div>
    <script type="application/json" class="carousel-images">
      ["./assets/images/modelo3d/modelo.png","./assets/images/modelo3d/modelo2.jpeg","./assets/images/modelo3d/modelo3.jpeg"]
    </script>
  </article>

  <!-- EDICIÓN DE VIDEO -->
  <article class="portfolio-item" data-portfolio-category="video">
    <div class="portfolio-carousel">
      <img src="./assets/images/video/video.png" alt="Edición de video 1">
      <button class="carousel-btn prev" type="button" aria-label="Imagen anterior">❮</button>
      <button class="carousel-btn next" type="button" aria-label="Imagen siguiente">❯</button>
      <span class="carousel-counter">1 / 2</span>
    </div>
    <div class="portfolio-caption">
      <h3>Edición de video</h3>
    </div>
    <script type="application/json" class="carousel-images">
      ["./assets/images/video/video.png","./assets/images/video/video2.png"]
    </script>
  </article>

  <!-- PROYECTOS PWA -->
  <article class="portfolio-item" data-portfolio-category="pwa">
    <div class="portfolio-carousel">
      <img src="./assets/images/pwa/pwa.png" alt="Proyecto de aplicación web progresiva">
      <button class="carousel-btn prev" type="button" aria-label="Imagen anterior">❮</button>
      <button class="carousel-btn next" type="button" aria-label="Imagen siguiente">❯</button>
      <span class="carousel-counter">1 / 1</span>
    </div>
    <div class="portfolio-caption">
      <h3>Aplicaciones web progresivas (PWA)</h3>
    </div>
    <script type="application/json" class="carousel-images">
      ["./assets/images/pwa/pwa.png"]
    </script>
  </article>

  <!-- POWER BI -->
  <article class="portfolio-item" data-portfolio-category="powerbi">
    <div class="portfolio-carousel">
      <img src="./assets/images/powerbi/powerbi.jpg" alt="Dashboard de Power BI 1">
      <button class="carousel-btn prev" type="button" aria-label="Imagen anterior">❮</button>
      <button class="carousel-btn next" type="button" aria-label="Imagen siguiente">❯</button>
      <span class="carousel-counter">1 / 3</span>
    </div>
    <div class="portfolio-caption">
      <h3>Análisis y visualización de datos</h3>
    </div>
    <script type="application/json" class="carousel-images">
      ["./assets/images/powerbi/powerbi.jpg","./assets/images/powerbi/powerbi2.jpeg","./assets/images/powerbi/powerbi3.jpeg"]
    </script>
  </article>

</div>
</div>

    </section>

    <!-- COTIZACIÓN -->
    <section class="quote-section section-wrap" id="cotizacion">
      <div class="quote-intro">
        <p class="eyebrow">EMPECEMOS A CREAR</p>
        <h2>Tu próxima gran idea <span class="neon-text">comienza aquí.</span></h2>
        <p>Cuéntanos qué tienes en mente. Puedes guardar tu solicitud como borrador en este dispositivo y continuar después, o enviarla a la agencia.</p>
        <div class="quote-perks">
          <span>✦ Atención creativa</span>
          <span>✦ Soluciones visuales</span>
          <span>✦ Ideas a tu medida</span>
        </div>
      </div>

      <div class="quote-panel">
        <form id="quote-form" class="quote-form">
          <div class="form-heading">
            <h3>Cuéntanos tu proyecto</h3>
            <span>FORMULARIO DE COTIZACIÓN</span>
          </div>

          <label for="quote-name">Nombre</label>
          <input id="quote-name" name="nombre" type="text" maxlength="120" autocomplete="name" placeholder="¿Cómo te llamas?" required>

          <div class="form-row">
            <div>
              <label for="quote-email">Correo electrónico</label>
              <input id="quote-email" name="email" type="email" maxlength="180" autocomplete="email" placeholder="correo@ejemplo.com" required>
            </div>

            <div>
              <label for="quote-service">Servicio</label>
              <select id="quote-service" name="servicio" required>
                <option value="">Selecciona uno</option>
                <option value="Edición fotográfica">Edición fotográfica</option>
                <option value="Modelado 3D">Modelado 3D</option>
                <option value="Animación 3D">Animación 3D</option>
                <option value="Contenido visual">Contenido visual</option>
                <option value="Páginas PWA">Páginas PWA</option>
                <option value="Análisis de datos en Power BI">Análisis de datos en Power BI</option>
                <option value="Otro proyecto">Otro proyecto</option>
              </select>
            </div>
          </div>

          <label for="quote-description">Describe tu idea</label>
          <textarea id="quote-description" name="descripcion" rows="4" maxlength="2000" required placeholder="Cuéntanos qué necesitas, referencias o detalles importantes..."></textarea>

          <div class="form-row">
            <div>
              <label for="quote-budget">Presupuesto aproximado</label>
              <select id="quote-budget" name="presupuesto">
                <option value="Por definir">Por definir</option>
                <option value="Menos de $1,000 MXN">Menos de $1,000 MXN</option>
                <option value="$1,000 a $3,000 MXN">$1,000 a $3,000 MXN</option>
                <option value="$3,000 a $5,000 MXN">$3,000 a $5,000 MXN</option>
                <option value="Más de $5,000 MXN">Más de $5,000 MXN</option>
              </select>
            </div>

            <div>
              <label for="quote-deadline">Fecha deseada</label>
              <input id="quote-deadline" name="fecha" type="date">
            </div>
          </div>

          
  <div class="quote-form-actions">
  <button class="button button-primary form-submit" type="submit">
    Enviar solicitud <span>↗</span>
  </button>

  <button class="button button-ghost" id="quote-save-draft" type="button">
    Guardar borrador
  </button>

  <button class="cancel-edit" id="quote-cancel-edit" type="button">
    Cancelar edición
  </button>
</div>


          <p class="form-feedback" id="quote-feedback" aria-live="polite" role="status">
            Completa tus datos y envía tu solicitud para que la agencia pueda revisarla.
          </p>

          <p class="form-feedback" id="preferences-feedback" aria-live="polite" role="status">
            Las preferencias de servicio y presupuesto se guardarán en este dispositivo.
          </p>
        </form>
      </div>

      <div class="saved-quotes">
        <div>
          <h3>Tus borradores</h3>
          <p>Solicitudes guardadas localmente en este dispositivo.</p>
        </div>
        <div id="quote-list" class="quote-list">
          <p>Cargando borradores...</p>
        </div>
      </div>
    </section>

    <!-- NOTIFICACIONES -->
    <section class="push-section section-wrap" aria-labelledby="push-title">
      <div class="push-symbol">✧</div>
      <div class="push-copy">
        <p class="eyebrow">MANTENTE AL TANTO</p>
        <h2 id="push-title">Novedades de la agencia.</h2>
        <p>Activa las notificaciones para recibir noticias, novedades y avisos sobre nuestros servicios.</p>
        <p id="status" class="push-status" aria-live="polite">Comprobando disponibilidad de notificaciones...</p>
      </div>
      <div class="push-actions">
        <button class="button button-primary" id="subscribe" type="button">Activar notificaciones</button>
        <button class="button button-ghost" id="unsubscribe" type="button">Cancelar notificaciones</button>
      </div>
    </section>

    <!-- INSTALACIÓN PWA -->
    <section class="install-strip section-wrap">
      <div>
        <p class="eyebrow">TU ESTUDIO CREATIVO, SIEMPRE A LA MANO</p>
        <h2>Instala nuestra aplicación.</h2>
        <p>Accede rápidamente desde tu pantalla de inicio.</p>
        <p id="pwa-status" class="system-status" aria-live="polite">Preparando aplicación...</p>
        <p id="connection-status" class="system-status" aria-live="polite"></p>
      </div>
      <button class="button button-primary" id="install-button" type="button" hidden>Instalar aplicación <span>↓</span></button>
    </section>
  </main>

  <!-- PIE DE PÁGINA -->
  <footer class="site-footer">
    <a class="brand" href="#inicio">
        <img class="brand-logo" src="./icons/icon-192.png" alt="LAIT STUDIOS">
        <span class="brand-name">LAIT<span>STUDIOS</span></span>
    </a>
    <p>Diseñamos imágenes. Creamos experiencias.</p>
    <span class="copyright">© <?= date('Y') ?> LAIT STUDIOS</span>
  </footer>

<script src="./assets/portfolio.js?v=20261127c" defer></script>
<script type="module" src="./assets/app.js?v=20261127b"></script>

  <script>
    (() => {
      const toggle = document.getElementById('menu-toggle');
      const nav = document.getElementById('main-nav');

      if (!toggle || !nav) return;

      toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
      });

      nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => {
          nav.classList.remove('is-open');
          toggle.setAttribute('aria-expanded', 'false');
        });
      });
    })();
  </script>

<!-- Control de Splash Screen -->
<script>
  (() => {
    const splash = document.getElementById(
      'splash-screen'
    );

    if (!splash) return;

    // Mostrar presentación durante 5 segundos.
    window.setTimeout(() => {

      // Iniciar transición de salida.
      splash.classList.add('is-hidden');

      // Eliminar elemento después de la transición.
      window.setTimeout(() => {
        splash.remove();
      }, 450);

    }, 2500);

  })();
</script>

</body>
</html>
