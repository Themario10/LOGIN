<?php
require_once __DIR__ . '/../seguridad.php';
require_once '../Controller/sesion.php';


if (!isset($_SESSION['CARRITO'])) {
    $_SESSION['CARRITO'] = array();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TIENDA</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha512-..." crossorigin="anonymous" />
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNVpCF4xZJfWv5mE2iNf3p3x+GkR5A4UHRB1VfSDF1fjU8UjBM9A" crossorigin="anonymous">
<!--<link rel="stylesheet" href="../View/styles.css">-->

<!-- jQuery  -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
 integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
 crossorigin="anonymous"></script>

<!-- Popper.js  -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"
 integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
 crossorigin="anonymous"></script>

<!-- Bootstrap JS  -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"
 integrity="sha384-B4gt1jrGC7Jh4AgB0g8D0Xrj5G0xq2aULXv9+JzZ+Uv1mxm3YldjNfIS8NfqGpkd"
 crossorigin="anonymous"></script>


<!-- Librerias -->

</head>

<body>
    
    
    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <a class="navbar-brand"> VALORPOINT</a>
        <button class="navbar-toggler" data-target="#my-nav" data-toggle="collapse" aria-controls="my-nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="my-nav" class="collapse navbar-collapse">
            <ul class="navbar-nav mr-auto">

                <li class="nav-item active">
                    <a class="nav-link" href="../View/home.php">HOME</a>
                </li>
                <li class="nav-item active">

                    <a class="nav-link" href="../View/mostrarcarrito.php">carrito
                    (<?php echo (empty($_SESSION['CARRITO'])) ? 0 : count($_SESSION['CARRITO']); ?>)
                    </a>

                </li>

            </ul>
           <!-- <button id="modoToggle" class="btn btn-outline-secondary mr-3" title="Cambiar modo">🌙</button> -->
            <a href="../Controller/logout.php" class="btn btn-danger">Cerrar sesión</a>

        </div>
    </nav>
<!-- Menu -->    

<br/>
<br/>

<div class="container">