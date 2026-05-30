<?php
session_start();
include('../conexion.php');
$id = $_SESSION['id'];
$nombre = $_POST['nombre_rutina'];
$descripcion = $_POST['descripcion'];
$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$sql = "INSERT INTO rutinas(usuario_id,nombre_rutina,descripcion,fecha,hora)
VALUES('$id','$nombre','$descripcion','$fecha','$hora')";
mysqli_query($conn, $sql);
header('Location: panel_usuario.php');
