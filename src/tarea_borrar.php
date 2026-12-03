<?php
// Borrar una tarea
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = (int) $_POST['id'];

    // Ademas del id se comprueba el usuario, para que nadie borre tareas de otros
    $stmt = $pdo->prepare("DELETE FROM tareas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $_SESSION['usuario_id']]);

    // rowCount dice cuantas filas se han borrado
    if ($stmt->rowCount() > 0) {
        $msg = "Tarea eliminada";
    } else {
        $msg = "No se ha podido eliminar la tarea";
    }
    header("Location: dashboard.php?msg=" . urlencode($msg));
    exit;
}

// Si entran sin enviar el formulario, de vuelta al panel
header("Location: dashboard.php");
exit;
