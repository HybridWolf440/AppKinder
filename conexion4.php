<?php
$servidor = "fdb1034.awardspace.net";
$usuario = "4667291_kinder";
$password = "-0qVEnuu9PAyA46a";
$base_datos = "4667291_kinder";
$puerto = 3306;

try {
    $conn = new PDO(
        "mysql:host=$servidor;port=$puerto;dbname=$base_datos;charset=utf8",
        $usuario,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_PERSISTENT => true
        ]
    );

    echo "Conexion4 exitosa con PDO avanzado (modo persistente y opciones)";
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
