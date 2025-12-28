<?php include_once "encabezado1.php" ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Estético Avanzado</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url('https://example.com/background.jpg');
            background-size: cover;
            background-position: center;
            color: #333;
        }
        .container {
            background-color: #ffffffcc;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            margin-top: 50px;
            animation: fadeIn 1s ease-in-out;
            overflow: hidden; /* Evita desbordes */
        }
        .form-group select, .form-group input {
            background-color: #ffffffcc;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            box-shadow: 0 0 10px rgba(50, 150, 250, 0.6);
            outline: none;
        }
        .input-group-text {
            background-color: #f7f9fa;
            border: none;
            border-radius: 8px 0 0 8px;
            color: #555;
        }
        .input-group-text i {
            color: #007bff;
        }
        .table-title {
            font-weight: bold;
            font-size: 1.25rem;
            color: #007bff;
            margin-bottom: 15px;
            text-align: center;
        }
        .table-wrapper {
            overflow-x: auto; /* Scroll horizontal en la tabla */
            white-space: nowrap;
        }
        .table-responsive {
            display: inline-block; /* Ajuste para el scroll horizontal */
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="table-title">Búsqueda de Ventas</div>
    <div class="row">
        <div class="col">
            <div class="table-wrapper">
                <table class="table table-striped table-bordered table-hover table-responsive">
                    <tr>
                        <td>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                </div>
                                <input type="date" class="form-control" id="buscarfecha" name="buscarfecha" onchange="fecha_registro()">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                </div>
                                <input type="text" class="form-control" id="dni" name="dni" placeholder="DNI" onchange="dni()">
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="scroll" id="paso1"></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
<script>
    function fecha_registro() {
        var mio = document.getElementById("buscarfecha").value;
        var mio2 = "FECHA_REGISTRO";
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            document.getElementById("paso1").innerHTML = this.responseText;
        }
        xmlhttp.open("GET", "registrabase/buscarventa2.php?buscarfecha=" + mio + "&columna=" + mio2, true);
        xmlhttp.send();    
    }

    function dni() {
        var mio = document.getElementById("dni").value;
        var mio2 = "DNI";
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.onreadystatechange = function() {
            document.getElementById("paso1").innerHTML = this.responseText;
        }
        xmlhttp.open("GET", "registrabase/buscarventa2.php?dni=" + mio + "&columna=" + mio2, true);
        xmlhttp.send();    
    }
</script>
</body>
</html>