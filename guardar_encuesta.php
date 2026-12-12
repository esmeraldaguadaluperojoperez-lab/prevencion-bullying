<?php
try {
  $pdo = new PDO("mysql:host=localhost;dbname=prevencion_bullying;charset=utf8", "bullying", "1234");
  $stmt = $pdo->prepare("INSERT INTO encuesta_respuestas (nombre, edad, genero, ha_visto, ha_sufrido, tipo_bullying, sabe_prevenir, mensaje) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
  $stmt->execute([$_POST['nombre'], $_POST['edad'], $_POST['genero'], $_POST['ha_visto'], $_POST['ha_sufrido'], $_POST['tipo_bullying'], $_POST['sabe_prevenir'], $_POST['mensaje']]);
  echo "<h2 style='font-family:Arial;text-align:center;color:#7f0000;margin-top:50px'>Gracias, tu encuesta ya fue enviada.</h2>";
  echo "<p style='font-family:Arial;text-align:center'><a href='index.php' style='background:#b71c1c;color:white;padding:10px 20px;border-radius:20px;text-decoration:none'>Regresar al inicio</a></p>";
} catch(Exception $e) {
  echo "Error: " . $e->getMessage();
}
?>
