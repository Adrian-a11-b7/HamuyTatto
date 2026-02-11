<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$storeName = 'INK REALM'; // Cambia este nombre por el de tu tienda
$isLogged = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($storeName); ?> | Tienda de Tatuajes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/site/assets/css/style.css">
    <link rel="icon" href="/site/images/HAMUYTATTO.jpeg" type="image/jpeg">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="/site/">🎨 <?php echo htmlspecialchars($storeName); ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="/site/">Inicio</a></li>
            <li class="nav-item"><a class="nav-link" href="/site/#servicios">Servicios</a></li>
            <li class="nav-item"><a class="nav-link" href="/site/#galeria">Galería</a></li>
            <li class="nav-item"><a class="nav-link" href="/site/#contacto">Contacto</a></li>
            <?php if ($isLogged): ?>
              <li class="nav-item"><a class="nav-link" href="/site/dashboard.php">Mi Panel</a></li>
              <li class="nav-item"><a class="nav-link" href="/site/auth/logout.php">Salir (<?php echo htmlspecialchars($userName); ?>)</a></li>
            <?php else: ?>
              <li class="nav-item"><a class="nav-link" href="/site/auth/login.php">Iniciar sesión</a></li>
              <li class="nav-item"><a class="nav-link" href="/site/auth/register.php"><button class="btn btn-danger btn-sm ms-2">Registrarse</button></a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </nav>
    <main class="container py-5">
