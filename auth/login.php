<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = '❌ Por favor completa todos los campos.';
    } else {
        $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            header('Location: /site/dashboard.php');
            exit;
        } else {
            $error = '❌ Correo o contraseña incorrectos.';
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="row justify-content-center mt-5">
  <div class="col-md-5">
    <div class="card bg-dark border-danger">
      <div class="card-body">
        <h2 class="card-title text-danger mb-4">Iniciar Sesión</h2>
        <?php if (isset($_GET['registered'])): ?>
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            ✓ Cuenta creada. Inicia sesión para continuar.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
        <?php endif; ?>
        <form method="post">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control bg-secondary text-light border-0" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control bg-secondary text-light border-0" required>
          </div>
          <button type="submit" class="btn btn-danger w-100 fw-bold">Ingresar</button>
        </form>
        <p class="text-center mt-3">¿No tienes cuenta? <a href="/site/auth/register.php" class="text-danger">Regístrate aquí</a></p>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
