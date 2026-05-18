<?php
include("conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$correo=trim($_POST['correo']);

$nueva=trim($_POST['nueva']);

$confirmar=trim($_POST['confirmar']);

if($nueva != $confirmar){

echo "<script>
alert('Las contraseñas no coinciden');
</script>";

}else{

$hash=password_hash($nueva,PASSWORD_DEFAULT);

$stmt=$conexion->prepare("UPDATE usuarios SET clave=? WHERE correo=?");

$stmt->bind_param("ss",$hash,$correo);

$stmt->execute();

echo "<script>
alert('Contraseña actualizada');
window.location='login.html';
</script>";
}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recuperar Contraseña</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:Arial,sans-serif;

background:
linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
url("img/img1.jfif");

background-size:cover;
background-position:center;

min-height:100vh;

display:flex;
justify-content:center;
align-items:center;
}

.contenedor{

background:white;

width:360px;

padding:30px;

border-radius:20px;

box-shadow:0px 0px 25px rgba(0,0,0,0.7);
}

.encabezado{

text-align:center;

margin-bottom:20px;
}

.logo{

width:75px;
}

.encabezado h2{

margin-top:10px;

color:#1b5e20;

font-size:24px;
}

.descripcion{

text-align:center;

font-size:15px;

margin-bottom:20px;

color:#555;
}

.grupo{

margin-bottom:16px;
}

.grupo label{

display:block;

font-size:15px;

font-weight:bold;

margin-bottom:6px;
}

.grupo input{

width:100%;

padding:11px;

border:1px solid #ccc;

border-radius:8px;

font-size:14px;

outline:none;
}

.grupo input:focus{

border:1px solid #1b5e20;
}

.mostrar{

margin-top:10px;

font-size:14px;
}

button{

width:100%;

padding:11px;

background:#1b5e20;

color:white;

border:none;

border-radius:8px;

font-size:16px;

cursor:pointer;

margin-top:15px;
}

button:hover{

background:#2e7d32;
}

.linea{

margin-top:20px;

margin-bottom:18px;

border:none;

height:1px;

background:#ccc;
}

.volver{

text-align:center;
}

.volver a{

text-decoration:none;

font-size:17px;

font-weight:bold;

color:#1b5e20;
}

.volver a:hover{

text-decoration:underline;
}

</style>

</head>

<body>

<div class="contenedor">

<div class="encabezado">

<img src="img/img2.png" class="logo">

<h2>
Recuperar Contraseña
</h2>

</div>

<p class="descripcion">
Ingrese su correo y nueva contraseña
</p>

<form method="POST" autocomplete="off">

<div class="grupo">

<label>
Correo Electrónico:
</label>

<input 
type="email"
name="correo"
autocomplete="off"
required>

</div>

<div class="grupo">

<label>
Nueva Contraseña:
</label>

<input 
type="password"
id="nueva"
name="nueva"
maxlength="8"
autocomplete="new-password"
required>

</div>

<div class="grupo">

<label>
Confirmar Contraseña:
</label>

<input 
type="password"
id="confirmar"
name="confirmar"
maxlength="8"
autocomplete="new-password"
required>

</div>

<div class="mostrar">

<input type="checkbox" onclick="mostrarPassword()">

Mostrar contraseña

</div>

<button type="submit">
Guardar Contraseña
</button>

<hr class="linea">

<div class="volver">

<a href="login.html">
🏠 Volver al Inicio
</a>

</div>

</form>

</div>

<script>

function mostrarPassword(){

var nueva=document.getElementById("nueva");

var confirmar=document.getElementById("confirmar");

if(nueva.type==="password"){

nueva.type="text";

confirmar.type="text";

}else{

nueva.type="password";

confirmar.type="password";
}
}

</script>

</body>
</html>