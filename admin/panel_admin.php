<?php
session_start();
include('../conexion.php');
if ($_SESSION['rol'] != 'admin') {
    header('Location: ../login.php');
}
$usuarios = mysqli_query($conn, "SELECT * FROM usuarios WHERE rol='usuario'");
$totalUsuarios = mysqli_num_rows($usuarios);
$totalDinero = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(mensualidad) AS total FROM usuarios WHERE estado_pago='pagado'"
));
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Admin</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>
    <header>
        <h1>Panel Administrador</h1>
        <a href="../logout.php">Cerrar Sesión</a>
    </header>
    <div class="container">
        
        <div class="cards">
            <div class="card">
                <h2>Total Usuarios</h2>
                <p><?php echo $totalUsuarios; ?></p>
            </div>
            <div class="card">
                <h2>Ingresos Totales</h2>
                <p>$<?php echo number_format($totalDinero['total'], 0, ',', '.'); ?></p>
            </div>
        </div>

        <h2>Usuarios Registrados</h2>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Estado Pago</th>
                    <th>Membresía</th>
                    <th>Mensualidad</th>
                    <th>Acciones</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php while ($u = mysqli_fetch_assoc($usuarios)) { ?>
                    <tr>
                        <td><?php echo $u['nombre']; ?></td>
                        <td><?php echo $u['correo']; ?></td>
                        <td><?php echo $u['estado_pago']; ?></td>
                        <td><?php echo $u['membresia']; ?></td>
                        <td>$<?php echo number_format($u['mensualidad'], 0, ',', '.'); ?></td>
                        <td>
                            <a href="actualizar_pago.php?id=<?php echo $u['id']; ?>&estado=pagado">Pagado</a>
                            <a href="actualizar_pago.php?id=<?php echo $u['id']; ?>&estado=pendiente">Pendiente</a>
                            <a href="eliminar_usuario.php?id=<?php echo $u['id']; ?>">Eliminar</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>

</html>