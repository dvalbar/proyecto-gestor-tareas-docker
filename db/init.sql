SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    asignatura VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_entrega DATE NOT NULL,
    estado ENUM('pendiente','completada') NOT NULL DEFAULT 'pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Usuario de prueba: demo@demo.com / test1234 (contraseña cifrada con bcrypt)
INSERT INTO usuarios (nombre, email, password) VALUES
('Usuario Demo', 'demo@demo.com', '$2y$10$/Vpf/hnubJFZKFt6b6BtauvuAWHYaKPSwyFTiETTyuPQeqLHp6cS.');

INSERT INTO tareas (usuario_id, titulo, asignatura, descripcion, fecha_entrega, estado) VALUES
(1, 'Práctica Docker', 'Despliegue de Aplicaciones Web', 'Contenedorizar la aplicación con Docker Compose.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'pendiente'),
(1, 'Ejercicios de PHP', 'Desarrollo Web en Entorno Servidor', 'Hacer los ejercicios de sesiones y PDO.', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'pendiente'),
(1, 'Maquetar landing con Bootstrap', 'Diseño de Interfaces Web', 'Usar grid y componentes de Bootstrap 5.', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'completada');
