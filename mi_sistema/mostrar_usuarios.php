<?php

include("conexion.php");

$sql = "SELECT * FROM usuarios";

$resultado = $conexion->query($sql);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="contenedor">

    <h2 style="text-align:center; margin-bottom:20px;">
        Usuarios Registrados
    </h2>

    <table>

        <tr>

            <th>ID</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Correo</th>
            <th>Acciones</th>

        </tr>

        <?php while($fila = $resultado->fetch_assoc()){ ?>

        <tr>

            <td><?php echo $fila['id']; ?></td>

            <td><?php echo $fila['nombre']; ?></td>

            <td><?php echo $fila['apellidos']; ?></td>

            <td><?php echo $fila['correo']; ?></td>

            <td class="acciones">

                <a href="editar.php?id=<?php echo $fila['id']; ?>">
                    ✏️ Editar
                </a>

                |

                <a href="borrar.php?id=<?php echo $fila['id']; ?>">
                    🗑️ Eliminar
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>