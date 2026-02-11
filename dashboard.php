<?php
require_once __DIR__ . '/includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /site/auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];

// Obtener info del usuario
$stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<div class="row">
  <div class="col-md-6">
    <div class="card bg-dark border-danger mb-4">
      <div class="card-body">
        <h3 class="card-title text-danger">📅 Agendar Cita</h3>
        <div id="apptMessage"></div>
        <form id="appointmentForm">
          <div class="mb-3">
            <label class="form-label">Fecha deseada</label>
            <input type="date" name="date" class="form-control bg-secondary text-light border-0" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Hora</label>
            <input type="time" name="time" class="form-control bg-secondary text-light border-0" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Artista (opcional)</label>
            <select name="artist" class="form-select bg-secondary text-light border-0">
              <option value="">--- Cualquier artista ---</option>
              <option value="Juan - Tatuador Senior">Juan - Tatuador Senior</option>
              <option value="María - Especialista en Color">María - Especialista en Color</option>
              <option value="Carlos - Diseño Geométrico">Carlos - Diseño Geométrico</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Tipo de diseño</label>
            <select name="design_type" class="form-select bg-secondary text-light border-0" required>
              <option value="">--- Selecciona tipo ---</option>
              <option value="Pequeño (hasta 5cm)">Pequeño (hasta 5cm)</option>
              <option value="Mediano (5-10cm)">Mediano (5-10cm)</option>
              <option value="Grande (más de 10cm)">Grande (más de 10cm)</option>
              <option value="Coverup/Retoque">Coverup/Retoque</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Descripción/Notas</label>
            <textarea name="notes" class="form-control bg-secondary text-light border-0" rows="3" placeholder="Describe tu diseño, ideas, referencias..."></textarea>
          </div>
          <input type="hidden" name="action" value="create">
          <button type="submit" class="btn btn-danger w-100 fw-bold">Solicitar Cita</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card bg-dark border-danger mb-4">
      <div class="card-body">
        <h3 class="card-title text-danger">📋 Mis Citas</h3>
        <div class="mb-3">
          <p><strong>Perfil:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
          <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
          <?php if ($user['phone']): ?>
            <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($user['phone']); ?></p>
          <?php endif; ?>
        </div>
        <hr class="border-secondary">
        <?php
        $stmt = $pdo->prepare('SELECT * FROM appointments WHERE user_id = ? ORDER BY date DESC, time DESC');
        $stmt->execute([$userId]);
        $appts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$appts) {
            echo '<p class="text-muted">No tienes citas agendadas aún.</p>';
        } else {
            echo '<div class="list-group list-group-flush bg-dark">';
            foreach ($appts as $a) {
                $status_class = $a['status'] === 'confirmed' ? 'bg-success' : ($a['status'] === 'cancelled' ? 'bg-secondary' : 'bg-warning');
                echo '<div class="list-group-item bg-dark border-secondary">';
                echo '<div class="d-flex justify-content-between align-items-start">';
                echo '<div>';
                echo '<h6 class="mb-1 text-light">' . htmlspecialchars($a['date']) . ' a las ' . htmlspecialchars($a['time']) . '</h6>';
                echo '<p class="mb-1 text-muted small">';
                if ($a['artist']) echo '👤 ' . htmlspecialchars($a['artist']) . '<br>';
                if ($a['design_type']) echo '🎨 ' . htmlspecialchars($a['design_type']) . '<br>';
                if ($a['notes']) echo '📝 ' . htmlspecialchars(substr($a['notes'], 0, 40)) . '...<br>';
                echo '</p>';
                echo '</div>';
                echo '<span class="badge ' . $status_class . '">' . ucfirst($a['status']) . '</span>';
                echo '</div>';
                echo '</div>';
            }
            echo '</div>';
        }
        ?>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
