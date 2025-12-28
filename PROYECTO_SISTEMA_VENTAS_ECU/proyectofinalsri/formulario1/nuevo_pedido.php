
<?php include_once "encabezado1.php"; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Cotización/Pedido</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet"> <!-- Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* General Styles */
        body {
            background-color: #e9ecef;
            font-family: 'Roboto', sans-serif;
            color: #343a40;
        }
        .container {
            max-width: 800px;
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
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
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        h2 .fas {
            color: #004085;
        }

        /* Form Styles */
        .form-group label {
            font-weight: 500;
            color: #495057;
            font-size: 16px;
            margin-bottom: 5px;
        }
        .form-control {
            border: 1.5px solid #ced4da;
            border-radius: 8px;
            padding: 12px;
            font-size: 15px;
            color: #495057;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #004085;
            box-shadow: 0px 0px 8px rgba(0, 64, 133, 0.2);
            outline: none;
        }

        /* Product Section Styles */
        .producto {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 15px;
        }
        .producto input {
            flex: 1;
        }

        /* Button Styles */
        .btn-custom {
            background-color: #004085;
            color: #fff;
            border: none;
            padding: 12px 25px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 8px;
            transition: background-color 0.3s, transform 0.3s;
            box-shadow: 0px 4px 10px rgba(0, 64, 133, 0.2);
        }
        .btn-custom:hover {
            background-color: #002752;
            transform: translateY(-2px);
        }
        .btn-add, .btn-delete {
            background-color: #28a745;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.3s;
            box-shadow: 0px 4px 10px rgba(40, 167, 69, 0.2);
        }
        .btn-add:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
        .btn-delete {
            background-color: #dc3545;
            box-shadow: 0px 4px 10px rgba(220, 53, 69, 0.2);
        }
        .btn-delete:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-file-invoice-dollar"></i> Generar Nueva Cotización/Pedido</h2>
        <form action="guardar_pedido.php" method="post" id="pedidoForm">
            <div class="form-group">
                <label for="cliente_nombre"><i class="fas fa-user"></i> Nombre del Cliente:</label>
                <input type="text" id="cliente_nombre" name="cliente_nombre" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="cliente_email"><i class="fas fa-envelope"></i> Email del Cliente:</label>
                <input type="email" id="cliente_email" name="cliente_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="cliente_direccion"><i class="fas fa-map-marker-alt"></i> Dirección:</label>
                <input type="text" id="cliente_direccion" name="cliente_direccion" class="form-control" required>
            </div>
            <h3><i class="fas fa-box-open"></i> Productos</h3>
            <div id="productosContainer">
                <div class="producto">
                    <input type="text" name="producto_nombre[]" class="form-control" placeholder="Nombre del Producto" required>
                    <input type="number" name="cantidad[]" class="form-control" placeholder="Cantidad" required min="1">
                    <input type="number" name="precio_unitario[]" class="form-control" placeholder="Precio Unitario" required min="0" step="0.01">
                    <button type="button" class="btn-delete" onclick="eliminarProducto(this)"><i class="fas fa-trash"></i></button>
                </div>
            </div>
            <div class="form-group mt-4">
                <button type="button" class="btn-add" onclick="agregarProducto()"><i class="fas fa-plus-circle"></i> Agregar Producto</button>
            </div>
            <div class="form-group text-center mt-5">
                <button type="submit" class="btn-custom"><i class="fas fa-save"></i> Guardar Pedido</button>
            </div>
        </form>
    </div>

    <script>
        function agregarProducto() {
            const container = document.getElementById('productosContainer');
            const productoDiv = document.createElement('div');
            productoDiv.classList.add('producto');
            productoDiv.innerHTML = `
                <input type="text" name="producto_nombre[]" class="form-control" placeholder="Nombre del Producto" required>
                <input type="number" name="cantidad[]" class="form-control" placeholder="Cantidad" required min="1">
                <input type="number" name="precio_unitario[]" class="form-control" placeholder="Precio Unitario" required min="0" step="0.01">
                <button type="button" class="btn-delete" onclick="eliminarProducto(this)"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(productoDiv);
        }

        function eliminarProducto(button) {
            button.parentElement.remove();
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>