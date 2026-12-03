<?php
// Panel principal: lista de tareas del usuario
require_once __DIR__ . '/includes/auth.php';

$usuario_id = $_SESSION['usuario_id'];

// Orden de las tareas: por fecha (por defecto) o por asignatura
$orden = "fecha_entrega ASC";
$orden_elegido = "fecha";
if (isset($_GET['orden']) && $_GET['orden'] == "asignatura") {
    $orden = "asignatura ASC, fecha_entrega ASC";
    $orden_elegido = "asignatura";
}

// Filtro por asignatura
$filtro = "";
if (isset($_GET['asignatura'])) {
    $filtro = trim($_GET['asignatura']);
}

// Sacamos las asignaturas del usuario para rellenar el desplegable
$stmt = $pdo->prepare("SELECT DISTINCT asignatura FROM tareas WHERE usuario_id = ? ORDER BY asignatura");
$stmt->execute([$usuario_id]);
$asignaturas = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Consulta de las tareas, siempre solo las del usuario que ha iniciado sesion
$sql = "SELECT * FROM tareas WHERE usuario_id = ?";
$datos = [$usuario_id];

// Si ha elegido una asignatura la añadimos a la consulta
if ($filtro != "") {
    $sql = $sql . " AND asignatura = ?";
    $datos[] = $filtro;
}

// Las pendientes primero y luego el orden que haya elegido
$sql = $sql . " ORDER BY estado ASC, " . $orden;

$stmt = $pdo->prepare($sql);
$stmt->execute($datos);
$tareas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fecha de hoy para saber si una tarea esta vencida
$hoy = date("Y-m-d");
$titulo_pagina = "Mis tareas";
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h1 class="titulo-pagina">Mis tareas</h1>
        <p class="texto-gris mb-0">Tienes <?php echo count($tareas); ?> tareas en la lista</p>
    </div>
    <a href="tarea_form.php" class="btn btn-primary">+ Nueva tarea</a>
</div>

<?php // Mensaje que llega al crear, editar o borrar una tarea 
?>
<?php if (isset($_GET['msg'])) { ?>
    <div class="alert alert-info alert-dismissible fade show">
        <?php echo htmlspecialchars($_GET['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php } ?>

<!-- Filtros: asignatura y orden -->
<form method="get" class="filtros row g-2 mb-4">
    <div class="col-12 col-sm-5">
        <select name="asignatura" class="form-select">
            <option value="">Todas las asignaturas</option>
            <?php foreach ($asignaturas as $a) { ?>
                <option value="<?php echo htmlspecialchars($a); ?>" <?php if ($a == $filtro) echo "selected"; ?>>
                    <?php echo htmlspecialchars($a); ?>
                </option>
            <?php } ?>
        </select>
    </div>
    <div class="col-12 col-sm-4">
        <select name="orden" class="form-select">
            <option value="fecha" <?php if ($orden_elegido == "fecha") echo "selected"; ?>>Ordenar por fecha límite</option>
            <option value="asignatura" <?php if ($orden_elegido == "asignatura") echo "selected"; ?>>Ordenar por asignatura</option>
        </select>
    </div>
    <div class="col-12 col-sm-3">
        <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
    </div>
</form>

<?php // Si no hay tareas sale este aviso 
?>
<?php if (count($tareas) == 0) { ?>
    <div class="vacio">
        <p class="mb-1 fw-semibold">No hay tareas todavía</p>
        <p class="texto-gris mb-0">Crea la primera con el botón "Nueva tarea".</p>
    </div>
<?php } ?>

<!-- Tarjetas de las tareas -->
<div class="row g-4">
    <?php foreach ($tareas as $t) {
        // Vemos en que estado esta la tarea para darle su clase de color
        $clase = "tarea-pendiente";
        $vencida = false;

        if ($t['estado'] == "completada") {
            $clase = "tarea-completada";
        } else if ($t['fecha_entrega'] < $hoy) {
            $clase = "tarea-vencida";
            $vencida = true;
        }
    ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="tarea <?php echo $clase; ?>">
                <div class="tarea-cuerpo">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <span class="etiqueta etiqueta-asignatura"><?php echo htmlspecialchars($t['asignatura']); ?></span>
                        <?php // La etiqueta cambia de color segun el estado 
                        ?>
                        <?php if ($t['estado'] == "completada") { ?>
                            <span class="etiqueta etiqueta-completada">Completada</span>
                        <?php } else { ?>
                            <span class="etiqueta etiqueta-pendiente">Pendiente</span>
                        <?php } ?>
                    </div>

                    <h2 class="tarea-titulo"><?php echo htmlspecialchars($t['titulo']); ?></h2>
                    <p class="tarea-descripcion"><?php echo nl2br(htmlspecialchars($t['descripcion'])); ?></p>

                    <p class="tarea-fecha <?php if ($vencida) echo "fecha-vencida"; ?>">
                        Entrega: <?php echo date("d/m/Y", strtotime($t['fecha_entrega'])); ?>
                        <?php if ($vencida) echo "(vencida)"; ?>
                    </p>
                </div>

                <div class="tarea-botones">
                    <?php // Boton para completar o volver a pendiente 
                    ?>
                    <form method="post" action="tarea_estado.php">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <?php if ($t['estado'] == "completada") { ?>
                            <button class="btn btn-sm btn-outline-secondary" type="submit">Marcar pendiente</button>
                        <?php } else { ?>
                            <button class="btn btn-sm btn-outline-success" type="submit">Completar</button>
                        <?php } ?>
                    </form>
                    <a href="tarea_form.php?id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                    <?php // data-confirmar lo usa el JS para preguntar antes de borrar 
                    ?>
                    <form method="post" action="tarea_borrar.php" data-confirmar="¿Seguro que quieres borrar esta tarea?">
                        <input type="hidden" name="id" value="<?php echo $t['id']; ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Borrar</button>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>