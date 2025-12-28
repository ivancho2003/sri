<?php include_once "encabezado1.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Kardex de Productos 📦</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Arial', sans-serif;
        }
        .container {
            margin-top: 50px;
            background-color: #ffffffcc;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.8s ease-in-out;
        }
        h2 {
            font-weight: 700;
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
            text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: 600;
            color: #333;
        }
        .form-group select, .form-group input {
            border-radius: 8px;
            border: 1px solid #ced4da;
            padding: 10px;
            transition: transform 0.3s, box-shadow 0.3s;
            background-color: #ffffffcc;
        }
        .form-group select:focus, .form-group input:focus {
            border-color: #007bff;
            box-shadow: 0px 0px 8px rgba(0, 123, 255, 0.3);
            transform: scale(1.02);
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            font-weight: 600;
            padding: 10px 20px;
            transition: background-color 0.3s, transform 0.3s;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        table {
            border-radius: 8px;
            overflow: hidden;
        }
        .table thead {
            background-color: #007bff;
            color: #ffffff;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.1);
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .badge {
            padding: 0.5em 0.75em;
            border-radius: 5px;
        }
        .badge-entrada { background-color: #28a745; color: #ffffff; }
        .badge-salida { background-color: #dc3545; color: #ffffff; }
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-group i, h4 i {
            margin-right: 8px;
            color: #007bff;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Kardex de Productos 📦</h2>
    <form id="kardexForm" class="mb-3">
        <div class="form-group">
            <label><i class="fas fa-box"></i> Producto</label>
            <select name="producto_id" class="form-control" required>
                <?php
                include 'conexion1.php';
                $conexion = new mysqli($servidor, $nombre, $clave, $base);
                $productos = $conexion->query("SELECT * FROM productos");
                while ($producto = $productos->fetch_assoc()) {
                    echo "<option value='{$producto['id']}'>{$producto['nombre']}</option>";
                }
                ?>
            </select>
        </div>
        <div class="form-group">
            <label><i class="fas fa-exchange-alt"></i> Tipo de Movimiento</label>
            <select name="tipo_movimiento" class="form-control" required>
                <option value="entrada">Entrada</option>
                <option value="salida">Salida</option>
            </select>
        </div>
        <div class="form-group">
            <label><i class="fas fa-sort-amount-up"></i> Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-dollar-sign"></i> Costo Unitario</label>
            <input type="number" name="costo_unitario" class="form-control" step="0.01" required>
        </div>
        <button type="button" id="registrarMovimiento" class="btn btn-primary"><i class="fas fa-check-circle"></i> Registrar Movimiento</button>
    </form>

    <h4><i class="fas fa-history"></i> Historial de Movimientos</h4>
    <table class="table table-hover table-bordered">
        <thead>
            <tr>
                <th>Fecha 📅</th>
                <th>Producto 📦</th>
                <th>Tipo de Movimiento 🔄</th>
                <th>Cantidad 🔢</th>
                <th>Costo Unitario 💵</th>
                <th>Saldo 🧮</th>
                <th>Valor de Saldo 💰</th>
            </tr>
        </thead>
        <tbody id="movimientosList"></tbody>
    </table>
</div>

<script>
$(document).ready(function () {
    cargarMovimientos();

    $("#registrarMovimiento").click(function () {
        $.ajax({
            url: 'registrar_movimiento.php',
            type: 'POST',
            data: $("#kardexForm").serialize(),
            success: function(response) {
                alert(response);
                cargarMovimientos();
                $("#kardexForm")[0].reset();
            },
            error: function() {
                alert("Error al registrar el movimiento.");
            }
        });
    });
    
    function cargarMovimientos() {
        $.ajax({
            url: 'listar_movimientos.php',
            type: 'GET',
            success: function(data) {
                $('#movimientosList').html(data);
            }
        });
    }
});
</script>
</body>
</html>