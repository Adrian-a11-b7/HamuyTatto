<?php include __DIR__ . '/includes/header.php'; ?>

<!-- Carousel Principal -->
<div id="mainCarousel" class="carousel slide shadow-lg rounded-lg mb-5" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner rounded-lg overflow-hidden">
    <div class="carousel-item active">
      <img src="/site/images/carousel1.jpg" class="d-block w-100" alt="Tatuajes" style="height: 450px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded">
        <h5 class="text-danger fw-bold">Diseños Únicos y Personalizados</h5>
        <p>Tus ideas, nuestro arte.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="/site/images/carousel2.jpg" class="d-block w-100" alt="Estudio" style="height: 450px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded">
        <h5 class="text-danger fw-bold">Ambiente Profesional e Higiénico</h5>
        <p>Tu seguridad es nuestra prioridad.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="/site/images/carousel3.jpg" class="d-block w-100" alt="Artistas" style="height: 450px; object-fit: cover;">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-75 rounded">
        <h5 class="text-danger fw-bold">Artistas Profesionales Certificados</h5>
        <p>Años de experiencia y dedicación.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
  </button>
</div>

<!-- Jumbotron -->
<div class="jumbotron bg-danger bg-opacity-10 border border-danger rounded-lg p-5 mb-5">
  <h1 class="display-4 fw-bold text-danger">🎨 Bienvenido a <?php echo htmlspecialchars($storeName); ?></h1>
  <p class="lead">Somos el mejor estudio de tatuajes con artistas profesionales certificados.</p>
  <hr class="my-4">
  <?php if (!$isLogged): ?>
    <p>¿Listo para tu próximo tatuaje? Regístrate o inicia sesión para agendar tu cita.</p>
    <a class="btn btn-danger btn-lg fw-bold" href="/site/auth/register.php" role="button">Registrarse Ahora</a>
    <a class="btn btn-outline-danger btn-lg fw-bold ms-2" href="/site/auth/login.php" role="button">Iniciar Sesión</a>
  <?php else: ?>
    <p>¿Quieres agendar una cita? Accede a tu panel personal.</p>
    <a class="btn btn-danger btn-lg fw-bold" href="/site/dashboard.php" role="button">Ir a Mi Panel</a>
  <?php endif; ?>
</div>

<!-- Servicios -->
<section id="servicios" class="mb-5">
  <h2 class="mb-4 fw-bold text-danger">💪 Nuestros Servicios</h2>
  <div class="row">
    <div class="col-md-6 col-lg-3 mb-4">
      <div class="card h-100 bg-dark border-danger hover-lift">
        <div class="card-body text-center">
          <h5 class="card-title text-danger">🎨 Tatuaje Personalizado</h5>
          <p class="card-text text-muted">Diseños únicos adaptados a tu personalidad y estilo.</p>
          <p class="text-danger fw-bold">$150 - $500</p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
      <div class="card h-100 bg-dark border-danger hover-lift">
        <div class="card-body text-center">
          <h5 class="card-title text-danger">🔄 Coverup/Retoque</h5>
          <p class="card-text text-muted">Cubrimos tatuajes antiguos o realizamos retoques profesionales.</p>
          <p class="text-danger fw-bold">$200 - $600</p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
      <div class="card h-100 bg-dark border-danger hover-lift">
        <div class="card-body text-center">
          <h5 class="card-title text-danger">🌈 Color Realista</h5>
          <p class="card-text text-muted">Tatuajes a todo color con una vibra realista increíble.</p>
          <p class="text-danger fw-bold">$300 - $800</p>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3 mb-4">
      <div class="card h-100 bg-dark border-danger hover-lift">
        <div class="card-body text-center">
          <h5 class="card-title text-danger">⚫ Trabajo en Negro</h5>
          <p class="card-text text-muted">Líneas limpias, minimalismo y diseños clásicos.</p>
          <p class="text-danger fw-bold">$120 - $400</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Galería -->
