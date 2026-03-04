<?php
session_start();

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Panel Administrador</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

<h2><i class="fa-solid fa-school"></i> Panel Administrador</h2>

<p>Bienvenido: <strong><?php echo $_SESSION["usuario"]; ?></strong></p>

<ul class="menu">
    <li><a href="agregar_personal.php"><i class="fa-solid fa-chalkboard-user"></i> Agregar Personal</a></li>
    <li><a href="agregar_grupo.php"><i class="fa-solid fa-users"></i> Agregar Grupo</a></li>
    <li><a href="agregar_alumno.php"><i class="fa-solid fa-user-graduate"></i> Agregar Alumno</a></li>
    <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión</a></li>
</ul>

</div>

</body>
</html>