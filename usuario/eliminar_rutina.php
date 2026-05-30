<?php
include('../conexion.php');
$id = $_GET['id'];
$sql = "DELETE FROM rutinas WHERE id='$id'";
mysqli_query($conn, $sql);
header('Location: panel_usuario.php');
?>