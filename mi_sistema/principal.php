<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Empresa Pública Municipal</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:Arial,sans-serif;

background:#e8f5e9;
}

/* ENCABEZADO */

.encabezado{

background:white;

padding:25px 50px;

display:flex;

align-items:center;

box-shadow:0px 2px 10px rgba(0,0,0,0.1);
}

.logo{

width:70px;

margin-right:20px;
}

.encabezado h1{

color:#1b5e20;

font-size:28px;
}

/* CONTENIDO */

.contenido{

width:85%;

margin:40px auto;
}

/* TEXTO */

.texto{

background:#ffffff;

border-left:8px solid #1b5e20;

padding:40px;

border-radius:20px;

box-shadow:0px 0px 15px rgba(0,0,0,0.1);

font-size:21px;

line-height:1.9;

color:#333;

margin-bottom:50px;
}

/* GALERIA */

.galeria{

display:grid;

grid-template-columns:repeat(4,1fr);

gap:25px;
}

.galeria img{

width:100%;

height:180px;

object-fit:cover;

border-radius:15px;

box-shadow:0px 0px 10px rgba(0,0,0,0.2);

cursor:pointer;

transition:0.3s;
}

.galeria img:hover{

transform:scale(1.05);
}

/* MODAL */

.modal{

display:none;

position:fixed;

z-index:9999;

left:0;
top:0;

width:100%;
height:100%;

background:rgba(0,0,0,0.9);

justify-content:center;

align-items:center;

flex-direction:column;
}

.modal img{

max-width:80%;

max-height:80%;

border-radius:15px;
}

/* BOTON X */

.cerrar{

position:absolute;

top:20px;

right:40px;

font-size:60px;

color:white;

font-weight:bold;

cursor:pointer;
}

/* NOTIFICACIONES */

.notificaciones{

position:fixed;

top:20px;

right:20px;

z-index:1000;
}

.notificaciones button{

background:#0d47a1;

color:white;

padding:12px 25px;

border:none;

border-radius:10px;

font-size:18px;

cursor:pointer;
}

/* INFORMACION */

.info{

background:#ffffff;

border-left:8px solid #0d47a1;

padding:40px;

border-radius:20px;

box-shadow:0px 0px 15px rgba(0,0,0,0.1);

margin-top:60px;

text-align:center;
}

.info h2{

color:#1b5e20;

font-size:32px;

margin-bottom:25px;
}

.info p{

font-size:22px;

line-height:1.8;

color:#333;

margin-bottom:30px;
}

.fotoInfo{

width:100%;

max-width:450px;

border-radius:20px;

box-shadow:0px 0px 15px rgba(0,0,0,0.2);

cursor:pointer;
}

/* VIDEO */

.videoInfo{

width:100%;

max-width:450px;

border-radius:20px;

box-shadow:0px 0px 15px rgba(0,0,0,0.2);
}

/* BOTON */

.boton{

text-align:center;

margin-top:50px;

margin-bottom:50px;
}

.boton a{

background:#1b5e20;

color:white;

padding:15px 35px;

text-decoration:none;

border-radius:10px;

font-size:20px;
}

/* MODAL */

.modal{

display:none;

position:fixed;

z-index:9999;

left:0;
top:0;

width:100%;
height:100%;

background:rgba(0,0,0,0.9);

justify-content:center;

align-items:center;
}

.modal img{

max-width:80%;

max-height:80%;
}

</style>

</head>

<body>

<!-- NOTIFICACIONES -->

<div class="notificaciones" id="notificaciones">

<button onclick="cambiarNotificacion()" id="btnNoti">

🔔 Activar Notificaciones

</button>

</div>

<!-- ENCABEZADO -->

<div class="encabezado">

<img src="img/img2.png" class="logo">

<h1>
Empresa Pública Municipal de Tránsito de El Guabo
</h1>

</div>

<!-- CONTENIDO -->

<div class="contenido">

<!-- TEXTO -->

<div class="texto">

