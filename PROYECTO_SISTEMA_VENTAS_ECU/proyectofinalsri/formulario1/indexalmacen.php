<?php include_once "encabezado1.php"; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Almacén 📦</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Estilos personalizados */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #c1dfc4 0%, #deecdd 100%);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            overflow: hidden;
            animation: fadeIn 1.5s ease-in-out;
        }

        #advanced-search-form {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            padding: 40px;
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: slideIn 1s ease-out;
        }

        #advanced-search-form h2 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
        }

        .form-group label {
            font-weight: 500;
            color: #34495e;
            display: flex;
            align-items: center;
        }

        .form-group label i {
            margin-right: 8px;
            color: #2980b9;
        }

        .btn {
            border-radius: 25px;
            padding: 10px 20px;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .btn-info {
            background-color: #3498db;
            color: #fff;
        }

        .btn-info:hover {
            background-color: #2980b9;
        }

        .btn-success {
            background-color: #27ae60;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #219150;
        }

        /* Animación para el popup */
        .modal-content {
            animation: bounceIn 0.7s ease;
            border-radius: 15px;
        }

        @keyframes bounceIn {
            0% { transform: scale(0.5); opacity: 0; }
            70% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(1); }
        }

        .modal-header {
            background-color: #3498db;
            color: #fff;
            text-align: center;
            font-size: 1.5em;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }

        .modal-title {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .modal-title i {
            color: #f1c40f;
        }
    </style>
</head>

<body>
    <div class="container" id="advanced-search-form">
        <h2>Registro Almacén</h2>
        <form id="mainForm">
            <div class="form-group">
                <label for="codigo"><i class="fas fa-barcode"></i> Código</label>
                <input type="text" class="form-control" placeholder="Ingrese el código" id="codigo" required>
            </div>
            <div class="form-group">
                <label for="nombre"><i class="fas fa-ruler-combined"></i> Medida</label>
                <select class="form-control" aria-label=".form-select-lg example" id="nombre" required>
                    <option value="">Seleccione una medida</option>
                    <option value="Unidad">Unidad</option>
                    <option value="Kilogramo">Kilogramo</option>
                    <option value="Litro">Litro</option>
                </select>
            </div>
            <div class="form-group">
                <label for="stock"><i class="fas fa-boxes"></i> Stock</label>
                <input type="text" class="form-control" placeholder="Cantidad en stock" id="stock" required>
            </div>
            <div class="form-group">
                <label for="descripcion"><i class="fas fa-clipboard"></i> Nombre bien inmueble/mueble</label>
                <input type="text" class="form-control" placeholder="Descripción" id="descripcion" required>
            </div>
            <button type="submit" class="btn btn-info btn-lg btn-responsive" id="boton1">
                <span class="glyphicon glyphicon-save"></span> Registrar
            </button>
            <button type="button" class="btn btn-success" data-toggle="modal" data-target="#popupForm">Abrir Formulario Popup</button>
        </form>
    </div>

    <!-- Modal para el formulario popup con validación -->
    <div class="modal fade" id="popupForm" tabindex="-1" role="dialog" aria-labelledby="popupFormLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="popupFormLabel"><i class="fas fa-edit"></i> Formulario Adicional 📝</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="extraForm">
                        <div class="form-group">
                            <label for="extraField1"><i class="fas fa-key"></i> Código</label>
                            <input type="text" class="form-control" id="extraField1" placeholder="Ingrese dato" required>
                        </div>
                        <div class="form-group">
                            <label for="extraField2"><i class="fas fa-warehouse"></i> Bienes</label>
                            <input type="text" class="form-control" id="extraField2" placeholder="Ingrese otro dato" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts de jQuery y Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#mainForm').submit(function (event) {
                event.preventDefault();

                // Verificar si los campos están vacíos
                if ($("#codigo").val() === "" || $("#nombre").val() === "" || $("#stock").val() === "" || $("#descripcion").val() === "") {
                    alert("Por favor, completa todos los campos.");
                    return;
                }

                var formData = {
                    codigo: $("#codigo").val(),
                    nombre: $("#nombre").val(),
                    stock: $("#stock").val(),
                    descripcion: $("#descripcion").val(),
                };

                $.ajax({
                    type: "POST",
                    url: "registrabase/registro_almacen.php",
                    data: formData,
                    success: function (data) {
                        $("#codigo, #nombre, #stock, #descripcion").val("");
                        alert("Registro exitoso!");
                    }
                });
            });

            // Manejador para el formulario popup
            $('#extraForm').submit(function (event) {
                event.preventDefault();
                
                // Validación de campos vacíos
                if ($("#extraField1").val() === "" || $("#extraField2").val() === "") {
                    alert("Por favor, completa todos los campos del formulario adicional.");
                    return;
                }

                var extraData2 = {
                    field1: $("#extraField1").val(),
                    field2: $("#extraField2").val(),
                };

                $.ajax({
                    type: "POST",
                    url: "registrabase/registro_codalmacen.php",
                    data: extraData2,
                    success: function (data) {
                        $("#extraField1, #extraField2").val("");
                        alert("Datos del formulario guardados!");
                        $('#popupForm').modal('hide');
                    }
                });
            });

            // Evento para autocompletar el campo de descripción
            $('#codigo').blur(function () {
                var formData = { codigo: $("#codigo").val() };
                $.ajax({
                    type: "POST",
                    url: "registrabase/buscacoalmacen.php",
                    data: formData,
                    dataType: "json",
                    success: function (data) {
                        $("#descripcion").val(data.a);
                    }
                });
            });
        });
    </script>
</body>
</html>