
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
</head>
<body>

<div class="contenedor">
    <h1>Registro</h1>
    <p>Crea tu cuenta llenando el siguiente formulario:</p>

    <form method="POST" action="../CONTROLLER/register_action.php">
        <input type="text" name="username" placeholder="Nombre de usuario" required class="input-registro">
        <input type="email" name="email" placeholder="Correo electrónico" required class="input-registro">
        <input type="password" name="password" placeholder="Contraseña" required class="input-registro">
        <input type="password" name="confirm_password" placeholder="Confirmar contraseña" required class="input-registro">
        <button type="submit">Registrarse</button>

<p> si ya tienes una cuenta <a href= "/LOGIN/View/login.php"> Regresa con un click aquí </a></p>


    </form>

    </body>
</html>