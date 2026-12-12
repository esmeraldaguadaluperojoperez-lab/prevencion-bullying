<?php
$host = "localhost";
$db = "prevencion_bullying";
$user = "bullying";
$pass = "1234";
try {
  $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
} catch(PDOException $e) {
  die("Error de conexion: " . $e->getMessage());
}
$mensajes = $conn->query("SELECT * FROM mensajes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mensajes Guardados</title>
<link rel="stylesheet" href="style.css">
<style>
.contenedor{max-width:800px;margin:30px auto;padding:20px}
.tarjeta{background:#fff;padding:15px;margin-bottom:15px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.1)}
.tarjeta b{font-size:18px;color:#4a148c}
.tarjeta p{margin:8px 0;font-size:16px}
.fecha{font-size:13px;color:#888}
.boton{display:inline-block;background:#4a148c;color:#fff;padding:10px 18px;border-radius:20px;text-decoration:none;margin:5px}
</style>
</head>
<body>
<div class="contenedor">
<h1>Mensajes Guardados</h1>
<p>Aqui puedes ver todos los mensajes que han dejado.</p>
<a class="boton" href="index.php">Volver al Inicio</a>
<a class="boton" href="contacto.php">Ir a Contacto</a>
<hr>
<?php if(count($mensajes)==0){ echo "<p>Todavia no hay mensajes.</p>"; } ?>
<?php foreach($mensajes as $m){ ?>
<div class="tarjeta">
<b><?php echo htmlspecialchars($m["nombre"]); ?></b>
<p><?php echo htmlspecialchars($m["mensaje"]); ?></p>
<div class="fecha"><?php echo $m["fecha"]; ?></div>
</div>
<?php } ?>
</div>
</body>
</html>
