<?php include 'header.php'; include '../db.php';

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM productos WHERE id=$id");
$prod = $res->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];

    if (!empty($_FILES['imagen']['name'])) {
        $imagen = $_FILES['imagen']['name'];
        $ruta = "../assets/" . basename($imagen);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
    } else {
        $imagen = $prod['imagen']; // mantiene la imagen anterior
    }

    $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $stock, $imagen, $id);
    $stmt->execute();
    header("Location: productos.php");
}
?>
<h2>Editar Producto</h2>
<form method="POST" enctype="multipart/form-data">
  <div class="mb-3">
    <label>Nombre</label>
    <input type="text" name="nombre" class="form-control" value="<?= $prod['nombre']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Descripción</label>
    <textarea name="descripcion" class="form-control" required><?= $prod['descripcion']; ?></textarea>
  </div>
  <div class="mb-3">
    <label>Precio</label>
    <input type="number" step="0.01" name="precio" class="form-control" value="<?= $prod['precio']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Stock</label>
    <input type="number" name="stock" class="form-control" value="<?= $prod['stock']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Imagen actual</label><br>
    <img src="../assets/<?= $prod['imagen']; ?>" width="80"><br><br>
    <input type="file" name="imagen" class="form-control">
  </div>
  <button class="btn btn-primary">Actualizar</button>
  <a href="productos.php" class="btn btn-secondary">Cancelar</a>
</form>
<?php include 'footer.php'; ?>
