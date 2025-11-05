<?php

require_once __DIR__ . '/../Rutas.php';
require_once MODEL_PATH . 'db.php';

//  Con esto se obtine datos del formulario 
$user=$_POST['Usuario'];  // variable de usuario
// var_dump($user); este comando muestra lo que hay en la variable 
$password=$_POST['contraseña'];  // variable de contraseña


require_once '../Controller/sesion.php';

if (isset($_SESSION['CARRITO'])) {
    unset($_SESSION['CARRITO']); // borra el carrito viejo
}
// se inicia sesión 

$conexion=mysqli_connect("localhost","root","","users");
// conexion a la base de datos


if  ($conexion) {
// si la conexion esta bien mostrara lo anterior 

}else{
// pero     
    die("Error en la conexión: " . mysqli_connect_error());
}
// Si no hay conexion en la base de datos
// die() detiene completamente la ejecución del programa y muestra el mensaje que esta entre comillas.
// “Si la conexión a MySQL falla, detén el script y muestra el mensaje de error exacto.”

$consulta = "SELECT * FROM login WHERE usuario='$user' AND password='$password'";
$resultado = mysqli_query($conexion, $consulta);

if (mysqli_num_rows($resultado) > 0) {
/* mysqli_num_rows($resultado), Esta función devuelve el número de filas que encontró la consulta SQL. Esto busca usuarios que coincidan con el nombre y la contraseña ingresados.
0, Significa que se encontró al menos una fila.
Si es mayor que 0, significa que las credenciales son correctas y hay un usuario con esos datos.
En resumen: esta línea verifica si el usuario ingresó correctamente sus datos.*/


    $_SESSION['Usuario'] = $user;
// $_SESSION es un arreglo especial de PHP que guarda información mientras el usuario navega por tu sitio.


  header("Location: ../View/home.php");
/* La función header() se usa para enviar encabezados HTTP al navegador.
"Location: home.php" le dice al navegador: “redirige al usuario a home.php”.
En otras palabras, si el login es correcto, el usuario pasa automáticamente a la página principal (home.php). */

    exit(); // exit(); detiene la ejecución del script inmediatamente.

} else { // “Si NO se encontró ningún usuario con ese nombre y contraseña... entonces haz lo siguiente.”
    include(VIEW_PATH . "/login.php"); // si el usuario falla en iniciar sesión, el sistema vuelve a mostrarle el formulario sin tener que escribir todo el HTML otra vez.
    echo "<h1 class='bad'>ERROR EN LA AUTENTICACIÓN</h1>";
    // echo sirve para mostrar texto en pantalla.
}

mysqli_close($conexion); // Esta función cierra la conexión con la base de datos
?>














