<?php
require __DIR__ . '/includes/funciones.php';
$resultado = obtener_usuarios();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema CRUD</title>
    <link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<header>
    <h1>Sistema CRUD de Usuarios</h1>
</header>

<nav>
    <a href="agregar.php" class="btn">Agregar Usuario</a>
</nav>

<div class="container">

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php while($fila = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo $fila['id']; ?></td>
                <td><?php echo $fila['nombre']; ?></td>
                <td><?php echo $fila['apellido']; ?></td>
                <td><?php echo $fila['email']; ?></td>
                <td><?php echo $fila['telefono']; ?></td>
                <td><?php echo $fila['ciudad']; ?></td>
                <td>
                    <a href="editar.php?id=<?php echo $fila['id']; ?>" class="editar">Editar</a>
                    |
                    <a href="eliminar.php?id=<?php echo $fila['id']; ?>" class="eliminar">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>

    </table>

</div>

</body>
</html>