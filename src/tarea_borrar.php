<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    // Filtrado por usuario_id: nadie puede borrar tareas ajenas
    $stmt = $pdo->prepare('DELETE FROM tareas WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $_SESSION['usuario_id']]);
    $msg = $stmt->rowCount() ? 'Tarea eliminada.' : 'No se pudo eliminar la tarea.';
    header('Location: dashboard.php?msg=' . urlencode($msg));
    exit;
}
header('Location: dashboard.php');
exit;
