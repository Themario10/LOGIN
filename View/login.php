<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    

<form action="../Controller/validar.php" method="post"> 
<!-- Formulario para validar.php con metodo post -->
 
 <h1>Sistema Login</h1>
<!-- Titulo -->

<p>Usuario <input type="text" placeholder= "ingrese su nombre" name="Usuario"> </p>
<!-- Entrada para ingresar texto
"placeholder" marca de agua para que indique el ingresar nombre -->

<p>Password <input type="password" placeholder= "ingrese su contraseña" name="contraseña"> </p>
<!-- Entrada para ingresar contraseña
"placeholder" marca de agua para que indique el ingresar contraseña -->

<input type="submit" value="Ingresar">
<!-- se crea un boton para llevar los datos a otra paguina  -->

<p> Ya tienes una cuenta? <a href="register.php"> Registrate aquí </a></p>
<!-- parrafo que indica una pregunta con una redireccion que te lleba a registrar el usuario nuevo -->
</form>

</body>
</html>