SET NAMES utf8mb4;

-- Crear tabla de los usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Crear tabla de las tareas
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

-- Usuario de prueba: usuario@prueba.com / usuario (contraseña cifrada con bcrypt)
INSERT INTO usuarios (nombre, email, password) VALUES
('Usuario', 'usuario@prueba.com', '$2y$10$2k0CPWno3sWC1FkjNzcSSen5nloji5WkkNH1a0HRyL9YoGM/nbmZC');

-- Insertar tareas para el usuario de prueba:
INSERT INTO tareas (usuario_id, titulo, asignatura, descripcion, fecha_entrega, estado) VALUES
(1, 'Práctica Docker', 'Despliegue de Aplicaciones Web', 'Contenedorizar la aplicación con Docker Compose.', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'pendiente'),
(1, 'Ejercicios de PHP', 'Desarrollo Web en Entorno Servidor', 'Hacer los ejercicios de sesiones y PDO.', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'pendiente'),
(1, 'Maquetar landing con Bootstrap', 'Diseño de Interfaces Web', 'Usar grid y componentes de Bootstrap 5.', DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'completada'),
(1, 'Prototipo responsive en Figma', 'Diseño de Interfaces Web', 'Diseñar las pantallas de móvil, tablet y escritorio.', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 'pendiente'),
(1, 'Pasar el diseño a HTML y CSS', 'Diseño de Interfaces Web', 'Maquetar el prototipo con media queries y Flexbox.', DATE_ADD(CURDATE(), INTERVAL 14 DAY), 'pendiente'),
(1, 'Formulario de login con validación', 'Diseño de Interfaces Web', 'Mensajes de error accesibles y estilos de Bootstrap.', DATE_SUB(CURDATE(), INTERVAL 5 DAY), 'completada'),
(1, 'CRUD de productos en PHP', 'Desarrollo Web en Entorno Servidor', 'Crear, listar, editar y borrar con PDO y sentencias preparadas.', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 'pendiente'),
(1, 'Sistema de sesiones', 'Desarrollo Web en Entorno Servidor', 'Login, logout y protección de páginas con $_SESSION.', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'pendiente'),
(1, 'Subida de ficheros con PHP', 'Desarrollo Web en Entorno Servidor', 'Validar tipo y tamaño del archivo antes de guardarlo.', DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'pendiente'),
(1, 'Manipular el DOM', 'Desarrollo Web en Entorno Cliente', 'Crear y eliminar elementos con JavaScript.', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'pendiente'),
(1, 'Eventos y validación de formularios', 'Desarrollo Web en Entorno Cliente', 'Comprobar campos vacíos con addEventListener.', DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'completada'),
(1, 'Consumir una API con fetch', 'Desarrollo Web en Entorno Cliente', 'Pintar en pantalla los datos de una API pública en JSON.', DATE_ADD(CURDATE(), INTERVAL 9 DAY), 'pendiente');
