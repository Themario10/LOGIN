<?php
session_start();

// Si el usuario no ha iniciado sesión, redirige al login
if (!isset($_SESSION['Usuario'])) {
    header("Location: ../View/login.php");
    exit;
}
?>