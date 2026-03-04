<?php
session_start();
include("miconexion1.php");

$mensaje = "";

if(isset($_SESSION["rol"]) && $_SESSION["rol"] == "director"){
    header("Location: panel.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $usuario = $_POST["usuario"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario_usu = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if($resultado->num_rows > 0){
        $row = $resultado->fetch_assoc();

        if($password == $row["password_usu"] && $row["rol"] == "director"){
            $_SESSION["id_usu"] = $row["id_usu"];
            $_SESSION["usuario"] = $row["usuario_usu"];
            $_SESSION["rol"] = $row["rol"];

            header("Location: panel.php");
            exit();
        } else {
            $mensaje = "<p class='error'>Credenciales incorrectas.</p>";
        }
    } else {
        $mensaje = "<p class='error'>Usuario no encontrado.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Administrador</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

<h2><i class="fa-solid fa-school"></i> Login Administrador</h2>

<form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <input type="submit" value="Ingresar">
</form>

<?php echo $mensaje; ?>

</div>

</body>
</html>