<section id="galeria" class="mb-5">
  <h2 class="mb-4 fw-bold text-danger">🖼️ Galería de Trabajos</h2>
  <div class="row">
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="position-relative overflow-hidden rounded-lg hover-zoom">
        <img src="/site/images/placeholder1.jpg" class="img-fluid w-100" alt="Tatuaje 1" style="height: 250px; object-fit: cover;">
        <div class="overlay-text">Phoenix</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="position-relative overflow-hidden rounded-lg hover-zoom">
        <img src="/site/images/placeholder2.jpg" class="img-fluid w-100" alt="Tatuaje 2" style="height: 250px; object-fit: cover;">
        <div class="overlay-text">Dragón Oriental</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="position-relative overflow-hidden rounded-lg hover-zoom">
        <img src="/site/images/placeholder3.jpg" class="img-fluid w-100" alt="Tatuaje 3" style="height: 250px; object-fit: cover;">
        <div class="overlay-text">Geometría Sagrada</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="position-relative overflow-hidden rounded-lg hover-zoom">
        <img src="/site/images/placeholder1.jpg" class="img-fluid w-100" alt="Tatuaje 4" style="height: 250px; object-fit: cover;">
        <div class="overlay-text">Calavera Mexicana</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="position-relative overflow-hidden rounded-lg hover-zoom">
        <img src="/site/images/placeholder2.jpg" class="img-fluid w-100" alt="Tatuaje 5" style="height: 250px; object-fit: cover;">
        <div class="overlay-text">Lobo Minimalista</div>
      </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="position-relative overflow-hidden rounded-lg hover-zoom">
        <img src="/site/images/placeholder3.jpg" class="img-fluid w-100" alt="Tatuaje 6" style="height: 250px; object-fit: cover;">
        <div class="overlay-text">Mandala Colorido</div>
      </div>
    </div>
  </div>
</section>

<!-- Equipo -->
<section class="mb-5">
  <h2 class="mb-4 fw-bold text-danger">👥 Nuestro Equipo de Artistas</h2>
  <div class="row">
    <div class="col-md-4 mb-4">
      <div class="card bg-dark border-danger text-center">
        <img src="/site/images/placeholder1.jpg" class="card-img-top" alt="Juan" style="height: 200px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-danger">Juan - Senior</h5>
          <p class="card-text text-muted">15+ años de experiencia. Especialista en tatuajes geométricos y trabajo negro.</p>
          <p class="small">📍 Lunes a Viernes</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card bg-dark border-danger text-center">
        <img src="/site/images/placeholder2.jpg" class="card-img-top" alt="María" style="height: 200px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-danger">María - Color</h5>
          <p class="card-text text-muted">10+ años en color realista y mandalas. Trato experto con pieles sensibles.</p>
          <p class="small">📍 Martes a Sábado</p>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card bg-dark border-danger text-center">
        <img src="/site/images/placeholder3.jpg" class="card-img-top" alt="Carlos" style="height: 200px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title text-danger">Carlos - Diseño</h5>
          <p class="card-text text-muted">12+ años. Experto en coverup, retoque y diseño personalizado.</p>
          <p class="small">📍 Jueves a Domingo</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contacto -->
<section id="contacto" class="mb-5 p-4 bg-dark border border-danger rounded-lg">
  <h2 class="mb-4 fw-bold text-danger">📞 ¿Preguntas? Contáctanos</h2>
  <div class="row">
    <div class="col-md-6 mb-3">
      <h5 class="text-danger">Información de Contacto</h5>
      <p>📞 <strong>+54 9 11 1234-5678</strong></p>
      <p>✉️ <strong>info@inkrealm.com</strong></p>
      <p>📍 <strong>Calle Falsa 123, CABA, Argentina</strong></p>
      <p class="text-muted mt-3">Estamos en las principales redes sociales. ¡Síguenos!</p>
    </div>
    <div class="col-md-6 mb-3">
      <h5 class="text-danger">Horarios de Atención</h5>
      <p>🕐 <strong>Lunes a Viernes:</strong> 12:00 - 20:00 hs</p>
      <p>🕐 <strong>Sábados:</strong> 10:00 - 18:00 hs</p>
      <p>🕐 <strong>Domingos:</strong> CERRADO</p>
      <p class="text-danger fw-bold mt-3">🔔 Agrega tu cita desde aquí mismo</p>
    </div>
  </div>
  <hr class="border-secondary">
  <div class="text-center">
    <?php if (!$isLogged): ?>
      <a href="/site/auth/register.php" class="btn btn-danger me-2">Crear Cuenta</a>
      <a href="/site/auth/login.php" class="btn btn-outline-danger">Iniciar Sesión</a>
    <?php else: ?>
      <a href="https://wa.me/5491112345678?text=Hola%2C+quiero+agendar+una+cita" class="btn btn-danger" target="_blank" rel="noopener noreferrer">Agendar Cita</a>
    <?php endif; ?>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
