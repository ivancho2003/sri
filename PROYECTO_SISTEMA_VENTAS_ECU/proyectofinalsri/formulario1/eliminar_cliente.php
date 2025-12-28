<?php
include 'conexion1.php';

// Verificar si se recibió el ID del cliente
if (!isset($_GET['id'])) {
    die("Error: ID de cliente no proporcionado.");
}

$id = $_GET['id'];

// Preparar la consulta de eliminación
$conexion = new mysqli($servidor, $nombre, $clave, $base);
$consulta = $conexion->prepare("DELETE FROM clientes WHERE id = ?");
$consulta->bind_param("i", $id);

// Ejecutar la consulta y verificar si fue exitosa
if ($consulta->execute()) {
    // Redirigir a la página principal con un mensaje de éxito
    header("Location: clipro.php?mensaje=Cliente eliminado correctamente");
} else {
    echo "Error al eliminar cliente: " . $conexion->error;
}
?>