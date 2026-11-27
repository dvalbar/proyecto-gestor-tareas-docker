# Gestor de Tareas (Docker + PHP + MariaDB)

Aplicación web para gestionar tareas, entregas y notas del curso escolar.
Frontend con HTML, CSS, Bootstrap 5 y JS; backend en PHP puro con PDO; base de datos MariaDB.

## Requisitos

Solo **Docker Desktop**. No hace falta instalar PHP ni ninguna base de datos.

## Despliegue

Desde la carpeta raíz del proyecto:

```bash
docker-compose up -d --build
```

Cuando termine, abre en el navegador: **http://localhost:8080**

La base de datos se crea e inicializa sola con `db/init.sql` (tablas, usuario de prueba y tareas de ejemplo).

## Credenciales de prueba

| Campo      | Valor           |
|------------|-----------------|
| Email      | `demo@demo.com` |
| Contraseña | `test1234`      |

También se pueden crear cuentas nuevas desde la página de registro.

## Estructura

```
gestorTareas/
├── Dockerfile              # Imagen PHP 8.2 + Apache + pdo_mysql
├── docker-compose.yml      # Servicios web y db, volumen, healthcheck
├── db/init.sql             # Esquema y datos iniciales
└── src/                    # Código de la aplicación
```

## Notas técnicas

- **Persistencia:** volumen `db_data` para `/var/lib/mysql`. Los datos se conservan al parar o recrear los contenedores.
- **Credenciales de BD:** definidas con variables de entorno (`environment`) en `docker-compose.yml`.
- **Contraseñas de usuario:** cifradas con `password_hash()` (bcrypt) y verificadas con `password_verify()`.
- **Orden de arranque:** `web` espera a que `db` esté sano (`depends_on` + `healthcheck`).
- **Seguridad:** consultas con PDO y sentencias preparadas; cada usuario solo accede a sus propias tareas; salida escapada con `htmlspecialchars()`.

## Comandos útiles

```bash
docker-compose logs -f          # Ver logs
docker-compose down             # Parar (conserva los datos)
docker-compose down -v          # Parar y borrar datos (reinicia la BD desde init.sql)
```
