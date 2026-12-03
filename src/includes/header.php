<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($titulo_pagina); ?> - Gestor de Tareas</title>
    <!-- bootstrap desde cdn -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- mis estilos (el ?v= es para que el navegador no use una version vieja) -->
    <link href="css/style.css?v=<?php echo filemtime(__DIR__ . '/../css/style.css'); ?>" rel="stylesheet">
</head>
<body>

<!-- barra de arriba -->
<nav class="barra">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="marca" href="dashboard.php">Gestor de Tareas</a>
        <?php // el saludo y el boton de salir solo salen si hay sesion ?>
        <?php if (isset($_SESSION['usuario_id'])) { ?>
            <div class="d-flex align-items-center gap-3">
                <span class="saludo d-none d-sm-inline">Hola, <?php echo htmlspecialchars($_SESSION['nombre']); ?></span>
                <a href="logout.php" class="btn btn-sm btn-salir">Cerrar sesión</a>
            </div>
        <?php } ?>
    </div>
</nav>

<!-- aqui empieza el contenido de cada pagina -->
<div class="container pb-5">
