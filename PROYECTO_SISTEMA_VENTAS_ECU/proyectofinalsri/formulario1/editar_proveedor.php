<?php 
include 'conexion1.php';

// Verificar si se recibió el ID del proveedor
if (!isset($_GET['id'])) {
    die("Error: ID de proveedor no proporcionado.");
}

$id = $_GET['id'];

// Obtener los datos del proveedor a partir del ID
$conexion = new mysqli($servidor, $nombre, $clave, $base);
$consulta = $conexion->prepare("SELECT * FROM proveedores WHERE id = ?");
$consulta->bind_param("i", $id);
$consulta->execute();
$resultado = $consulta->get_result();
$proveedor = $resultado->fetch_assoc();

if (!$proveedor) {
    die("Error: Proveedor no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proveedor</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Estilos Generales */
        body {
            background-color: #f8f9fc;
            font-family: 'Roboto', sans-serif;
            color: #495057;
        }
        .container {
            max-width: 600px;
            background-color: #ffffff;
            padding: 40px;
            margin-top: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            color: #007bff;
            font-weight: 700;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 24px;
        }
        h2 i {
            color: #007bff;
        }
        
        /* Estilos de Campos del Formulario */
        .form-group label {
            font-weight: 500;
            color: #333;
            font-size: 15px;
            margin-bottom: 8px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .form-control {
            border: 1.5px solid #dee2e6;
            border-radius: 10px;
            padding: 10px 15px;
            font-size: 15px;
            color: #495057;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0px 0px 10px rgba(0, 123, 255, 0.2);
            outline: none;
        }

        /* Botón Personalizado */
        .btn-custom {
            background-color: #007bff;
            color: #fff;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 10px;
            border: none;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-custom:hover {
            background-color: #0056b3;
            box-shadow: 0px 5px 15px rgba(0, 91, 187, 0.4);
            transform: translateY(-2px);
        }
        
        /* Efecto de Onda en el Botón */
        .btn-custom:active::after {
            content: "";
            position: absolute;
            width: 300%;
            height: 300%;
            background: rgba(255, 255, 255, 0.3);
            top: 50%;
            left: 50%;
            border-radius: 50%;
            transform: translate(-50%, -50%) scale(0);
            animation: wave 0.6s linear;
        }
        @keyframes wave {
            from { transform: translate(-50%, -50%) scale(0); }
            to { transform: translate(-50%, -50%) scale(1); opacity: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-edit"></i> Editar Proveedor</h2>
        <form action="actualizar_proveedor.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $proveedor['id']; ?>">
            <div class="form-group">
                <label for="nombre"><i class="fas fa-user"></i> Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" value="<?php echo $proveedor['nombre']; ?>" required>
            </div>
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo $proveedor['email']; ?>" required>
            </div>
            <div class="form-group">
                <label for="telefono"><i class="fas fa-phone"></i> Teléfono</label>
                <input type="text" name="telefono" id="telefono" class="form-control" value="<?php echo $proveedor['telefono']; ?>">
            </div>
            <div class="form-group">
                <label for="empresa"><i class="fas fa-building"></i> Empresa</label>
                <input type="text" name="empresa" id="empresa" class="form-control" value="<?php echo $proveedor['empresa']; ?>">
            </div>
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-custom"><i class="fas fa-save"></i> Guardar Cambios</button>
            </div>
        </form>
    </div>
</body>
</html>