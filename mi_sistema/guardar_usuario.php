<?php
session_start();

include("conexion.php");

if($_SERVER["REQUEST_METHOD"]=="POST"){

$nombre=$_POST['nombre'];

$apellidos=$_POST['apellidos'];

$correo=$_POST['correo'];

$clave=password_hash($_POST['clave'],PASSWORD_DEFAULT);

$stmt=$conexion->prepare("SELECT id FROM usuarios WHERE correo=?");

$stmt->bind_param("s",$correo);

$stmt->execute();

$stmt->store_result();

if($stmt->num_rows>0){

echo "<script>
alert('Correo ya registrado');
window.location='index.html';
</script>";

}else{

$stmt=$conexion->prepare("INSERT INTO usuarios(nombre,apellidos,correo,clave) VALUES(?,?,?,?)");

$stmt->bind_param("ssss",$nombre,$apellidos,$correo,$clave);

$stmt->execute();

$_SESSION['id']=$conexion->insert_id;

$_SESSION['nombre']=$nombre;

header("Location: principal.php");

exit();

}

}else{

header("Location: index.html");
exit();

}
?>