La Empresa Pública Municipal de Tránsito de El Guabo continúa trabajando por el bienestar de nuestros espacios y el cuidado del entorno. 🌿🚧

<br><br>

En esta ocasión, se realizó el mantenimiento de las áreas verdes de nuestras instalaciones, con el objetivo de conservar espacios limpios, ordenados y seguros tanto para nuestros colaboradores como para la ciudadanía que diariamente visita nuestra institución. 🌱✨

<br><br>

Estas acciones contribuyen significativamente al cuidado del medio ambiente, ya que permiten mejorar la calidad del aire, prevenir la proliferación de plagas y fortalecer una imagen institucional responsable y comprometida con la sostenibilidad. 🍃💚

<br><br>

Seguimos trabajando con responsabilidad y compromiso por un El Guabo más limpio, organizado y amigable con el medio ambiente. 🌎🙌

</div>

<!-- GALERIA -->

<div class="galeria">

<img src="img/foto1.jpg" onclick="abrir(this.src)">
<img src="img/foto2.jpg" onclick="abrir(this.src)">
<img src="img/foto3.jpg" onclick="abrir(this.src)">
<img src="img/foto4.jpg" onclick="abrir(this.src)">

<img src="img/foto5.jpg" onclick="abrir(this.src)">
<img src="img/foto6.jpg" onclick="abrir(this.src)">
<img src="img/foto7.jpg" onclick="abrir(this.src)">
<img src="img/foto8.jpg" onclick="abrir(this.src)">

</div>

<!-- INFORMACION -->

<div class="info">

<h2>
🚗 Información de Matriculación Vehicular
</h2>

<p>

La Empresa Pública Municipal de Tránsito de El Guabo informa que los vehículos con dígitos terminados en 1, 2, 3 y 4 podrán realizar su proceso de matriculación y revisión técnica vehicular SIN RECARGO por calendarización hasta el 30 de junio. ✅

<br><br>

⏳ Aprovecha este beneficio y ponte al día con tus obligaciones vehiculares de manera oportuna.

<br><br>

📍 Acércate a nuestras instalaciones y realiza tu trámite con normalidad.

</p>

<img 
src="img/matricula.jpg" 
class="fotoInfo"
onclick="abrir(this.src)">

</div>

<!-- VIDEO -->

<div class="info">

<h2>
🚸 Seguridad Vial y Señalización
</h2>

<p>

La Empresa Pública Municipal de Tránsito de El Guabo, liderada por el Abg. William Valle Chávez, reafirma su compromiso con la seguridad vial y el bienestar de la Unidad Educativa Oscar Efrén Reyes.

<br><br>

Gracias al valioso apoyo del alcalde, Mgs. Hitler Álvarez, se han coordinado importantes trabajos de señalización horizontal y vertical en los alrededores de la institución.

<br><br>

Estas acciones reflejan el trabajo conjunto entre las autoridades y la ciudadanía para construir un cantón más seguro y ordenado. 🚸🚦

</p>

<video class="videoInfo" controls>

<source src="video/video1.mp4" type="video/mp4">

</video>

</div>

<!-- BOTON -->

<div class="boton">

<a href="logout.php">
Cerrar Sesión
</a>

</div>

</div>

<!-- MODAL -->

<div id="modal" class="modal">

<span class="cerrar" onclick="cerrar()">
&times;
</span>

<img id="imagenGrande">

</div>

<script>

function abrir(src){

document.getElementById("modal").style.display="flex";

document.getElementById("imagenGrande").src=src;

document.getElementById("notificaciones").style.display="none";
}

function cerrar(){

document.getElementById("modal").style.display="none";

document.getElementById("notificaciones").style.display="block";
}

let activa=false;

function cambiarNotificacion(){

let boton=document.getElementById("btnNoti");

if(activa==false){

boton.innerHTML="🔕 Desactivar Notificaciones";

boton.style.background="#c62828";

activa=true;

}else{

boton.innerHTML="🔔 Activar Notificaciones";

boton.style.background="#0d47a1";

activa=false;
}
}

</script>

</body>
</html>