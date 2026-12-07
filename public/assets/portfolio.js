/**
 * Archivo OPCIONAL: mejora progresiva del portafolio público.
 * No depende de app.js ni de IndexedDB. No es necesario para la rúbrica.
 *
 * PENDIENTE DE INTEGRACIÓN: si tu compañero crea botones de filtro,
 * debe usar data-portfolio-filter="todos|fotografia|3d|pwa|powerbi".
 * Cada tarjeta del portafolio lleva data-portfolio-category="fotografia|3d|pwa|powerbi".
 * Si no hay botones ni tarjetas, el script no hace nada y no rompe la Home.
 */

(function () {
  function iniciarPortafolio() {

    // FILTROS DEL PORTAFOLIO
    const botones = [...document.querySelectorAll('[data-portfolio-filter]')];
    const tarjetas = [...document.querySelectorAll('[data-portfolio-category]')];

    botones.forEach(boton => {
      boton.addEventListener('click', () => {
        const filtro = boton.dataset.portfolioFilter;

        tarjetas.forEach(tarjeta => {
          tarjeta.hidden = filtro !== 'todos' &&
            tarjeta.dataset.portfolioCategory !== filtro;
        });

        botones.forEach(otro => {
          otro.setAttribute('aria-pressed', String(otro === boton));
        });
      });
    });

    // CARRUSELES INDEPENDIENTES
    document.querySelectorAll('.portfolio-item').forEach(tarjeta => {
      const imagen = tarjeta.querySelector('.portfolio-carousel img');
      const anterior = tarjeta.querySelector('.carousel-btn.prev');
      const siguiente = tarjeta.querySelector('.carousel-btn.next');
      const contador = tarjeta.querySelector('.carousel-counter');
      const datos = tarjeta.querySelector('.carousel-images');

      if (!imagen || !anterior || !siguiente || !contador || !datos) return;

      let imagenes;

      try {
        imagenes = JSON.parse(datos.textContent);
      } catch (error) {
        console.error('Error leyendo imágenes del carrusel:', error);
        return;
      }

      if (!Array.isArray(imagenes) || imagenes.length === 0) return;

      let indice = 0;

      function mostrarImagen() {
        imagen.src = imagenes[indice];
        contador.textContent = `${indice + 1} / ${imagenes.length}`;

        const unico = imagenes.length === 1;
        anterior.disabled = unico;
        siguiente.disabled = unico;
      }

      anterior.addEventListener('click', () => {
        indice = (indice - 1 + imagenes.length) % imagenes.length;
        mostrarImagen();
      });

      siguiente.addEventListener('click', () => {
        indice = (indice + 1) % imagenes.length;
        mostrarImagen();
      });

      mostrarImagen();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', iniciarPortafolio, { once: true });
  } else {
    iniciarPortafolio();
  }
})();
