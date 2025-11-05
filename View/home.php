<?php
require_once __DIR__ . '/../seguridad.php';
include '../Controller/carrrito.php';
include '../View/cabecera.php';


?>

<link rel="stylesheet" href="css/style.css">

<br>
<?php if($mensaje!=""){?>
<div class="alert alert-success" role="alert">
    <?php echo $mensaje;?>

    <a href="mostrarcarrito.php" class="badge badge-success">Ver carrito </a> 
    
</div>

<?php } ?>

<div class="row">


<?php
// se incluye la base de datos junto con la segunda tabla tblproductos
include '../Model/db.php';

$sql = "SELECT * FROM tblproductos";
$result = $conn->query($sql);

$listaProductos = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $listaProductos[] = $row;
    }
}

//print_r($listaProductos);
// cierre de la base de datos
?>


<?php foreach($listaProductos as $producto){ ?>

    <div class="col-3">
        <div class="card">
            <img
            title="<?php echo $producto['Nombre'];?>"
            alt="<?php echo $producto['Nombre'];?>"
            class="card-img-top"
            src="<?php echo $producto['Imagen'];?>"
              height="317 px" 
            >

            <div class="card-body">
                <span>"<?php echo $producto['Nombre'];?>"</span>
                <h5 class="card-title">$<?php echo $producto['Precio'];?></h5>
                <p class="card-text"></p>

                <form action="" method="post">
                <input type="hidden" name="id" id="id" value="<?php echo openssl_encrypt($producto['ID'],COD,KEY);?>">
                <input type="hidden" name="nombre" id="nombre" value="<?php echo openssl_encrypt($producto['Nombre'],COD,KEY)?>">
                <input type="hidden" name="precio" id="precio" value="<?php echo openssl_encrypt($producto['Precio'],COD,KEY);?>">
                <input type="hidden" name="cantidad" id="cantidad" value="<?php echo openssl_encrypt(1,COD,KEY);?>"> 
                
                <button class="btn btn-primary" 
                name="btnAccion" 
                value="Agregar" 
                type="submit">Agregar al carrito</button>

                </form>
                
            </div>
        </div>
</div>

<?php } ?>

<?php 

include '../View/pie.php';

?>






