<?php
// Conexión PDO. Las credenciales llegan por variables de entorno (docker-compose).
// El host es el nombre del servicio de Compose ("db"), no "localhost".
$host = getenv('DB_HOST') ?: 'db';
$name = getenv('DB_NAME') ?: 'gestor_tareas';
$user = getenv('DB_USER') ?: 'gestor_user';
$pass = getenv('DB_PASS') ?: '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$name;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Error de conexión con la base de datos.');
}
