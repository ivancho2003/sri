<?php
include 'conexion1.php';

// Verificar si se recibieron los datos necesarios
if (!isset($_POST['id'], $_POST['nombre'], $_POST['email'])) {
    die("Error: Datos incompletos.");
}

// Recibir datos del formulario
$id = $_POST['id'];
$nombre1 = $_POST['nombre'];
$email = $_POST['email'];
$telefono = $_POST['telefono'];
$empresa = $_POST['empresa'];

// Preparar la consulta de actualización
$conexion = new mysqli($servidor, $nombre, $clave, $base);
$consulta = $conexion->prepare("UPDATE proveedores SET nombre = ?, email = ?, telefono = ?, empresa = ? WHERE id = ?");
$consulta->bind_param("ssssi", $nombre1, $email, $telefono, $empresa, $id);

// Ejecutar la consulta y verificar si fue exitosa
if ($consulta->execute()) {
    // Redirigir a la página principal con un mensaje de éxito
    header("Location: clipro.php?mensaje=Proveedor actualizado correctamente");
} else {
    echo "Error al actualizar proveedor: " . $conexion->error;
}
?>