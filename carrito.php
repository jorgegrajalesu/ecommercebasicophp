<?php
session_start();
include 'db.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$carrito = $_SESSION['carrito'];
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Carrito</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h1>🛒 Carrito</h1>

<table class="table">
<tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th><th></th></tr>
<?php foreach ($carrito as $id => $cantidad): 
    $res = $conn->query("SELECT * FROM productos WHERE id=$id");
    $prod = $res->fetch_assoc();
    $subtotal = $prod['precio'] * $cantidad;
    $total += $subtotal;
?>
<tr>
  <td><?= $prod['nombre']; ?></td>
  <td><?= $cantidad; ?></td>
  <td>$<?= number_format($prod['precio'],2); ?></td>
  <td>$<?= number_format($subtotal,2); ?></td>
  <td><a href="eliminar_carrito.php?id=<?= $id; ?>" class="btn btn-danger btn-sm">X</a></td>
</tr>
<?php endforeach; ?>
</table>

<h3>Total: $<?= number_format($total,2); ?></h3>
<a href="checkout.php" class="btn btn-success">Finalizar Compra</a>
<a href="index.php" class="btn btn-secondary">Seguir comprando</a>
</body>
</html>
