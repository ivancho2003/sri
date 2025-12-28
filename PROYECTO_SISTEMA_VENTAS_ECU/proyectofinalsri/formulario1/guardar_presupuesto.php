<?php
include 'conexion1.php';

$cliente_nombre = $_POST['cliente_nombre'];
$cliente_email = $_POST['cliente_email'];
$productos = $_POST['producto_nombre'];
$cantidades = $_POST['cantidad'];
$precios_unitarios = $_POST['precio_unitario'];

$total = 0;
foreach ($precios_unitarios as $index => $precio) {
    $total += $precio * $cantidades[$index];
}

$conexion = new mysqli($servidor, $nombre, $clave, $base);
$consulta = $conexion->prepare("INSERT INTO presupuestos (fecha, cliente_nombre, cliente_email, total) VALUES (CURDATE(), ?, ?, ?)");
$consulta->bind_param("ssd", $cliente_nombre, $cliente_email, $total);
$consulta->execute();
$presupuesto_id = $conexion->insert_id;

foreach ($productos as $index => $producto_nombre) {
    $cantidad = $cantidades[$index];
    $precio_unitario = $precios_unitarios[$index];
    
    $consulta_item = $conexion->prepare("INSERT INTO presupuesto_items (presupuesto_id, producto_nombre, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    $consulta_item->bind_param("isid", $presupuesto_id, $producto_nombre, $cantidad, $precio_unitario);
    $consulta_item->execute();
}

header("Location: ver_presupuestos.php?mensaje=Presupuesto creado correctamente");
?>
