<?php

if (!defined("KEY")) {
    define("KEY", "develoteca");
}

if (!defined("COD")) {
    define("COD", "AES-128-ECB");
}

/* “Si la constante KEY no está definida todavía, entonces créala.
Si ya existe, no hagas nada y evita el error.”*/


// --- Conexión a la base de datos ---
$conexion = mysqli_connect("localhost", "root", "", "users");
$conn = $conexion;
// Verificar conexión
if (!$conexion) {
    die("Error en la conexión: " . mysqli_connect_error());
}
// se crea una variable para la conexion 
// donde va el servidor "localhost"
// nombre de mtsql "root"
// Nombre de la base de datos "login"
?>