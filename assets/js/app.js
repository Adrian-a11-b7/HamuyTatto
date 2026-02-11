document.addEventListener('DOMContentLoaded', function() {
  const apptForm = document.getElementById('appointmentForm');
  
  if (apptForm) {
    apptForm.addEventListener('submit', function(e) {
      e.preventDefault();

      // Construir mensaje para WhatsApp con datos del formulario
      const formData = new FormData(apptForm);
      const date = formData.get('date') || '';
      const time = formData.get('time') || '';
      const artist = formData.get('artist') || '';
      const design = formData.get('design_type') || '';
      const notes = formData.get('notes') || '';

      let message = `Hola, quiero agendar una cita para un tatuaje.%0A`;
      if (date) message += `Fecha: ${date}%0A`;
      if (time) message += `Hora: ${time}%0A`;
      if (artist) message += `Artista: ${artist}%0A`;
      if (design) message += `Tipo: ${design}%0A`;
      if (notes) message += `Notas: ${notes}%0A`;
      message += `%0APor favor confirmen disponibilidad.`;

      // Número de la tienda (usar el que aparece en el sitio)
      const phone = '5491112345678';
      const waUrl = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;

      // Abrir WhatsApp en nueva pestaña
      window.open(waUrl, '_blank');
    });
  }

  // Efecto fade-in en elementos
  const elements = document.querySelectorAll('[data-animate]');
  elements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = 'all 0.5s ease';
    
    setTimeout(() => {
      el.style.opacity = '1';
      el.style.transform = 'translateY(0)';
    }, 100);
  });

  // Validación de formularios en tiempo real
  const inputs = document.querySelectorAll('input[required], textarea[required], select[required]');
  inputs.forEach(input => {
    input.addEventListener('blur', function() {
      if (this.value.trim() === '') {
        this.classList.add('is-invalid');
      } else {
        this.classList.remove('is-invalid');
      }
    });
  });

  console.log('✓ Sitio web de tatuajes cargado correctamente');
});

// Smooth scroll en enlaces internos
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
  });
});

// TikTok embed on-click: reemplaza placeholder por iframe embebido
document.addEventListener('DOMContentLoaded', function() {
  const placeholders = document.querySelectorAll('.tiktok-placeholder');
  placeholders.forEach(ph => {
    // estilo mínimo para indicar play
    ph.innerHTML = `
      <div style="position:relative;padding-top:56.25%;background:linear-gradient(135deg,#000,#00202a);border-radius:12px;overflow:hidden;">
        <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;">
          <div style="text-align:center;color:#fff;">
            <div style="font-size:48px;opacity:0.95">▶</div>
            <div style="margin-top:8px;color:#dff9ff;">Ver proceso</div>
          </div>
        </div>
      </div>`;

    ph.style.cursor = 'pointer';
    ph.addEventListener('click', function() {
      const url = ph.dataset.tiktokUrl;
      if (!url) return;

      // extraer ID de video (número largo) o usar la URL directamente
      const m = url.match(/video\/(\d+)/);
      let videoId = '';
      if (m && m[1]) {
        videoId = m[1];
      }

      // Construir src para intentar usar embed; añadimos params para autoplay/playsinline
      let embedSrc = videoId ? `https://www.tiktok.com/embed/${videoId}?autoplay=1&playsinline=1` : url;

      // Crear modal overlay para mostrar iframe grande, sin bordes
      const overlay = document.createElement('div');
      overlay.setAttribute('id', 'videoModal');
      overlay.style.position = 'fixed';
      overlay.style.inset = '0';
      overlay.style.background = 'rgba(0,0,0,0.92)';
      overlay.style.display = 'flex';
      overlay.style.alignItems = 'center';
      overlay.style.justifyContent = 'center';
      overlay.style.zIndex = '2147483647';

      const container = document.createElement('div');
      container.style.width = 'min(1100px, 98%)';
      container.style.height = '80vh';
      container.style.background = '#000';
      container.style.borderRadius = '8px';
      container.style.overflow = 'hidden';
      container.style.position = 'relative';

      const iframe = document.createElement('iframe');
      iframe.setAttribute('src', embedSrc);
      iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen');
      iframe.setAttribute('allowfullscreen', '');
      iframe.style.width = '100%';
      iframe.style.height = '100%';
      iframe.style.border = '0';
      iframe.style.display = 'block';

      // Botón cerrar
      const closeBtn = document.createElement('button');
      closeBtn.innerHTML = '✕';
      closeBtn.style.position = 'absolute';
      closeBtn.style.right = '10px';
      closeBtn.style.top = '10px';
      closeBtn.style.zIndex = '3';
      closeBtn.style.background = 'rgba(0,0,0,0.5)';
      closeBtn.style.color = '#fff';
      closeBtn.style.border = 'none';
      closeBtn.style.fontSize = '20px';
      closeBtn.style.width = '40px';
      closeBtn.style.height = '40px';
      closeBtn.style.borderRadius = '6px';
      closeBtn.style.cursor = 'pointer';

      // Botón abrir en nueva pestaña (fallback si quieren ver sin interfaz)
      const openBtn = document.createElement('a');
      openBtn.innerHTML = 'Abrir en nueva pestaña';
      openBtn.setAttribute('href', videoId ? `https://www.tiktok.com/@/video/${videoId}` : url);
      openBtn.setAttribute('target', '_blank');
      openBtn.setAttribute('rel', 'noopener noreferrer');
      openBtn.style.position = 'absolute';
      openBtn.style.left = '10px';
      openBtn.style.top = '12px';
      openBtn.style.zIndex = '3';
      openBtn.style.background = 'rgba(0,207,232,0.08)';
      openBtn.style.color = '#dff9ff';
      openBtn.style.padding = '6px 10px';
      openBtn.style.borderRadius = '6px';
      openBtn.style.fontSize = '13px';
      openBtn.style.textDecoration = 'none';

      container.appendChild(iframe);
      container.appendChild(closeBtn);
      container.appendChild(openBtn);
      overlay.appendChild(container);
      document.body.appendChild(overlay);

      // Evitar clics que cierren cuando se hace click en el contenedor
      container.addEventListener('click', function(e) { e.stopPropagation(); });

      function closeModal() {
        try { document.body.removeChild(overlay); } catch (err) { /* ignore */ }
        document.removeEventListener('keydown', onKey);
      }

      function onKey(e) { if (e.key === 'Escape') closeModal(); }

      // Cerrar al clicar fuera o en el botón
      overlay.addEventListener('click', closeModal);
      closeBtn.addEventListener('click', closeModal);
      document.addEventListener('keydown', onKey);
    });
    ph.addEventListener('keypress', function(e) { if (e.key === 'Enter' || e.key === ' ') ph.click(); });
  });
});
