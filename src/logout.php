<?php
// Cerrar sesion: se destruye la sesion y vuelta al login
session_start();
session_destroy();
header("Location: index.php");
exit;
