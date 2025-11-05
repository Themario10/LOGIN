<?php
require_once __DIR__ . '/../Rutas.php';
require_once MODEL_PATH . 'db.php'; 

$user=$_POST['username'];
// variable usuario con metodo post unido con variable usuario  
$email=$_POST['email'];
// variable para email
$password=$_POST['password'];
// variablde de contraseña con metodo post unido con variable contraseña
$confirm=$_POST['confirm_password'];
// variable para confirmar contraseña 


if ($password !== $confirm) {
    echo "las contraseñas no coinciden.";
exit;}
    // if si se cumple la codicion 
    // !== las contraseñas no son iguiales 
    // exit detiene la funcion si no se cumple 
        

require_once '../Controller/sesion.php';
// Reiniciar carrito al iniciar sesión
if (isset($_SESSION['CARRITO'])) {
    unset($_SESSION['CARRITO']);
}
$_SESSION['CARRITO'] = array();
// Inicio de sesion 

$_SESSION['username']=$user;
//variable de inicio de sesion 

$consulta = "INSERT INTO login (usuario, email, password) VALUES ('$user', '$email', '$password')";
$resultado = mysqli_query($conexion, $consulta);
// variable consulta que le hace el llamado a la base de datos 
// se unen las variables usuario y contraseña ya una vez creadas 
// conexion a la base de datos
// ayuda a hacer la validacion 


if($resultado){
header("Location: " . VIEW_PATH . 'home.php');
     exit();
} else {
    echo "<h1 class='bad'>ERROR EN EL REGISTRO</h1>";
}

// aquí se cierra la conexion
mysqli_close($conexion);

?>
