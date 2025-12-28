<?php include_once "encabezado1.php"; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <title>Formulario Registro</title>
    <style>

                body {
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        /* Estilos del chat box */
        .chat-box {
            position: fixed;
            bottom: 0;
            right: 20px;
            width: 300px;
            background-color: #ffffff;
            border: 1px solid #ccc;
            border-radius: 8px 8px 0 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            display: none;
            flex-direction: column;
            z-index: 1000;
        }

        .chat-header {
            background-color: #81d4fa;
            color: #01579b;
            padding: 10px;
            border-radius: 8px 8px 0 0;
            text-align: center;
            font-weight: bold;
            cursor: pointer;
        }

        .chat-messages {
            padding: 10px;
            height: 200px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .chat-input {
            display: flex;
            border-top: 1px solid #ccc;
        }

        .chat-input input {
            flex: 1;
            padding: 10px;
            border: none;
            border-radius: 0 0 0 8px;
        }

        .chat-input button {
            padding: 10px;
            background-color: #81d4fa;
            color: #01579b;
            border: none;
            border-radius: 0 0 8px 0;
            cursor: pointer;
        }

        .chat-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #81d4fa;
            color: #01579b;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            font-size: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        /* Fondo de la página con un gradiente y transparencia */
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, rgba(33, 150, 243, 0.8), rgba(255, 193, 7, 0.8));
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Contenedor del formulario */
        .container {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        /* Título del formulario con icono emoji */
        h2 {
            font-size: 28px;
            color: #01579b;
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
        }

        h2::before {
            content: "✨ ";
            font-size: 32px;
            position: absolute;
            left: -35px;
            top: -5px;
        }

        /* Animación de aparición suave */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Estilos de los campos de entrada */
        .form-group input {
            background-color: rgba(255, 255, 255, 0.7);
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
            width: 100%;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus {
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            outline: none;
            border-color: #81d4fa;
        }

        /* Botón estilizado con animación de hover */
        .btn-responsive {
            background-color: #81d4fa;
            color: #ffffff;
            font-size: 16px;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-responsive:hover {
            background-color: #64b5f6;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            transform: scale(1.05);
        }

        /* Icono de búsqueda dentro del botón */
        .btn-responsive::before {
            content: "🔍 ";
            position: absolute;
            left: 15px;
            font-size: 18px;
            color: #ffffff;
            animation: iconBounce 1s infinite;
        }

        /* Animación de rebote del icono */
        @keyframes iconBounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        /* Estilos para los labels */
        .form-group label {
            color: #01579b;
            font-size: 14px;
            font-weight: 500;
            display: block;
            margin-bottom: 5px;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="container" id="advanced-search-form">
        <h2>Registro codigo producto/servicio externo</h2>
        <form>
            <div class="form-group">
                <label for="pro_serv">Producto/Servicio</label>
                <input type="text" class="form-control" placeholder="Ej: Laptop, Consulta" id="pro_serv">
            </div>
            <div class="form-group">
                <label for="observacion">Observación</label>
                <input type="text" class="form-control" placeholder="Observación" id="observacion">
            </div>
            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" class="form-control" placeholder="Código del Producto" id="codigo">
            </div>
            <button type="submit" class="btn btn-info btn-lg btn-responsive" id="boton1">
                Registro Producto/Servicio
            </button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#boton1').click(function (event) {
                event.preventDefault(); // Evita el envío de formulario por defecto

                var formData = {
                    pro_serv: $("#pro_serv").val(),
                    observacion: $("#observacion").val(),
                    codigo: $("#codigo").val(),
                };

                $.ajax({
                    type: "POST",
                    url: "registrabase/registro_codigo.php",
                    data: formData,
                    success: function () {
                        // Limpiar campos de entrada
                        $("#pro_serv").val("");
                        $("#observacion").val("");
                        $("#codigo").val("");
                        alert("Registro Exitoso! 🎉");
                    }
                }).done(function (data) {
                    console.log(data); // Para depuración
                });
            });
        });
    </script>

    <!-- Chat box -->
<div class="chat-box" id="chatBox">
    <div class="chat-header" onclick="toggleChat()">Ayuda</div>
    <div class="chat-messages" id="chatMessages">
        <p><strong>Asistente:</strong> Hola, ¿cómo puedo ayudarte?</p>
    </div>
    <div class="chat-input">
        <input type="text" id="userInput" placeholder="Escribe tu mensaje...">
        <button onclick="sendMessage()">Enviar</button>
    </div>
</div>
<button class="chat-toggle" onclick="toggleChat()">
    <i class="fas fa-comments"></i>
</button>

<script>
    function toggleChat() {
        var chatBox = document.getElementById("chatBox");
        chatBox.style.display = chatBox.style.display === "none" ? "flex" : "none";
    }

    function sendMessage() {
        var userInput = document.getElementById("userInput").value;
        var chatMessages = document.getElementById("chatMessages");

        if (userInput.trim() !== "") {
            // Añadir el mensaje del usuario
            var userMessage = document.createElement("p");
            userMessage.innerHTML = "<strong>Tú:</strong> " + userInput;
            chatMessages.appendChild(userMessage);

            // Limpiar el campo de entrada
            document.getElementById("userInput").value = "";

            // Añadir una respuesta del asistente
            var assistantMessage = document.createElement("p");
            assistantMessage.innerHTML = "<strong>Asistente:</strong> Aqui debes registrar los codigos de los productos o servicios que compras; cada producto o servicio tiene su codigo.Es necesario para que puedas registrar en la plataforma de compras.Solo debe haber un oodigo por producto";
            chatMessages.appendChild(assistantMessage);

            // Desplazar hacia abajo el chat
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    // Inicializar el chat box oculto
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("chatBox").style.display = "none";
    });
</script>

</body>

</html>
