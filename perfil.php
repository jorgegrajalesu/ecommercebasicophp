<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Perfil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
<h2>Bienvenido, <?= $usuario['nombre']; ?> 👋</h2>
<p>Rol: <?= $usuario['rol']; ?></p>
<a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
<a href="index.php" class="btn btn-secondary">Ir a la tienda</a>
</body>
</html>
