<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $p1 = $_POST['p1'];
    $p2 = $_POST['p2'];
    $p3 = $_POST['p3'];
    $p4 = $_POST['p4'];
    $p5 = $_POST['p5'];
    $p6 = $_POST['p6'];
    $p7 = $_POST['p7'];
    $p8 = $_POST['p8'];
    $p9 = $_POST['p9'];
    $p10 = $_POST['p10'];
    $p11 = $_POST['p11'];
    $p12 = $_POST['p12'];
    $p13 = $_POST['p13'];
    $p14 = $_POST['p14'];
    $p15 = $_POST['p15'];

    $linea = "Nombre: $nombre | Edad: $edad | 1: $p1 | 2: $p2 | 3: $p3 | 4: $p4 | 5: $p5 | 6: $p6 | 7: $p7 | 8: $p8 | 9: $p9 | 10: $p10 | 11: $p11 | 12: $p12 | 13: $p13 | 14: $p14 | 15: $p15\n";
    file_put_contents("respuestas.txt", $linea, FILE_APPEND);
    echo "<script>alert('Gracias por contestar!'); window.location='index.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Encuesta: Prevención del Bullying</title>
<style>
body { font-family: Arial; background: #FFEBEE; margin: 0; padding: 0; }
.contenedor { max-width: 700px; margin: auto; padding: 20px; }
.btn-regresar { display: inline-block; padding: 10px 18px; background: white; color: #8B0000; border-radius: 10px; text-decoration: none; font-weight: bold; box-shadow: 0 2px 10px #EF9A9A; border: 2px solid #FFCDD2; }
h1 { color: #8B0000; text-align: center; }
label { font-weight: bold; color: #333; display: block; margin-top: 20px; margin-bottom: 8px; }
input[type="text"], input[type="number"], textarea { width: 100%; padding: 12px; border: 2px solid #FFCDD2; border-radius: 10px; box-sizing: border-box; font-family: Arial; font-size: 15px; background: white; }
textarea { resize: vertical; min-height: 60px; }
input:focus, textarea:focus { outline: none; border-color: #B71C1C; }
.btn-enviar { display: block; width: 100%; padding: 14px; margin-top: 25px; background: linear-gradient(45deg, #8B0000, #C62828); color: white; border: none; border-radius: 10px; font-size: 17px; font-weight: bold; cursor: pointer; }
.btn-enviar:hover { transform: scale(1.02); }
</style>
</head>
<body>
<div class="contenedor">
<a href="index.php" class="btn-regresar">← Regresar al inicio</a>

<h1>Encuesta: Prevención del Bullying</h1>

<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required>

    <label>Edad:</label>
    <input type="number" name="edad" required>

    <label>1. ¿Cómo te sientes cuando ves que molestan a alguien?</label>
    <textarea name="p1" required></textarea>

    <label>2. ¿Qué harías si ves que le hacen bullying a un compañero?</label>
    <textarea name="p2" required></textarea>

    <label>3. ¿Qué crees que siente una persona a la que le hacen bullying?</label>
    <textarea name="p3" required></textarea>

    <label>4. ¿Qué cambiarías en tu escuela para que ya no haya bullying?</label>
    <textarea name="p4" required></textarea>

    <label>5. Cuéntanos una experiencia que hayas visto o vivido, sin poner nombres:</label>
    <textarea name="p5" required></textarea>

    <label>6. ¿Qué es para ti el bullying?</label>
    <textarea name="p6" required></textarea>

    <label>7. ¿Qué tipos de bullying conoces?</label>
    <textarea name="p7" required></textarea>

    <label>8. ¿Alguna vez te han hecho bullying? ¿Cómo te sentiste? Sin poner nombres:</label>
    <textarea name="p8" required></textarea>

    <label>9. ¿Alguna vez has molestado a alguien sin darte cuenta? ¿Qué pasó?</label>
    <textarea name="p9" required></textarea>

    <label>10. ¿Te sentirías seguro o segura contándole a un maestro si te hacen bullying? ¿Por qué?</label>
    <textarea name="p10" required></textarea>

    <label>11. ¿Qué harías si tu amigo o amiga le hace bullying a otra persona?</label>
    <textarea name="p11" required></textarea>

    <label>12. ¿Crees que el bullying por internet duele igual que en persona? ¿Por qué?</label>
    <textarea name="p12" required></textarea>

    <label>13. ¿Qué mensaje le darías a alguien que está sufriendo bullying?</label>
    <textarea name="p13" required></textarea>

    <label>14. ¿Qué pueden hacer los maestros y papás para ayudar a prevenir el bullying?</label>
    <textarea name="p14" required></textarea>

    <label>15. ¿Qué compromiso harías tú para que en tu escuela ya no haya bullying?</label>
    <textarea name="p15" required></textarea>

    <button type="submit" class="btn-enviar">Enviar encuesta</button>
</form>
</div>
</body>
</html>
