<?php
session_start();

include("conexion.php");

if(!isset($_SESSION['id'])){

header("Location: login.html");

exit();

}

$mensaje="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$id=$_SESSION['id'];

$actual=trim($_POST['actual']);

$nueva=trim($_POST['nueva']);

$confirmar=trim($_POST['confirmar']);

if(empty($actual) || empty($nueva) || empty($confirmar)){

$mensaje="Todos los campos son obligatorios";

}else if($nueva != $confirmar){

$mensaje="Las nuevas contraseñas no coinciden";

}else{

$stmt=$conexion->prepare("SELECT clave FROM usuarios WHERE id=?");

$stmt->bind_param("i",$id);

$stmt->execute();

$resultado=$stmt->get_result();

$user=$resultado->fetch_assoc();

if(password_verify($actual,$user['clave'])){

$nuevaHash=password_hash($nueva,PASSWORD_DEFAULT);

$update=$conexion->prepare("UPDATE usuarios SET clave=? WHERE id=?");

$update->bind_param("si",$nuevaHash,$id);

$update->execute();

echo "<script>
alert('Contraseña actualizada correctamente');
window.location='perfil.php';
</script>";

exit();

}else{

$mensaje="La contraseña actual es incorrecta";
}
}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cambiar Contraseña</title>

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

width:500px;

padding:40px;

border-radius:20px;

box-shadow:0px 0px 25px rgba(0,0,0,0.7);
}

.logo{

width:100px;

display:block;

margin:auto;
}

h2{

text-align:center;

margin-top:15px;

margin-bottom:25px;

color:#1b5e20;

font-size:30px;
}

.grupo{

margin-bottom:20px;
}

.grupo label{

display:block;

font-size:18px;

font-weight:bold;

margin-bottom:8px;
}

.grupo input{

width:100%;

padding:14px;

border:1px solid #ccc;

border-radius:8px;

font-size:16px;

outline:none;
}

.grupo input:focus{

border:1px solid #1b5e20;
}

button{

width:100%;

padding:14px;

background:#1b5e20;

color:white;

border:none;

border-radius:8px;

font-size:18px;

cursor:pointer;

margin-top:10px;
}

button:hover{

background:#2e7d32;
}

.mensaje{

text-align:center;

color:red;

font-size:18px;

margin-bottom:20px;
}

.volver{

text-align:center;

margin-top:25px;
}

.volver a{

text-decoration:none;

font-size:20px;

font-weight:bold;

color:#1b5e20;
}

</style>

</head>

<body>

<div class="contenedor">

<img src="img/img2.png" class="logo">

<h2>
Cambiar Contraseña
</h2>

<?php
if($mensaje!=""){
echo "<div class='mensaje'>$mensaje</div>";
}
?>

<form method="POST" autocomplete="off">

<div class="grupo">

<label>
Contraseña Actual
</label>

<input 
type="password"
name="actual"
maxlength="8"
required>

</div>

<div class="grupo">

<label>
Nueva Contraseña
</label>

<input 
type="password"
name="nueva"
maxlength="8"
required>

</div>

<div class="grupo">

<label>
Confirmar Nueva Contraseña
</label>

<input 
type="password"
name="confirmar"
maxlength="8"
required>

</div>

<button type="submit">
Actualizar Contraseña
</button>

<div class="volver">

<a href="perfil.php">
Volver al Perfil
</a>

</div>

</form>

</div>

</body>
</html>