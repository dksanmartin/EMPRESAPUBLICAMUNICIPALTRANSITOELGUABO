<?php
session_start();

include("conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$correo=trim($_POST['correo']);

$clave=trim($_POST['clave']);

$stmt=$conexion->prepare("SELECT * FROM usuarios WHERE correo=?");

$stmt->bind_param("s",$correo);

$stmt->execute();

$res=$stmt->get_result();

if($res->num_rows>0){

$user=$res->fetch_assoc();

if(password_verify($clave,$user['clave'])){

$_SESSION['id']=$user['id'];

$_SESSION['nombre']=$user['nombre'];

header("Location: principal.php");

exit();

}else{

echo "<script>

if(confirm('Contraseña incorrecta. ¿Olvidaste tu contraseña?')){

window.location='recuperar.php';

}else{

window.location='login.html';

}

</script>";

}

}else{

echo "<script>

alert('Usuario no existe');

window.location='login.html';

</script>";

}

}else{

header("Location: login.html");

exit();

}
?>