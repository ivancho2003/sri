<?php
include 'conexion1.php';

if (!isset($_GET['id'])) {
    die("Error: ID de presupuesto no proporcionado.");
}

$id = $_GET['id'];

$conexion = new mysqli($servidor, $nombre, $clave, $base);
$presupuesto = $conexion->query("SELECT * FROM presupuestos WHERE id = $id")->fetch_assoc();

$consulta_pedido = $conexion->prepare("INSERT INTO pedidospre (presupuesto_id, fecha, total) VALUES (?, CURDATE(), ?)");
$consulta_pedido->bind_param("id", $id, $presupuesto['total']);
$consulta_pedido->execute();

header("Location: ver_presupuestos.php?mensaje=Presupuesto convertido a pedido correctamente");
?>