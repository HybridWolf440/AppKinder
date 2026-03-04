<?php
$servidor = "fdb1034.awardspace.net";
$usuario = "4667291_kinder";
$password = "-0qVEnuu9PAyA46a";
$base_datos = "4667291_kinder";
$puerto = 3306;

$conn = new mysqli($servidor, $usuario, $password, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "Conexion3 exitosa usando MySQLi Orientado a Objetos";
?>
