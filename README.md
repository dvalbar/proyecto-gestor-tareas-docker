# Gestor de Tareas

Aplicación web para gestionar tareas, entregas y notas del curso escolar.
Hecha con PHP, MariaDB, HTML, CSS, Bootstrap y JavaScript, y desplegada con Docker.

Autor: David Valverde Barea

## Requisitos

Solo Docker Desktop (y conexión a internet, porque Bootstrap se carga desde un CDN).
No hace falta instalar PHP ni ninguna base de datos.

## Cómo desplegarlo

Desde la carpeta raíz del proyecto:

    docker-compose up -d --build

Cuando termine, abre en el navegador: http://localhost:8080

La base de datos se crea sola con el fichero `db/init.sql`
(tablas, usuario de prueba y tareas de ejemplo).

## Credenciales de prueba

- Email: usuario@prueba.com
- Contraseña: usuario

También se pueden crear cuentas nuevas desde la página de registro.

## Estructura

- `Dockerfile`: imagen de PHP 8.2 con Apache y la extensión pdo_mysql.
- `docker-compose.yml`: servicios `web` y `db`, volumen y variables de entorno.
- `db/init.sql`: tablas y datos iniciales.
- `src/`: código de la aplicación.

## Notas

- Los datos de la base de datos se guardan en el volumen `db_data`.
- Las credenciales de la base de datos están en el `docker-compose.yml`, como variables de entorno.
- Las contraseñas de los usuarios se guardan cifradas con `password_hash()`.
- Para borrar los datos y volver a empezar: `docker-compose down -v`.