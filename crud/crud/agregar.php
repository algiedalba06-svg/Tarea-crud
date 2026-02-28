<?php
require __DIR__ . '/includes/funciones.php';

if($_POST){
    insertar_usuario($_POST);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Agregar Usuario</title>
</head>
<body>

<a href="index.php">Inicio</a>

<form method="POST" id="formUsuario">

<input name="nombre" placeholder="Nombre" required>
<input name="apellido" placeholder="Apellido" required>
<input name="email" placeholder="Email" required>
<input name="telefono" placeholder="Teléfono">
<input name="direccion" placeholder="Dirección">
<input name="ciudad" placeholder="Ciudad">
<input name="pais" placeholder="País">
<input type="date" name="fecha">
<select name="genero">
<option>Masculino</option>
<option>Femenino</option>
</select>

<button>Guardar</button>
</form>

<script>
document.getElementById("formUsuario").addEventListener("submit", function(e){

let nombre = document.querySelector("[name='nombre']").value.trim();
let apellido = document.querySelector("[name='apellido']").value.trim();
let email = document.querySelector("[name='email']").value.trim();

if(nombre.length < 3){
alert("Nombre mínimo 3 caracteres");
e.preventDefault();
}

if(apellido.length < 3){
alert("Apellido mínimo 3 caracteres");
e.preventDefault();
}

let regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

if(!regex.test(email)){
alert("Email no válido");
e.preventDefault();
}

});
</script>

</body>
</html>