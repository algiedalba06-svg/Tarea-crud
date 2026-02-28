<?php
require __DIR__ . '/includes/funciones.php';

if(isset($_GET['id'])){
    $usuario = obtener_usuario_por_id($_GET['id']);
}

if($_POST){
    eliminar_usuario($_POST);
}
?>

<!DOCTYPE html>
<html>
<body>

<a href="index.php">Inicio</a>

<h3>¿Seguro que deseas eliminar?</h3>

<form method="POST">
<input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">
<p><?php echo $usuario['nombre'] . " " . $usuario['apellido']; ?></p>
<button>Eliminar</button>
</form>

</body>
</html>