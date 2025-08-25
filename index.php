<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tienda Online</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h1 class="text-center">🛒 Tienda Online</h1>
<div class="row">
  <?php
  $result = $conn->query("SELECT * FROM productos");
  while ($row = $result->fetch_assoc()) {
  ?>
    <div class="col-md-3">
      <div class="card mb-3">
        <img src="assets/<?php echo $row['imagen']; ?>" class="card-img-top" height="150">
        <div class="card-body">
          <h5 class="card-title"><?php echo $row['nombre']; ?></h5>
          <p>$<?php echo number_format($row['precio'], 2); ?></p>
          <a href="agregar_carrito.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">Agregar</a>
        </div>
      </div>
    </div>
  <?php } ?>
</div>
<a href="carrito.php" class="btn btn-success">Ver carrito</a>
</body>
</html>
