<?php
$servidor = "fdb1034.awardspace.net";
$usuario = "4667291_kinder";
$password = "-0qVEnuu9PAyA46a";
$base_datos = "4667291_kinder";
$puerto = 3306;

try {
    $conn = new PDO("mysql:host=$servidor;port=$puerto;dbname=$base_datos", $usuario, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Conexion2 exitosa con PDO";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
