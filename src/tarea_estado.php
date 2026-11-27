<?php
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare(
        "UPDATE tareas
         SET estado = IF(estado = 'pendiente', 'completada', 'pendiente')
         WHERE id = ? AND usuario_id = ?"
    );
    $stmt->execute([$id, $_SESSION['usuario_id']]);
}
header('Location: dashboard.php');
exit;
