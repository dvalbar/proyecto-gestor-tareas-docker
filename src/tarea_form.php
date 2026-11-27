<?php
require_once __DIR__ . '/includes/auth.php';

$uid = $_SESSION['usuario_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
$error = '';

$tarea = ['titulo' => '', 'asignatura' => '', 'descripcion' => '', 'fecha_entrega' => date('Y-m-d')];

// Modo edición: cargar la tarea SOLO si pertenece al usuario
if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM tareas WHERE id = ? AND usuario_id = ?');
    $stmt->execute([$id, $uid]);
    $existente = $stmt->fetch();
    if (!$existente) {
        header('Location: dashboard.php?msg=' . urlencode('Tarea no encontrada.'));
        exit;
    }
    $tarea = $existente;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = limpiar($_POST['titulo'] ?? '');
    $asignatura = limpiar($_POST['asignatura'] ?? '');
    $descripcion = limpiar($_POST['descripcion'] ?? '');
    $fecha = $_POST['fecha_entrega'] ?? '';

    $tarea = array_merge($tarea, [
        'titulo' => $titulo,
        'asignatura' => $asignatura,
        'descripcion' => $descripcion,
        'fecha_entrega' => $fecha,
    ]);

    $fecha_valida = DateTime::createFromFormat('Y-m-d', $fecha);
    if ($titulo === '' || $asignatura === '' || $fecha === '') {
        $error = 'Título, asignatura y fecha son obligatorios.';
    } elseif (!$fecha_valida || $fecha_valida->format('Y-m-d') !== $fecha) {
        $error = 'La fecha no es válida.';
    } else {
        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE tareas SET titulo = ?, asignatura = ?, descripcion = ?, fecha_entrega = ? WHERE id = ? AND usuario_id = ?');
            $stmt->execute([$titulo, $asignatura, $descripcion, $fecha, $id, $uid]);
            $msg = 'Tarea actualizada.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO tareas (usuario_id, titulo, asignatura, descripcion, fecha_entrega) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$uid, $titulo, $asignatura, $descripcion, $fecha]);
            $msg = 'Tarea creada.';
        }
        header('Location: dashboard.php?msg=' . urlencode($msg));
        exit;
    }
}

$titulo_pagina = $id > 0 ? 'Editar tarea' : 'Nueva tarea';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3"><?= e($titulo_pagina) ?></h1>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" novalidate data-validar>
                    <input type="hidden" name="id" value="<?= (int)$id ?>">
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" maxlength="150" required value="<?= e($tarea['titulo']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="asignatura" class="form-label">Asignatura</label>
                        <input type="text" class="form-control" id="asignatura" name="asignatura" maxlength="100" required value="<?= e($tarea['asignatura']) ?>">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="4"><?= e($tarea['descripcion']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_entrega" class="form-label">Fecha de entrega</label>
                        <input type="date" class="form-control" id="fecha_entrega" name="fecha_entrega" required value="<?= e($tarea['fecha_entrega']) ?>">
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a href="dashboard.php" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
