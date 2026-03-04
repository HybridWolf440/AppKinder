<?php
$servidor = "fdb1034.awardspace.net";
$usuario = "4667291_kinder";
$password = "-0qVEnuu9PAyA46a";
$base_datos = "4667291_kinder";
$puerto = 3306;

$conn = mysqli_connect($servidor, $usuario, $password, $base_datos, $puerto);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

echo "Conexion5 exitosa usando MySQLi Procedural con Puerto";
?>
