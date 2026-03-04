<?php
session_start();
require_once("miconexion1.php");

if(!isset($_SESSION["rol"]) || $_SESSION["rol"] != "director"){
    header("Location: index.php");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $telefono = $_POST["telefono"];
    $rol = $_POST["rol"];

    if($rol == "director"){

        $usuario = $_POST["usuario"];
        $password = $_POST["password"];

        $stmt1 = $conn->prepare("INSERT INTO usuarios (usuario_usu, password_usu, rol) VALUES (?, ?, ?)");
        $stmt1->bind_param("sss", $usuario, $password, $rol);
        $stmt1->execute();

        $id_usuario = $stmt1->insert_id;

    } else {

        $id_usuario = NULL;

    }

    $stmt2 = $conn->prepare("INSERT INTO personal (id_usu, maestra, correo, cel) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("isss", $id_usuario, $nombre, $correo, $telefono);
    $stmt2->execute();

    echo "<p class='success'>Personal agregado correctamente</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Agregar Personal</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="container">

<h2><i class="fa-solid fa-chalkboard-user"></i> Agregar Personal</h2>

<form method="POST">

    <input type="text" name="nombre" placeholder="Nombre completo" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="text" name="telefono" placeholder="Teléfono" required>

    <select name="rol" id="rolSelect" required>
        <option value="">Seleccionar Rol</option>
        <option value="docente">Docente</option>
        <option value="director">Administrador</option>
    </select>

    <!-- CAMPOS LOGIN -->
    <div id="loginFields" style="display:none;">
        <input type="text" name="usuario" id="usuario" placeholder="Usuario de acceso">
        <input type="password" name="password" id="password" placeholder="Contraseña">
    </div>

    <input type="submit" value="Agregar Personal">

</form>

<h3>Personal Registrado</h3>

<?php
$query = $conn->query("
    SELECT personal.maestra, personal.correo, personal.cel, 
           usuarios.usuario_usu, usuarios.rol
    FROM personal
    LEFT JOIN usuarios ON personal.id_usu = usuarios.id_usu
");
?>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Usuario</th>
            <th>Rol</th>
        </tr>
    </thead>
    <tbody>

<?php
while($row = $query->fetch_assoc()){

    $usuario = $row['usuario_usu'] ?? 'Sin acceso';
    $rol = $row['rol'] ?? 'docente';

    if($rol == "director"){
        $badge = "<span class='badge admin'>Administrador</span>";
        $usuario = "<i class='fa-solid fa-user-shield'></i> " . $usuario;
    } else {
        $badge = "<span class='badge docente'>Docente</span>";
        $usuario = "<i class='fa-solid fa-user'></i> Sin acceso";
    }

    echo "<tr>
            <td>{$row['maestra']}</td>
            <td>{$row['correo']}</td>
            <td>{$row['cel']}</td>
            <td>$usuario</td>
            <td>$badge</td>
          </tr>";
}
?>

    </tbody>
</table>

<a href="panel.php">Volver al Panel</a>

</div>

<script>
document.getElementById("rolSelect").addEventListener("change", function() {
    var loginFields = document.getElementById("loginFields");
    var usuario = document.getElementById("usuario");
    var password = document.getElementById("password");

    if(this.value === "director"){
        loginFields.style.display = "block";
        usuario.required = true;
        password.required = true;
    } else {
        loginFields.style.display = "none";
        usuario.required = false;
        password.required = false;
    }
});
</script>

</body>
</html>