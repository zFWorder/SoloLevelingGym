<?php
include('conexion.php');

$registered = false;
$error_msg = '';
if (isset($_POST['registrar'])) {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $documento = $_POST['documento'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $membresia = $_POST['membresia'];
    $mensualidad = $_POST['mensualidad'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios(nombre,apellido,documento,correo,telefono,password,membresia,mensualidad)
            VALUES('$nombre','$apellido','$documento','$correo','$telefono','$password','$membresia','$mensualidad')";
    if (mysqli_query($conn, $sql)) {
        $registered = true;
    } else {
        $error_msg = 'Error al registrar usuario';
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registro</title>
    <link rel="stylesheet" href="css/registro.css">
    <style>
        .toast {
            position: fixed;
            top: 24px;
            right: 24px;
            padding: 12px 18px;
            border-radius: 12px;
            color: #06202a;
            font-weight: 700;
            display: none;
            z-index: 9999;
            box-shadow: 0 12px 30px rgba(2,6,23,0.5);
        }
        .toast.success { background: linear-gradient(135deg,#86efac,#34d399); color:#04201a; }
        .toast.error { background: linear-gradient(135deg,#fecaca,#fb7185); color:#2b0216; }
    </style>
</head>

<body>
    <div class="contenedor">
        <header>
            <h1>Inscripción Solo Leveling GYM</h1>
            <p>Completa tu registro y sube de nivel con nosotros</p>
        </header>
        <form method="POST">
            <div class="grupo-campo">
                <label for="nombre">Nombres*</label>
                <input type="text" name="nombre" placeholder="Nombre" required>
            </div>
            <div class="grupo-campo">
                <label for="apellido">Apellidos*</label>
                <input type="text" name="apellido" placeholder="Apellido" required>
            </div>
            <div class="fila">
                <div class="grupo-campo">
                    <label for="documento">Documento*</label>
                    <input type="text" name="documento" placeholder="Documento" required>
                </div>
                <div class="grupo-campo">
                    <label for="telefono">Teléfono*</label>
                    <input type="number" name="telefono" placeholder="Teléfono" required>
                </div>
            </div>
            <div class="grupo-campo">
                <label for="correo">Correo Electrónico*</label>
                <input type="email" name="correo" placeholder="Correo" required>
            </div>
            <div>
                <select name="membresia" id="membresia" required>
                    <option value="">Seleccione Membresía</option>
                    <option value="Basico" data-precio="50000">
                        Básico - $50.000
                    </option>
                    <option value="Premium" data-precio="90000">
                        Premium - $90.000
                    </option>
                    <option value="Elite" data-precio="150000">
                        Elite - $150.000
                    </option>
                </select>
                <input
                    type="text"
                    name="mensualidad"
                    id="mensualidad"
                    placeholder="Valor membresía"
                    readonly>
            </div>
            <div class="grupo-campo">
                <label for="password">Contraseña*</label>
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>
            <button name="registrar">Registrarse</button>
            <p class="link-text">Volver a la pagina de <a href="index.php">inicio</a></p>
        </form>
    </div>
    <script src="js/app.js"></script>
    <?php if (!empty($registered) && $registered): ?>
        <div class="toast success" id="registroToast">Usuario registrado. Redirigiendo...</div>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                const t = document.getElementById('registroToast');
                if(t){ t.style.display = 'block'; }
                setTimeout(function(){ window.location = 'login.php'; }, 1800);
            });
        </script>
    <?php elseif (!empty($error_msg)): ?>
        <div class="toast error" id="registroError"><?php echo htmlspecialchars($error_msg); ?></div>
        <script>
            document.addEventListener('DOMContentLoaded', function(){
                const t = document.getElementById('registroError');
                if(t){ t.style.display = 'block'; setTimeout(()=> t.style.display='none',4000); }
            });
        </script>
    <?php endif; ?>
</body>

</html>