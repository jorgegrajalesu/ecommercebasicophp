<?php include 'header.php'; include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    $imagen = $_FILES['imagen']['name'];
    $ruta = "../assets/" . basename($imagen);
    move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

    $sql = "INSERT INTO productos(nombre,descripcion,precio,stock,imagen) VALUES(?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $stock, $imagen);
    $stmt->execute();
    header("Location: productos.php");
}
?>
<h2>Agregar Producto</h2>
<form method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Nombre</label>
    <input type="text" name="nombre" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Descripción</label>
    <textarea name="descripcion" class="form-control" required></textarea>
  </div>
  <div class="mb-3">
    <label>Precio</label>
    <input type="number" step="0.01" name="precio" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Stock</label>
    <input type="number" name="stock" class="form-control" required>
  </div>
  <div class="mb-3">
    <label>Imagen</label>
    <input type="file" name="imagen" class="form-control" required>
  </div>
  <button class="btn btn-primary">Guardar</button>
  <a href="productos.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php include 'footer.php'; ?>
