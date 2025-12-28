<?php include_once "encabezado1.php" ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Almacén 📦</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        /* Fondo con gradiente */
        body {
            font-family: 'Poppins', sans-serif;
            background-image: linear-gradient(to right, #ffecd2, #fcb69f);
            background-size: cover;
            background-attachment: fixed;
            color: #333;
        }
        /* Contenedor principal */
        .container {
            background-color: #ffffffcc;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            margin-top: 50px;
            animation: fadeIn 1s ease-in-out;
            backdrop-filter: blur(5px);
        }
        /* Campos de entrada con transparencia */
        .form-control, .input-group-text {
            background-color: #ffffffcc;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            box-shadow: 0 0 10px rgba(50, 150, 250, 0.5);
            transform: scale(1.02);
            outline: none;
        }
        .input-group-text i {
            color: #007bff;
        }
        /* Título */
        .table-title {
            font-weight: bold;
            font-size: 1.5rem;
            color: #007bff;
            text-align: center;
            margin-bottom: 20px;
        }
        /* Estilos de la tabla */
        .table {
            background-color: #ffffffcc;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
        }
        .table thead {
            background-color: #007bff;
            color: white;
            text-align: center;
        }
        .table tbody tr:hover {
            background-color: #e3f2fd;
            transition: background-color 0.3s;
        }
        .table td, .table th {
            text-align: center;
            padding: 10px;
        }
        /* Scroll horizontal para la tabla */
        .scroll {
            overflow-x: auto;
        }
        /* Animación de entrada */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="table-title"><i class="fas fa-warehouse"></i> Consulta de Almacén 📦</h2>
    <div class="row">
        <div class="col">
            <!-- Campo para buscar por fecha -->
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                </div>
                <input type="date" class="form-control" id="buscarfecha" name="buscarfecha" onchange="fecha_registro()" placeholder="Fecha">
            </div>
            <!-- Campo para buscar por código -->
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text"><i class="fas fa-barcode"></i></span>
                </div>
                <input type="text" class="form-control" id="codigo" name="codigo" placeholder="Código" onchange="buscar_codigo()">
            </div>
                    <div class="scroll" id="paso1"></div>
                        <!-- Aquí se mostrarán los resultados -->
  
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script>
    function fecha_registro() {
        var fecha = document.getElementById("buscarfecha").value;
        var columna = "FECHA_REGISTRO";
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            document.getElementById("paso1").innerHTML = this.responseText;
        }
        xmlhttp.open("GET", "registrabase/buscaralmacen2.php?buscarfecha=" + fecha + "&columna=" + columna, true);
        xmlhttp.send();    
    }

    function buscar_codigo() {
        var codigo = document.getElementById("codigo").value;
        var columna = "CODIGO";
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            document.getElementById("paso1").innerHTML = this.responseText;
        }
        xmlhttp.open("GET", "registrabase/buscaralmacen2.php?codigo=" + codigo + "&columna=" + columna, true);
        xmlhttp.send();    
    }
</script>
</body>
</html>
