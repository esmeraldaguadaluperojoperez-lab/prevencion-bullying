<?php
include 'db.php';
$aviso = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = $_POST['nombre'];
  $mensaje = $_POST['mensaje'];
  $sql = $pdo->prepare("INSERT INTO mensajes (nombre, mensaje) VALUES (?, ?)");
  if ($sql->execute([$nombre, $mensaje])) {
    $aviso = "Mensaje guardado";
  } else {
    $aviso = "Error al guardar";
  }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contacto</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>
<h1>Contacto</h1>
<?php if($aviso) echo "<p><b>$aviso</b></p>"; ?>
<form method="POST">
  <label>Nombre:</label><br>
  <input type="text" name="nombre" required><br><br>
  <label>Mensaje:</label><br>
  <textarea name="mensaje" required></textarea><br><br>
  <button type="submit">Guardar</button>
</form>
<br>
<a href="index.php">Volver al inicio</a>
</body>
</html>
