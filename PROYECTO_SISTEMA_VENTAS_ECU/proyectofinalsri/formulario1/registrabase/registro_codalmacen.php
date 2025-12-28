<?php


include'conexion1.php';

date_default_timezone_set("America/Lima"); 



$conectar = mysqli_connect($servidor,$nombre,$clave,$base);


if(!empty($_POST["field1"])){
	$codigo=$_POST["field1"];}else{$codigo=null;}

if(!empty($_POST["field2"])){
    $producto=$_POST["field2"];}else{$producto=null;}




$id=0;
$fecha=date("Y-m-d");  
$hora=date("H:i:s");  



$insertar = "INSERT INTO cod_almacen VALUES('$id','$fecha','$hora','$codigo','$producto')";
$query2 = mysqli_query($conectar,$insertar);

