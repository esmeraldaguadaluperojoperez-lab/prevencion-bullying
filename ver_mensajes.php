<?php session_start();
if(isset($_GET['salir'])){ session_destroy(); header("Location: ver_mensajes.php"); exit; }
if(isset($_POST['password']) && $_POST['password']=="1234"){ $_SESSION['ok']=1; }
$ok = isset($_SESSION['ok']);
?>
<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8">
<title>Mensajes Guardados</title>
<style>
body{font-family:Arial;background:#FFF5F5;margin:0;padding:20px}
.caja{max-width:650px;margin:auto;background:white;padding:25px;border-radius:15px;text-align:center;border:2px solid #FFCDD2}
h2{color:#D81B60;margin:0}
input{width:90%;padding:12px;border:2px solid #FFCDD2;border-radius:10px;font-size:15px;margin-top:10px}
.btn-entrar{margin-top:15px;padding:12px 30px;background:#E91E63;color:white;border:none;border-radius:20px;font-weight:bold;cursor:pointer;font-size:15px}
.btn-rosa{display:inline-block;padding:10px 20px;background:#E91E63;color:white !important;text-decoration:none;border-radius:20px;font-weight:bold;font-size:14px}
.link-regresar{display:block;margin-top:15px;color:#6A1B9A;font-weight:bold;text-decoration:none}
.tarjeta{background:white;padding:20px;border-radius:10px;text-align:left;box-shadow:0 2px 10px #eee;border:1px solid #eee;display:none}
.tarjeta.activa{display:block}
.flecha{width:40px;height:40px;border-radius:50%;background:#333;color:white;border:none;font-size:20px;cursor:pointer}
.flechas{display:flex;justify-content:space-between;margin-top:20px}
</style></head><body>

<?php if(!$ok){ ?>
<div class="caja">
<h2>Solo Esmeralda</h2>
<p>Escribe tu contraseña para ver los mensajes guardados</p>
<form method="POST"><input type="password" name="password" placeholder="Contraseña" required><br><button class="btn-entrar" type="submit">Entrar</button></form>
<a class="link-regresar" href="index.php">Regresar</a>
</div>

<?php } else { ?>
<div style="max-width:650px;margin:auto;text-align:center">
<h2 style="color:#E91E63">Mensajes Guardados</h2><br>
<a class="btn-rosa" href="ver_mensajes.php?salir=1">Cerrar sesión</a>
<a class="btn-rosa" href="index.php">Regresar al inicio</a>
<br><br>

<?php
$mensajes = [];

// 1. MENSAJES DE APOYO
if(file_exists("mensajes_apoyo.txt") && filesize("mensajes_apoyo.txt")>0){
 $apoyos = explode("---", file_get_contents("mensajes_apoyo.txt"));
 foreach($apoyos as $a){
  $a = trim($a);
  if($a=="") continue;
  $nombre=""; $msg=$a;
  if(strpos($a,"| Mensaje:")!==false){
   list($n,$m)=explode("| Mensaje:", $a, 2);
   $nombre=trim(str_replace("Nombre:","",$n));
   $msg=trim($m);
  }
  $mensajes[] = ['nombre'=>$nombre,'edad'=>'','genero'=>'','tipo'=>'Mensaje de Apoyo','ha_visto'=>'','ha_sufrido'=>'','sabe_prevenir'=>'','mensaje'=>$msg];
 }
}

// 2. BUZON
if(file_exists("respuestas.txt") && filesize("respuestas.txt")>0){
 $mensajes[] = ['nombre'=>'','edad'=>'','genero'=>'','tipo'=>'Buzon','ha_visto'=>'','ha_sufrido'=>'','sabe_prevenir'=>'','mensaje'=>file_get_contents("respuestas.txt")];
}

// 3. ENCUESTA - CON PROTECCION PARA QUE NO SE TRABE
try {
 $conn = new mysqli("localhost","root","","prevencion_bullying");
 if(!$conn->connect_error){
  $res = $conn->query("SELECT * FROM encuesta_respuestas ORDER BY id DESC");
  if($res && $res->num_rows>0){
   while($f=$res->fetch_assoc()){
    $mensajes[] = [
     'nombre'=>$f['nombre'] ?? '',
     'edad'=>$f['edad'] ?? '',
     'genero'=>$f['genero'] ?? ($f['sexo'] ?? ''),
     'tipo'=>$f['tipo'] ?? ($f['que_harias'] ?? 'Encuesta'),
     'ha_visto'=>$f['ha_visto'] ?? ($f['has_visto'] ?? ''),
     'ha_sufrido'=>$f['ha_sufrido'] ?? ($f['como_te_sientes'] ?? ''),
     'sabe_prevenir'=>$f['sabe_prevenir'] ?? ($f['como_prevenir'] ?? ''),
     'mensaje'=>$f['mensaje'] ?? ($f['experiencia'] ?? ($f['que_cambiarias'] ?? ''))
    ];
   }
  }
 }
} catch(Exception $e) { }

if(count($mensajes)==0){
 echo "<div class='caja'><p>Todavia no hay mensajes. Deja uno de apoyo en el inicio para probar.</p></div>";
} else {
 foreach($mensajes as $i=>$m){
  $clase = $i==0 ? 'tarjeta activa' : 'tarjeta';
  echo "<div class='$clase'>";
  echo "<b>Nombre:</b> ".htmlspecialchars($m['nombre'])." | <b>Edad:</b> ".htmlspecialchars($m['edad'])." | <b>Genero:</b> ".htmlspecialchars($m['genero'])."<br>";
  echo "<b>Tipo:</b> ".htmlspecialchars($m['tipo'])." | <b>Ha visto:</b> ".htmlspecialchars($m['ha_visto'])." | <b>Ha sufrido:</b> ".htmlspecialchars($m['ha_sufrido'])." | <b>Sabe prevenir:</b> ".htmlspecialchars($m['sabe_prevenir'])."<br><br>";
  echo "<b>Mensaje:</b><br>".nl2br(htmlspecialchars($m['mensaje']));
  echo "</div>";
 }
 echo "<div class='flechas'><button class='flecha' onclick='cambiar(-1)'>&lt;</button><button class='flecha' onclick='cambiar(1)'>&gt;</button></div>";
}
?>
</div>
<script>
let actual=0; let tarjetas=document.querySelectorAll('.tarjeta');
function cambiar(d){ if(tarjetas.length==0) return; tarjetas[actual].classList.remove('activa'); actual=(actual+d+tarjetas.length)%tarjetas.length; tarjetas[actual].classList.add('activa'); }
</script>
<?php } ?>
</body></html>
