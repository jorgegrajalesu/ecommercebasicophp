<?php
session_start();
include 'db.php';

if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    die("El carrito está vacío");
}

$usuario_id = 1; // Simulación (se debería obtener del login)
$total = 0;

foreach ($_SESSION['carrito'] as $id => $cant) {
    $res = $conn->query("SELECT precio FROM productos WHERE id=$id");
    $prod = $res->fetch_assoc();
    $total += $prod['precio'] * $cant;
}

$conn->query("INSERT INTO pedidos(usuario_id,total) VALUES($usuario_id,$total)");
$pedido_id = $conn->insert_id;

foreach ($_SESSION['carrito'] as $id => $cant) {
    $res = $conn->query("SELECT precio FROM productos WHERE id=$id");
    $prod = $res->fetch_assoc();
    $precio = $prod['precio'];
    $conn->query("INSERT INTO detalle_pedido(pedido_id,producto_id,cantidad,precio)
                  VALUES($pedido_id,$id,$cant,$precio)");
}

$_SESSION['carrito'] = [];
echo "<h2>Compra realizada con éxito ✅</h2>";
echo "<a href='index.php'>Volver a la tienda</a>";
?>
