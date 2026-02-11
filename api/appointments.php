<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autenticado']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

if ($action === 'create') {
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';
    $artist = trim($_POST['artist'] ?? '');
    $design_type = trim($_POST['design_type'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (!$date || !$time) {
        echo json_encode(['success' => false, 'message' => 'Fecha y hora son requeridas']);
        exit;
    }

    // Validar que la fecha sea futura
    $now = new DateTime();
    $appointment_date = DateTime::createFromFormat('Y-m-d H:i', $date . ' ' . $time);
    if ($appointment_date && $appointment_date < $now) {
        echo json_encode(['success' => false, 'message' => 'La fecha debe ser en el futuro']);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO appointments (user_id, date, time, artist, design_type, notes) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$userId, $date, $time, $artist, $design_type, $notes]);

    echo json_encode(['success' => true, 'message' => '✓ Cita solicitada correctamente. Te contactaremos pronto.']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Acción no válida']);
?>
