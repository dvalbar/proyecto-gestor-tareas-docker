<?php
// Pagina para crear una cuenta nueva
session_start();
require_once __DIR__ . '/includes/db.php';

// Si ya esta logueado no tiene sentido registrarse
if (isset($_SESSION['usuario_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Limpiamos los datos que llegan del formulario
    $nombre = trim(strip_tags($_POST['nombre']));
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

    // Comprobaciones una por una
    if ($nombre == "" || $email == "" || $password == "") {
        $error = "Rellena todos los campos";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El email no es válido";
    } else if (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else if ($password != $password2) {
        $error = "Las contraseñas no coinciden";
    } else {
        // Miramos si ya hay alguien con ese email
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Ya existe una cuenta con ese email";
        } else {
            // La contraseña nunca se guarda tal cual, se guarda cifrada
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nombre, $email, $hash]);
            // Despues de crear la cuenta lo mandamos al login
            header("Location: index.php?registrado=1");
            exit;
        }
    }
}

$titulo_pagina = "Crear cuenta";
require __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5 col-xl-4">
        <div class="caja-login">
            <h1 class="titulo-login">Crear cuenta</h1>
            <p class="subtitulo-login">Empieza a organizar tus entregas</p>

            <?php if ($error != "") { ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>

            <form method="post" novalidate data-validar>
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña (mínimo 6)</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="mb-4">
                    <label for="password2" class="form-label">Repite la contraseña</label>
                    <input type="password" class="form-control" id="password2" name="password2" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Registrarme</button>
            </form>

            <p class="enlace-pie">¿Ya tienes cuenta? <a href="index.php">Inicia sesión</a></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>