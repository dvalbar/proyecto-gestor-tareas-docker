<?php
// Formulario para crear o editar una tarea (la misma pagina sirve para las dos cosas)
require_once __DIR__ . '/includes/auth.php';

$usuario_id = $_SESSION['usuario_id'];
$error = "";

// Si viene un id estamos editando, si no es una tarea nueva
$id = 0;
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
} else if (isset($_POST['id'])) {
    $id = (int) $_POST['id'];
}

// Valores por defecto del formulario (para una tarea nueva)
$titulo = "";
$asignatura = "";
$descripcion = "";
$fecha = date("Y-m-d");

// Si estamos editando cargamos la tarea, pero solo si es del usuario
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM tareas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$id, $usuario_id]);
    $tarea = $stmt->fetch(PDO::FETCH_ASSOC);

    // Si no existe o es de otro usuario, volvemos al panel
    if (!$tarea) {
        header("Location: dashboard.php?msg=" . urlencode("Tarea no encontrada"));
        exit;
    }

    $titulo = $tarea['titulo'];
    $asignatura = $tarea['asignatura'];
    $descripcion = $tarea['descripcion'];
    $fecha = $tarea['fecha_entrega'];
}

// Al enviar el formulario
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Limpiamos los datos recibidos
    $titulo = trim(strip_tags($_POST['titulo']));
    $asignatura = trim(strip_tags($_POST['asignatura']));
    $descripcion = trim(strip_tags($_POST['descripcion']));
    $fecha = $_POST['fecha_entrega'];

    // Para comprobar que la fecha es valida
    $fecha_ok = DateTime::createFromFormat("Y-m-d", $fecha);

    if ($titulo == "" || $asignatura == "" || $fecha == "") {
        $error = "El título, la asignatura y la fecha son obligatorios";
    } else if (!$fecha_ok || $fecha_ok->format("Y-m-d") != $fecha) {
        $error = "La fecha no es válida";
    } else {
        if ($id > 0) {
            // Editar: UPDATE
            $stmt = $pdo->prepare("UPDATE tareas SET titulo = ?, asignatura = ?, descripcion = ?, fecha_entrega = ? WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$titulo, $asignatura, $descripcion, $fecha, $id, $usuario_id]);
            $msg = "Tarea actualizada";
        } else {
            // Crear: INSERT
            $stmt = $pdo->prepare("INSERT INTO tareas (usuario_id, titulo, asignatura, descripcion, fecha_entrega) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$usuario_id, $titulo, $asignatura, $descripcion, $fecha]);
            $msg = "Tarea creada";
        }
        header("Location: dashboard.php?msg=" . urlencode($msg));
        exit;
    }
}

// El titulo de la pagina cambia segun sea nueva o editar
if ($id > 0) {
    $titulo_pagina = "Editar tarea";
} else {
    $titulo_pagina = "Nueva tarea";
}
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-9 col-lg-7">
        <div class="caja-form">
            <h1 class="titulo-pagina mb-4"><?php echo $titulo_pagina; ?></h1>

            <?php if ($error != "") { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <form method="post" novalidate data-validar>
                <?php // El id va escondido para saber si es editar o crear 
                ?>
                <input type="hidden" name="id" value="<?php echo $id; ?>">

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" required
                        value="<?php echo htmlspecialchars($titulo); ?>">
                </div>
                <div class="mb-3">
                    <label for="asignatura" class="form-label">Asignatura</label>
                    <input type="text" class="form-control" id="asignatura" name="asignatura" maxlength="100" required
                        value="<?php echo htmlspecialchars($asignatura); ?>">
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <div class="mb-4">
                    <label for="fecha_entrega" class="form-label">Fecha de entrega</label>
                    <input type="date" class="form-control" id="fecha_entrega" name="fecha_entrega" required
                        value="<?php echo htmlspecialchars($fecha); ?>">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="dashboard.php" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>