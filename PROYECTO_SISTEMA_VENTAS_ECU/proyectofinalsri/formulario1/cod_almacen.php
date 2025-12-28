<?php include_once "encabezado1.php"; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <title>Registro de Bienes</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        
        /* Fondo de la página con imagen y gradiente */

       

        /* Contenedor principal con fondo semitransparente y animación */
        .container {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1s ease-in-out, slideIn 0.8s ease-in-out;
            animation-delay: 0.3s;
        }

        /* Título con icono emoji y animación */
        h2 {
            font-size: 28px;
            color: #4e4e4e;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: bounceIn 1s ease-in-out;
        }

        h2::before {
            content: "📋 ";
            font-size: 32px;
            margin-right: 8px;
        }

        /* Animaciones */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(50px);
            }
            to {
                transform: translateY(0);
            }
        }

        @keyframes bounceIn {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-20px);
            }
            60% {
                transform: translateY(-10px);
            }
        }

        /* Campos de entrada con transparencia y animación de foco */
        .form-group input,
        .form-group select {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            width: 100%;
            margin-bottom: 15px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            background-color: rgba(255, 255, 255, 1);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            outline: none;
            border-color: #81d4fa;
            transform: scale(1.02);
        }

        /* Botón de envío con microinteracción y animación */
        .btn-responsive {
            background-color: #81d4fa;
            color: #ffffff;
            font-size: 16px;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .btn-responsive:hover {
            background-color: #64b5f6;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            transform: scale(1.05);
        }

        .btn-responsive::before {
            content: "✅ ";
            font-size: 20px;
            margin-right: 8px;
            animation: popIn 0.5s ease-in-out;
        }

        /* Iconos en etiquetas */
        label::before {
            margin-right: 8px;
            font-size: 16px;
            color: #64b5f6;
        }

        label[for="codigo"]::before {
            content: "🔢";
        }

        label[for="producto"]::before {
            content: "🏢";
        }

        /* Animación de aparición para iconos en el botón */
        @keyframes popIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }

                body {
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

       
    </style>
</head>

<body>
    <div class="container" id="advanced-search-form">
        <h2>Registro de Bienes</h2>
        <form>
            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" class="form-control" placeholder="Código" id="codigo">
            </div>
            <div class="form-group">
                <label for="producto">Bien Inmueble/Mueble</label>
                <input type="text" class="form-control" placeholder="Producto/Servicio" id="producto">
            </div>
            <button type="submit" class="btn btn-info btn-lg btn-responsive" id="boton1">Registrar Bien</button>
        </form>
    </div>

    <!-- jQuery y scripts para animaciones -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#boton1').click(function (event) {
                var formData = {
                    codigo: $("#codigo").val(),
                    producto: $("#producto").val(),
                };
                $.ajax({
                    type: "POST",
                    url: "registrabase/registro_codalmacen.php",
                    data: formData,
                    success: function () {
                        $("#codigo").val("");
                        $("#producto").val("");
                        alert("REGISTRO EXITOSO");
                    }
                });
                event.preventDefault();
            });
        });
    </script>

 

</body>

</html>