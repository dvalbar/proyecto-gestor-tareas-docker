<?php
// Se incluye al principio de toda página privada.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/db.php';

// Función auxiliar para limpiar texto antes de guardarlo
function limpiar(string $texto): string {
    return trim(strip_tags($texto));
}

// Función auxiliar para escapar al mostrar (evita XSS)
function e(?string $texto): string {
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}
