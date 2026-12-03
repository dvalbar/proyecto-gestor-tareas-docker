<?php
// Página de login
session_start();

require_once __DIR__ . '/includes/db.php';

// Si ya ha iniciado sesion, lo mandamos al panel
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

// Esto solo se ejecuta cuando se envia el formulario
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email == "" || $password == "") {
        $error = "Rellena todos los campos";
    } else {
        // Buscamos el usuario por su email (consulta preparada para evitar inyeccion SQL)
        $stmt = $pdo->prepare("SELECT id, nombre, password FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $usuario = $stmt->fetch();

        // Comprobamos la contraseña con el hash guardado en la base de datos
        if ($usuario && password_verify($password, $usuario['password'])) {
            // Guardamos los datos en la sesion, asi sabemos que esta logueado
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Email o contraseña incorrectos";
        }
    }
}

$titulo_pagina = "Iniciar sesión";
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5 col-xl-4">
        <div class="caja-login">
            <h1 class="titulo-login">Bienvenido</h1>
            <p class="subtitulo-login">Inicia sesión para ver tus tareas</p>

            <?php // Este mensaje sale despues de registrarse 
            ?>
            <?php if (isset($_GET['registrado'])) { ?>
                <div class="alert alert-success">Cuenta creada, ya puedes iniciar sesión.</div>
            <?php } ?>

            <?php // Si hay error lo mostramos 
            ?>
            <?php if ($error != "") { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <!-- data-validar es para que el JS compruebe los campos vacios -->
            <form method="post" novalidate data-validar>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>

            <p class="enlace-pie">¿No tienes cuenta? <a href="registro.php">Regístrate</a></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>