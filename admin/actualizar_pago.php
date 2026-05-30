<?php
include('../conexion.php');
$id = $_GET['id'];
$estado = $_GET['estado'];
$mensualidad = $_GET['mensualidad'];
if ($estado == 'pagado') {
    $mensualidad = mysqli_fetch_assoc(mysqli_query($conn, "SELECT mensualidad FROM usuarios WHERE id='$id'"))['mensualidad'];
} else {
    $mensualidad = mysqli_fetch_assoc(mysqli_query($conn, "SELECT mensualidad FROM usuarios WHERE id='$id'"))['mensualidad'];;
}
$sql = "UPDATE usuarios
SET estado_pago='$estado', mensualidad='$mensualidad'
WHERE id='$id'";
mysqli_query($conn, $sql);
header('Location: panel_admin.php');
