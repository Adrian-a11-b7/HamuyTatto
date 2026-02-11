    </main>
    <footer class="bg-dark text-light py-4 mt-5 border-top border-secondary">
      <div class="container">
        <div class="row">
          <div class="col-md-4 mb-3">
            <h6>Contacto</h6>
            <p>📞 +54 9 11 1234-5678<br>📍 Calle Falsa 123, CABA<br>✉️ info@<?php echo strtolower(str_replace(' ', '', $storeName)); ?>.com</p>
          </div>
          <div class="col-md-4 mb-3">
            <h6>Horario</h6>
            <p>Lunes a Viernes: 12 a 20 hs<br>Sábados: 10 a 18 hs<br>Domingos: CERRADO</p>
          </div>
          <div class="col-md-4 mb-3">
            <h6>Redes</h6>
            <p><a href="#" class="text-danger">Instagram</a> | <a href="#" class="text-danger">Facebook</a> | <a href="#" class="text-danger">TikTok</a></p>
          </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center small">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($storeName); ?>. Todos los derechos reservados.</div>
      </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/site/assets/js/app.js"></script>
  </body>
</html>
