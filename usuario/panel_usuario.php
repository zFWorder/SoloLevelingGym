<?php
session_start();
include('../conexion.php');
if (!isset($_SESSION['id'])) {
    header('Location: ../login.php');
}
$id = $_SESSION['id'];
$sqlUsuario = "SELECT * FROM usuarios WHERE id='$id'";
$usuario = mysqli_fetch_assoc(mysqli_query($conn, $sqlUsuario));
$sqlRutinas = "SELECT * FROM rutinas WHERE usuario_id='$id'";
$rutinas = mysqli_query($conn, $sqlRutinas);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel Usuario | Solo Leveling GYM</title>
    <link rel="stylesheet" href="../css/usuario.css">
</head>

<body>
    <header>
        <h1>Bienvenido <?php echo $_SESSION['nombre']; ?> al GYM</h1>
        <a href="../logout.php">Cerrar Sesión</a>
    </header>
    <div class="container">
        <div class="info">
            <h2>Información</h2>
            <p>Correo: <?php echo $usuario['correo']; ?></p>
            <p>Estado Pago: <?php echo $usuario['estado_pago']; ?></p>
        </div>
        <div class="rutina-form">
            <h2>Agregar Rutina</h2>
            <form action="agregar_rutina.php" method="POST">
                <input type="text" name="nombre_rutina" placeholder="Nombre de la Rutina" required>
                <textarea name="descripcion" placeholder="Descripción de la rutina"></textarea>
                <input type="date" name="fecha" required>
                <input type="time" name="hora" required>
                <button type="submit">Guardar Rutina</button>
            </form>
        </div>
        <div>
            <h2>Mis Rutinas</h2>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Rutina</th>
                            <th>Descripción</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($r = mysqli_fetch_assoc($rutinas)) { ?>
                            <tr>
                                <td><?php echo $r['nombre_rutina']; ?></td>
                                <td><?php echo $r['descripcion']; ?></td>
                                <td><?php echo $r['fecha']; ?></td>
                                <td><?php echo $r['hora']; ?></td>
                                <td>
                                    <a href="editar_rutina.php?id=<?php echo $r['id']; ?>">Editar</a>
                                    <a href="eliminar_rutina.php?id=<?php echo $r['id']; ?>">Eliminar</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>