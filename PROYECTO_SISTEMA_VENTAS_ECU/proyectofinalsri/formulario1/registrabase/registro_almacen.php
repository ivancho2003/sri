<?php


include'conexion1.php';

date_default_timezone_set("America/Lima"); 



$conectar = mysqli_connect($servidor,$nombre,$clave,$base);


if(!empty($_POST["codigo"])){
	$codigo=$_POST["codigo"];}else{$codigo=null;}

if(!empty($_POST["nombre"])){
    $nombre=$_POST["nombre"];}else{$nombre=null;}

if(!empty($_POST["stock"])){
   $stock=$_POST["stock"];}else{$stock=null;}

if(!empty($_POST["descripcion"])){
    $descripcion=$_POST["descripcion"];}else{$descripcion=null;}




$id=0;
$fecha=date("Y-m-d");  
$hora=date("H:i:s");  



$insertar = "INSERT INTO almacen VALUES('$id','$fecha','$hora','$codigo','$nombre','$stock','$descripcion')";
$query2 = mysqli_query($conectar,$insertar);

