<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$titulo_pagina = $titulo_pagina ?? 'Gestor de Tareas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo_pagina, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">📚 Gestor de Tareas</a>
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <div class="d-flex align-items-center gap-3">
                <span class="text-white d-none d-sm-inline">Hola, <?= htmlspecialchars($_SESSION['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Cerrar sesión</a>
            </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
