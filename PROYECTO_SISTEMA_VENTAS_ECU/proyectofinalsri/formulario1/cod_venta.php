<?php include_once "encabezado1.php"; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <title>Registro codigo</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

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

        body {
            font-family: 'Poppins', sans-serif;
            background: url('desk.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        /* Contenedor principal con fondo semitransparente */
        .container {
            background-color: rgba(255, 255, 255, 0.85);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        /* Título con icono emoji */
        h2 {
            font-size: 28px;
            color: #4e4e4e;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        h2::before {
            content: "💼 ";
            font-size: 32px;
            margin-right: 8px;
        }

        /* Animación de aparición */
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

        /* Campos de entrada */
        .form-group input,
        .form-group select {
            background-color: rgba(255, 255, 255, 0.8);
            border: 1px solid #cfd8dc;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            width: 100%;
            margin-bottom: 15px;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            background-color: rgba(255, 255, 255, 1);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            outline: none;
            border-color: #81d4fa;
        }

        /* Botón de envío con microinteracción */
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
        }

        .btn-responsive:hover {
            background-color: #64b5f6;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            transform: scale(1.03);
        }

        .btn-responsive::before {
            content: "📄 ";
            font-size: 20px;
            margin-right: 8px;
        }

        /* Iconos en etiquetas */
        label::before {
            margin-right: 8px;
        }

        label[for="codigo"]::before {
            content: "🔢";
        }

        label[for="producto"]::before {
            content: "📦";
        }

        label[for="precio"]::before {
            content: "💲";
        }
    </style>
</head>

<body>
    <div class="container" id="advanced-search-form">
        <h2>Registro de codigo producto/servicio interno</h2>
        <form>
            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" class="form-control" placeholder="Código" id="codigo">
            </div>
            <div class="form-group">
                <label for="producto">Producto/Servicio</label>
                <input type="text" class="form-control" placeholder="Producto/Servicio" id="producto">
            </div>
            <div class="form-group">
                <label for="precio">Precio</label>
                <input type="text" class="form-control" placeholder="Precio" id="precio">
            </div>
            <button type="submit" class="btn btn-info btn-lg btn-responsive" id="boton1">Registrar Producto/Servicio</button>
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
                    precio: $("#precio").val(),
                };
                $.ajax({
                    type: "POST",
                    url: "registrabase/registro_codventa.php",
                    data: formData,
                    success: function () {
                        $("#codigo").val("");
                        $("#producto").val("");
                        $("#precio").val("");
                        alert("REGISTRO EXITOSO");
                    }
                });
                event.preventDefault();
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
            assistantMessage.innerHTML = "<strong>Asistente:</strong> Aqui,  registras los codigos de tus servicios que vendes. Cada producto o servicios que vendes, debe tener codigo para que ingreses cuando generes un comprobante";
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