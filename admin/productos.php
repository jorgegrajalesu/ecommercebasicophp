<?php include 'header.php'; include '../db.php'; ?>
<h2>Gestión de Productos</h2>
<a href="agregar.php" class="btn btn-success mb-3">➕ Agregar Producto</a>

<table class="table table-bordered">
<tr>
  <th>ID</th><th>Nombre</th><th>Precio</th><th>Stock</th><th>Imagen</th><th>Acciones</th>
</tr>
<?php
$res = $conn->query("SELECT * FROM productos");
while($row = $res->fetch_assoc()) {
?>
<tr>
  <td><?= $row['id']; ?></td>
  <td><?= $row['nombre']; ?></td>
  <td>$<?= number_format($row['precio'],2); ?></td>
  <td><?= $row['stock']; ?></td>
  <td><img src="../assets/<?= $row['imagen']; ?>" width="60"></td>
  <td>
    <a href="editar.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
    <a href="eliminar.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar producto?')">🗑️ Eliminar</a>
  </td>
</tr>
<?php } ?>
</table>
<?php include 'footer.php'; ?>
