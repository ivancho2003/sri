<?php 
include_once "encabezado1.php"; 
include 'conexion1.php'; 

// Verificar que se recibió el ID del pedido
if (!isset($_GET['id'])) {
    die("Error: ID de pedido no proporcionado.");
}

$id = $_GET['id'];

// Obtener el pedido y los detalles de los productos
$conexion = new mysqli($servidor, $nombre, $clave, $base);
$pedido = $conexion->query("SELECT p.id, p.fecha, p.total, pr.cliente_nombre 
                            FROM pedidospre p 
                            JOIN presupuestos pr ON p.presupuesto_id = pr.id 
                            WHERE p.id = $id");

// Verificar si la consulta de pedido fue exitosa
if (!$pedido) {
    die("Error en la consulta de pedido: " . $conexion->error);
}

$pedido = $pedido->fetch_assoc();

$productos = $conexion->query("SELECT pi.producto_nombre, pi.cantidad, pi.precio_unitario 
                               FROM presupuesto_items pi 
                               JOIN presupuestos pr ON pi.presupuesto_id = pr.id 
                               JOIN pedidospre p ON p.presupuesto_id = pr.id 
                               WHERE p.id = $id");

// Verificar si la consulta de productos fue exitosa
if (!$productos) {
    die("Error en la consulta de productos: " . $conexion->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles del Pedido</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Roboto', sans-serif;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin-top: 50px;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            color: #004085;
            font-weight: 700;
            font-size: 28px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        h2 .fas {
            color: #004085;
        }
        p {
            font-size: 16px;
            margin-bottom: 8px;
        }
        .table thead th {
            background-color: #004085;
            color: #fff;
            font-weight: 600;
            text-align: center;
        }
        .table tbody tr:hover {
            background-color: #e9f5ff;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .btn-custom {
            background-color: #17a2b8;
            color: white;
            transition: 0.3s;
            box-shadow: 0px 4px 10px rgba(23, 162, 184, 0.2);
        }
        .btn-custom:hover {
            background-color: #138496;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-clipboard-list"></i> Detalles del Pedido #<?php echo $pedido['id']; ?></h2>
        <p><strong><i class="fas fa-user"></i> Cliente:</strong> <?php echo $pedido['cliente_nombre']; ?></p>
        <p><strong><i class="fas fa-calendar-alt"></i> Fecha:</strong> <?php echo $pedido['fecha']; ?></p>
        <p><strong><i class="fas fa-dollar-sign"></i> Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>

        <h4><i class="fas fa-box-open"></i> Productos en el Pedido</h4>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($producto = $productos->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $producto['producto_nombre']; ?></td>
                        <td><?php echo $producto['cantidad']; ?></td>
                        <td>$<?php echo number_format($producto['precio_unitario'], 2); ?></td>
                        <td>$<?php echo number_format($producto['cantidad'] * $producto['precio_unitario'], 2); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>