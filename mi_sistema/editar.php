<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id='$id'";

$resultado = $conexion->query($sql);

$fila = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">

    <h2 style="text-align:center; margin-bottom:20px;">
        Editar Usuario
    </h2>

    <form action="actualizar.php" method="POST">

        <input 
        type="hidden"
        name="id"
        value="<?php echo $fila['id']; ?>">

        <div class="grupo">

            <label>Nombre</label>

            <input 
            type="text"
            name="nombre"
            value="<?php echo $fila['nombre']; ?>"
            required>

        </div>

        <div class="grupo">

            <label>Apellidos</label>

            <input 
            type="text"
            name="apellidos"
            value="<?php echo $fila['apellidos']; ?>"
            required>

        </div>

        <div class="grupo">

            <label>Correo</label>

            <input 
            type="email"
            name="correo"
            value="<?php echo $fila['correo']; ?>"
            required>

        </div>

        <button type="submit">
            Actualizar Usuario
        </button>

    </form>

</div>

</body>
</html>