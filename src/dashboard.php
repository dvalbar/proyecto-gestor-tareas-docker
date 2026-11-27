<?php
require_once __DIR__ . '/includes/auth.php';

$uid = $_SESSION['usuario_id'];

// Filtros: orden (fecha | asignatura) y asignatura concreta
$orden = ($_GET['orden'] ?? 'fecha') === 'asignatura' ? 'asignatura ASC, fecha_entrega ASC' : 'fecha_entrega ASC';
$filtro = trim($_GET['asignatura'] ?? '');

$stmt = $pdo->prepare('SELECT DISTINCT asignatura FROM tareas WHERE usuario_id = ? ORDER BY asignatura');
$stmt->execute([$uid]);
$asignaturas = $stmt->fetchAll(PDO::FETCH_COLUMN);

$sql = 'SELECT * FROM tareas WHERE usuario_id = ?';
$params = [$uid];
if ($filtro !== '') {
    $sql .= ' AND asignatura = ?';
    $params[] = $filtro;
}
$sql .= " ORDER BY estado ASC, $orden"; // $orden sale de una lista cerrada, no del usuario
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tareas = $stmt->fetchAll();

$hoy = date('Y-m-d');
$titulo_pagina = 'Mis tareas';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Mis tareas</h1>
    <a href="tarea_form.php" class="btn btn-success">+ Nueva tarea</a>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-info alert-dismissible fade show">
        <?= htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<form method="get" class="row g-2 mb-4">
    <div class="col-12 col-sm-5">
        <select name="asignatura" class="form-select">
            <option value="">Todas las asignaturas</option>
            <?php foreach ($asignaturas as $a): ?>
                <option value="<?= e($a) ?>" <?= $a === $filtro ? 'selected' : '' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12 col-sm-4">
        <select name="orden" class="form-select">
            <option value="fecha" <?= ($_GET['orden'] ?? 'fecha') === 'fecha' ? 'selected' : '' ?>>Ordenar por fecha límite</option>
            <option value="asignatura" <?= ($_GET['orden'] ?? '') === 'asignatura' ? 'selected' : '' ?>>Ordenar por asignatura</option>
        </select>
    </div>
    <div class="col-12 col-sm-3">
        <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
    </div>
</form>

<?php if (!$tareas): ?>
    <div class="alert alert-secondary">No tienes tareas todavía. ¡Crea la primera!</div>
<?php endif; ?>

<div class="row g-3">
    <?php foreach ($tareas as $t):
        $completada = $t['estado'] === 'completada';
        $vencida = !$completada && $t['fecha_entrega'] < $hoy;
    ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm <?= $completada ? 'border-success' : ($vencida ? 'border-danger' : 'border-warning') ?>">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge text-bg-secondary"><?= e($t['asignatura']) ?></span>
                        <span class="badge <?= $completada ? 'text-bg-success' : 'text-bg-warning' ?>">
                            <?= $completada ? 'Completada' : 'Pendiente' ?>
                        </span>
                    </div>
                    <h2 class="h5 card-title <?= $completada ? 'text-decoration-line-through text-muted' : '' ?>"><?= e($t['titulo']) ?></h2>
                    <p class="card-text small text-muted"><?= nl2br(e($t['descripcion'])) ?></p>
                    <p class="mb-0 small <?= $vencida ? 'text-danger fw-bold' : '' ?>">
                        📅 <?= e(date('d/m/Y', strtotime($t['fecha_entrega']))) ?>
                        <?= $vencida ? '(vencida)' : '' ?>
                    </p>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <form method="post" action="tarea_estado.php">
                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                        <button class="btn btn-sm <?= $completada ? 'btn-outline-warning' : 'btn-outline-success' ?>" type="submit">
                            <?= $completada ? 'Marcar pendiente' : 'Completar' ?>
                        </button>
                    </form>
                    <a href="tarea_form.php?id=<?= (int)$t['id'] ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                    <form method="post" action="tarea_borrar.php" data-confirmar="¿Seguro que quieres borrar esta tarea?">
                        <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Borrar</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
