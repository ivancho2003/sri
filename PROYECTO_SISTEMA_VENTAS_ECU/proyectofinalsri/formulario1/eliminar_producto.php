<?php
include 'conexion1.php'; // Conexión a la base de datos
$conexion = new mysqli($servidor, $nombre, $clave, $base);

// Verificar si se ha proporcionado un ID de producto
if (!isset($_GET['id'])) {
    echo "<script>alert('ID de producto no proporcionado.'); window.location.href='listar_productos.php';</script>";
    exit();
}

$id = $_GET['id'];

// Eliminar el producto de la base de datos
$sql = "DELETE FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>alert('Producto eliminado exitosamente.'); window.location.href='listar_productos.php';</script>";
} else {
    echo "<script>alert('Error al eliminar el producto.'); window.location.href='listar_productos.php';</script>";
}

// Cerrar la conexión
$stmt->close();
$conexion->close();
?>