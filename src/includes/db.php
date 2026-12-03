<?php
// Conexion con la base de datos
// Los datos los cogemos de las variables de entorno del docker-compose
$host = getenv('DB_HOST');
$nombre_bd = getenv('DB_NAME');
$usuario_bd = getenv('DB_USER');
$clave_bd = getenv('DB_PASS');

try {
    // PDO es la forma de conectar PHP con MariaDB
    $pdo = new PDO("mysql:host=$host;dbname=$nombre_bd;charset=utf8mb4", $usuario_bd, $clave_bd);

    // Asi si falla una consulta nos salta un error y no se queda callado
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {

    // Si no conecta mostramos un mensaje sencillo
    die("No se ha podido conectar con la base de datos");
}
