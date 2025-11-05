<?php
include '../Controller/carrrito.php';
include '../View/cabecera.php';

$conexion = new mysqli("localhost", "root", "", "users");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if ($_POST) {
    $total = 0;
    $SID = session_id();
    $correo = $_POST['email'];

    foreach ($_SESSION['CARRITO'] as $producto) {
        $total += $producto['PRECIO'] * $producto['CANTIDAD'];
    }

    $stmtVenta = $conexion->prepare("INSERT INTO `tblventas`
        (`ClaveTransaccion`, `PaypalDatos`, `Fecha`, `Correo`, `Total`, `status`)
        VALUES (?, '', NOW(), ?, ?, 'pendiente')");

    $stmtVenta->bind_param("ssd", $SID, $correo, $total);
    $stmtVenta->execute();

    $idVenta = $conexion->insert_id;

    $stmtDetalle = $conexion->prepare("INSERT INTO `tbldetallesventa`
        (`IDVENTA`, `IDPRODUCTO`, `PRECIOUNITARIO`, `CANTIDAD`, `DESCARGAR`)
        VALUES (?, ?, ?, ?, 0)");

    foreach ($_SESSION['CARRITO'] as $producto) {
        $idProducto = $producto['ID'];
        $precio = $producto['PRECIO'];
        $cantidad = $producto['CANTIDAD'];

        $stmtDetalle->bind_param("iidi", $idVenta, $idProducto, $precio, $cantidad);
        $stmtDetalle->execute();
    }

    $stmtVenta->close();
    $stmtDetalle->close();
    $conexion->close();

   // echo "<div class='alert alert-success'>Venta registrada correctamente.</div>";
   // echo "<h3>Total: $" . number_format($total, 2) . "</h3>";
}
?>


<script src="https://www.paypal.com/sdk/js?client-id=ATJzSLGl7CmhvKRdt7yGVtjEaqhQsc16iJktdRvLWfWCcZHm44SbC0XZG49qdPbz8SLTPqSt16fWf0la&currency=MXN"></script>

<style>
#paypal-button-container {
  margin-top: 20px;
}
@media screen and (max-width: 400px) {
  #paypal-button-container {
    width: 100%;
  }
}
@media screen and (min-width: 400px) {
  #paypal-button-container {
    width: 250px;
    display: inline-block;
  }
}
</style>

<div class="jumbotron text-center">
  <h1 class="display-4">¡Paso Final!</h1>
  <p class="lead">Estás a punto de pagar con PayPal la cantidad de:</p>
  <h4>$<?php echo number_format($total, 2); ?></h4>
  <div id="paypal-button-container"></div>
  <hr class="my-4">
  <p>
    Los productos podrán ser descargados una vez que se procese el pago<br>
    <strong>(Para aclaraciones: elcrackmario56@gmail.com)</strong>
  </p>
</div>

<script>
paypal.Buttons({
  style: {
    color: 'gold',
    shape: 'pill',
    label: 'checkout'
  },
  createOrder: function(data, actions) {
    return actions.order.create({
      purchase_units: [{
        amount: {
          value: '<?php echo $total; ?>',
          currency_code: 'MXN'
        }
      }]
    });
  },
  onApprove: function(data, actions) {
    return actions.order.capture().then(function(details) {
      alert('Pago completado por: ' + details.payer.name.given_name);
    });
  }
}).render('#paypal-button-container');
</script>
