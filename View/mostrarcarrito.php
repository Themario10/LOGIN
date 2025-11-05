<?php
require_once __DIR__ . '/../seguridad.php';
include '../Controller/carrrito.php';
include '../View/cabecera.php';
?>

<br>
<h3>Lista del carrito</h3>

<?php if (!empty($_SESSION['CARRITO'])) { ?>
    <table class="table table-striped table-hover table-light">
    
        <thead>
            <tr>
                <th width="15%" class="text-center">Nombre</th>
                <th width="15%" class="text-center">Cantidad</th>
                <th width="20%" class="text-center">Precio</th>
                <th width="20%" class="text-center">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php $total = 0; ?>
            <?php foreach ($_SESSION['CARRITO'] as $indice=>$producto) { ?>
                <tr>
                    <td width="20%" class="text-center"><?php echo $producto['NOMBRE']; ?></td>
                    <td width="20%" class="text-center"><?php echo $producto['CANTIDAD']; ?></td>
                    <td width="20%" class="text-center">$<?php echo number_format($producto['PRECIO'], 2); ?></td>
                    <td width="20%" class="text-center">$<?php echo number_format($producto['PRECIO'] * $producto['CANTIDAD'], 2); ?></td>
                    <td width="5%"> 
                    
                    <form action="" method="post">
                    <input type="hidden" name="id" id="id" value="<?php echo openssl_encrypt($producto['ID'],COD,KEY);?>">

                    <button class="btn btn-danger" 
                    type="submit"
                    name="btnAccion"
                    value="Eliminar"
                    >Eliminar</button></td> 
                    </form>

                </tr>
                <?php $total += $producto['PRECIO'] * $producto['CANTIDAD']; ?>
            <?php } ?>
            <tr>
                <td colspan="4" align="right"><strong>Total:</strong></td>
                <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
            </tr>

<td colspan="5">
<form action="../Model/pagar.php" method="POST">
<div class="alert alert-success">
<div class="form-group">
	<label for="my-input">Correo de contacto:</label>
	<input id="email" name="email"
	class="form-control"
	type="email"
	placeholder="Por favor escribe tú correo"
	required>
</div>
<small id="emailHelp"
class="form-text text-muted"
>
Los productos se te enviarán a este correo.
</small>

</div>
<button class="btn btn-primary btn-lg btn-block" type="submit"
name="btnAccion"
value="proceder">
Proceder a pagar >>
</button>

</form>

        </tbody>
    </table>
<?php } else { ?>
    <div class="alert alert-info">No hay productos en el carrito.</div>
<?php } ?>

<?php include '../View/pie.php'; ?>
