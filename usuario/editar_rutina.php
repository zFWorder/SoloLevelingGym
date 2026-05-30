<?php
session_start();
include('../conexion.php');

if(!isset($_SESSION['id'])){
    header('Location: ../login.php');
}

$id = $_GET['id'];

$sql = "SELECT * FROM rutinas WHERE id='$id'";
$resultado = mysqli_query($conn, $sql);

$rutina = mysqli_fetch_assoc($resultado);

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre_rutina'];
    $descripcion = $_POST['descripcion'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $update = "UPDATE rutinas 
    SET 
    nombre_rutina='$nombre',
    descripcion='$descripcion',
    fecha='$fecha',
    hora='$hora'
    WHERE id='$id'";

    mysqli_query($conn, $update);

    header('Location: panel_usuario.php');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Rutina</title>
    <link rel="stylesheet" href="../css/usuario.css">
</head>
<body>

<div class="container">

    <h1>Editar Rutina</h1>

    <form method="POST">

        <input 
        type="text" 
        name="nombre_rutina" 
        value="<?php echo $rutina['nombre_rutina']; ?>" 
        required>

        <textarea 
        name="descripcion" 
        required><?php echo $rutina['descripcion']; ?></textarea>

        <input 
        type="date" 
        name="fecha" 
        value="<?php echo $rutina['fecha']; ?>" 
        required>

        <input 
        type="time" 
        name="hora" 
        value="<?php echo $rutina['hora']; ?>" 
        required>

        <button name="actualizar">
            Actualizar Rutina
        </button>

    </form>

    <a href="panel_usuario.php">Volver</a>

</div>

</body>
</html>