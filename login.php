<?php
session_start();
include('conexion.php');
if (isset($_POST['login'])) {
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $resultado = mysqli_query($conn, $sql);
    if (mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['id'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['rol'] = $usuario['rol'];
            if ($usuario['rol'] == 'admin') {
                header('Location: admin/panel_admin.php');
            } else {
                header('Location: usuario/panel_usuario.php');
            }
        } else {
            echo "<script>alert('Contraseña incorrecta')</script>";
        }
    } else {
        echo "<script>alert('Usuario no encontrado')</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
    <div class="container">
        <div class="title">
            <h1>Solo Leveling GYM</h1>
            <p>Accede a tu entrenamiento personal</p>
        </div>
        <form method="POST">
            <h2>Iniciar Sesión</h2>
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button name="login">Ingresar</button>
            <p class="link-text">¿Aún no tienes cuenta? <a href="registro.php">Regístrate</a></p>
            <p class="link-text">Volver a la pagina de <a href="index.php">inicio</a></p>
        </form>
    </div>
</body>

</html>