<?php
// Este fichero se incluye al principio de las paginas privadas
// Sirve para que nadie entre sin haber iniciado sesion
session_start();

// Si no existe la variable de sesion, lo mandamos al login
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

// Si esta logueado cargamos la conexion a la base de datos
require_once __DIR__ . '/db.php';
