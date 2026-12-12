<?php
$host = "localhost";
$dbname = "prevencion_bullying";
$user = "bullying";
$password = "1234";
try {
$pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
} catch (PDOException $e) {
exit("No fue posible conectar con la base de datos.");
}
?>
