<?php
if(isset($_POST['nombre_apoyo']) && isset($_POST['mensaje_apoyo'])){
 $linea = "Nombre: ".trim($_POST['nombre_apoyo'])." | Mensaje: ".trim($_POST['mensaje_apoyo'])."\n---\n";
 file_put_contents("mensajes_apoyo.txt", $linea, FILE_APPEND);
 header("Location: index.php#apoyo");
 exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Prevencion del Bullying</title>
<style>
body { font-family: Arial; background: #FFEBEE; margin: 0; padding: 0; }
header { background: #8B0000; color: white; text-align: center; padding: 20px; font-size: 28px; font-weight: bold; }
.contenedor { max-width: 900px; margin: auto; padding: 20px; }
.tarjetas { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
.tarjeta { background: white; width: 250px; padding: 15px; border-radius: 15px; box-shadow: 0 2px 10px #EF9A9A; text-align: center; border: 2px solid #FFCDD2; }
.tarjeta img { width: 100%; border-radius: 10px; cursor: pointer; }
.tarjeta a { text-decoration: none; color: inherit; display: block; }
.tarjeta h3 { color: #8B0000; }
.ayuda { background: white; padding: 20px; border-radius: 15px; text-align: center; margin-top: 20px; box-shadow: 0 2px 10px #EF9A9A; border: 2px solid #FFCDD2; }
.ayuda h2 { color: #8B0000; }
.btn-911 { display: inline-block; padding: 12px 25px; background: #B71C1C; color: white; border-radius: 10px; text-decoration: none; font-weight: bold; }
.secciones { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; margin-top: 20px; }
.seccion { background: white; width: 380px; padding: 20px; border-radius: 15px; text-align: center; box-shadow: 0 2px 10px #EF9A9A; border: 2px solid #FFCDD2; }
.seccion h2 { color: #8B0000; }
.boton { display: inline-block; padding: 12px 25px; color: white; border-radius: 10px; text-decoration: none; font-weight: bold; }
.boton:hover { transform: scale(1.05); }
.rosa { background: linear-gradient(45deg, #B71C1C, #E57373); }
.morado { background: linear-gradient(45deg, #8B0000, #C62828); }
.footer { text-align: center; margin-top: 20px; color: #8B0000; font-size: 13px; }
</style>
</head>
<body>

<header>Prevencion del Bullying</header>

<div class="contenedor">

<div class="tarjetas">
  <div class="tarjeta">
    <a href="que-es.php">
      <h3>Que es el bullying?</h3>
      <img src="imagenes/bullying1.jpg">
      <p>Es cuando una persona molesta, insulta o golpea a otra de forma repetida.</p>
    </a>
  </div>
  <div class="tarjeta">
    <a href="tipos.php">
      <h3>Tipos de bullying</h3>
      <img src="imagenes/bullying2.jpg">
      <p>Puede ser fisico, verbal, social o por internet. Ninguno es un juego.</p>
    </a>
  </div>
  <div class="tarjeta">
    <a href="prevenir.php">
      <h3>Como prevenirlo?</h3>
      <img src="imagenes/bullying3.jpg">
      <p>Habla con un adulto, no te quedes callado, apoya a quien lo sufre.</p>
    </a>
  </div>
</div>

<div class="ayuda">
  <h2>Necesitas ayuda urgente?</h2>
  <p>Si tu o alguien mas esta en peligro, pide ayuda de inmediato.</p>
  <a href="tel:911" class="btn-911">LLAMAR AL 911</a>
  <p>Tambien dile a un adulto de confianza o a tu maestro/a.</p>
</div>

<div class="secciones">
  <div class="seccion">
    <h2>Encuesta</h2>
    <p>Ayudanos contestando nuestra encuesta. Es anonima y nos ayuda mucho a prevenir el bullying.</p>
    <a href="encuesta.php" class="boton rosa">Contestar Encuesta</a>
  </div>
  <div class="seccion">
    <h2>Mensajes Guardados</h2>
    <p>Solo la administradora puede ver los mensajes y respuestas con contrasena.</p>
    <a href="ver_mensajes.php" class="boton morado">Ver mensajes</a>
  </div>
</div>
<!-- APARTADO MENSAJES DE APOYO -->
<div id="apoyo" style="max-width:900px;margin:20px auto;background:white;padding:25px;border-radius:15px;text-align:center;border:2px solid #FFCDD2;box-shadow:0 2px 10px #FFCDD2">
<h2 style="color:#8B0000">Mensajes de Apoyo</h2>
<p>Deja un mensaje bonito para quien lo necesite. Tu eres valioso y no estas solo.</p>

<form method="POST" action="index.php#apoyo">
<input type="text" name="nombre_apoyo" placeholder="Tu nombre (puede ser anonimo)" required style="width:90%;padding:12px;border:2px solid #FFCDD2;border-radius:10px;margin-bottom:10px">
<br>
<textarea name="mensaje_apoyo" placeholder="Escribe tu mensaje de apoyo..." required style="width:90%;height:80px;padding:12px;border:2px solid #FFCDD2;border-radius:10px"></textarea>
<br>
<button type="submit" style="margin-top:15px;padding:12px 30px;background:#B71C1C;color:white;border:none;border-radius:20px;font-weight:bold;cursor:pointer">Enviar mensaje de apoyo</button>
</form>

<hr style="margin:25px 0;border:1px solid #FFEBEE">

<h3 style="color:#D81B60">Muro de Apoyo</h3>

<?php
if(file_exists("mensajes_apoyo.txt") && filesize("mensajes_apoyo.txt")>0){
 $apoyos = explode("---", file_get_contents("mensajes_apoyo.txt"));
 foreach(array_reverse($apoyos) as $a){
  $a = trim($a);
  if($a!=""){ echo "<div style='background:#FFF5F5;padding:15px;border-radius:10px;text-align:left;margin-bottom:10px;border:1px solid #FFCDD2'>".nl2br(htmlspecialchars($a))."</div>"; }
 }
} else {
 echo "<p>Todavia no hay mensajes de apoyo. Se el primero en dejar uno.</p>";
}
?>
</div>
<div class="footer">Proyecto Prevencion del Bullying</div>

</div>
</body>
</html>
