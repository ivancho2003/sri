<?php
include 'conexion1.php';

// Verificar si se recibió el ID del proveedor
if (!isset($_GET['id'])) {
    die("Error: ID de proveedor no proporcionado.");
}

$id = $_GET['id'];

// Preparar la consulta de eliminación
$conexion = new mysqli($servidor, $nombre, $clave, $base);
$consulta = $conexion->prepare("DELETE FROM proveedores WHERE id = ?");
$consulta->bind_param("i", $id);

// Ejecutar la consulta y verificar si fue exitosa
if ($consulta->execute()) {
    // Redirigir a la página principal con un mensaje de éxito
    header("Location: clipro.php?mensaje=Proveedor eliminado correctamente");
} else {
    echo "Error al eliminar proveedor: " . $conexion->error;
}
?>