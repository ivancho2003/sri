<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Ventas 🌸</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-image: url('https://example.com/background.jpg'); /* Fondo de imagen suave */
            background-size: cover;
            background-position: center;
            color: #333;
        }
        .container {
            background-color: #f5f7fae6; /* Fondo blanco suave con transparencia */
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
            animation: fadeIn 1s ease-in-out;
        }
        .table {
            background-color: #ffffffcc; /* Transparencia en la tabla */
            border-radius: 8px;
            overflow: hidden;
        }
        .table thead tr {
            background-color: #e0f7fa; /* Azul pastel para el encabezado */
            color: #00695c;
            text-align: center;
            font-weight: bold;
            font-size: 1rem;
        }
        .table tbody tr:hover {
            background-color: #e3f2fd; /* Azul muy suave al pasar el cursor */
            transition: background-color 0.3s;
        }
        .table td, .table th {
            text-align: center;
            color: #4a4a4a;
        }
        .table td {
            position: relative;
            padding: 8px;
        }
        .table td:hover::after {
            content: "👀"; /* Emoji en hover para interactividad */
            font-size: 1.2em;
            position: absolute;
            right: 10px;
            color: #009688;
        }
        .title-icon {
            color: #009688;
            font-size: 1.5rem;
            vertical-align: middle;
            margin-right: 5px;
        }
        .scroll {
            overflow-x: auto; /* Scroll horizontal */
        }
        .table-title {
            font-weight: bold;
            color: #009688;
            text-align: center;
            font-size: 1.25rem;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
<div class="container">
    <h2 class="table-title"><i class="fas fa-search title-icon"></i>Consulta de Ventas 🍃</h2>
    <div class="row">
        <div class="col scroll">
            <?php
                date_default_timezone_set("America/Lima"); 
                include'conexion1.php';
                if(!empty($_GET["columna"])){ $designa1=$_GET["columna"];}
                if(!empty($_GET["buscarfecha"])){ $columna2=$_GET["buscarfecha"];}
                if(!empty($_GET["dni"])){ $columna2=$_GET["dni"];}
                $conectar = mysqli_connect($servidor, $nombre, $clave, $base);
                $sql = "SELECT * FROM venta WHERE $designa1 = '$columna2'";
                $result = mysqli_query($conectar, $sql);
            ?>

            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr class="table-info">
                        <th>ID 🔢</th>
                        <th>FECHA REGISTRO 📅</th>
                        <th>HORA REGISTRO 🕒</th>
                        <th>TIPO COMPROBANTE 🧾</th>
                        <th>CLAVEACCESO 🧾</th>
                        <th>SERIE #️⃣</th>
                        <th>SECUENCIAL ➡️</th>
                        <th>DNI 🆔</th>
                        <th>NOMBRE 👤</th>
                        <th>DIRECCIÓN 🏠</th>
                        <th>CELULAR 📱</th>
                        <th>CÓDIGO PROSERV 🛠️</th>
                        <th>DESCRIPCIÓN 📝</th>
                        <th>CORREO 📆</th>
                        <th>HORA ENTREGA ⏰</th>
                        <th>PRECIO UNITARIO 💲</th>
                        <th>IGV 💰</th>
                        <th>SUBTOTAL 💵</th>
                        <th>A CUENTA 💳</th>
                        <th>DEBE 📉</th>
                        <th>NOMBRE VENDEDOR 🧑‍💼</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($mostrar = mysqli_fetch_array($result)){
                    ?>
                    <tr>
                        <td><?php echo $mostrar["ID"]; ?></td>
                        <td><?php echo $mostrar["FECHA_REGISTRO"]; ?></td>
                        <td><?php echo $mostrar["HORA_REGISTRO"]; ?></td>
                        <td><?php echo $mostrar["TIPO_COMPROBANTE"]; ?></td>
                        <td><?php echo $mostrar["CLAVEACCESO"]; ?></td>
                        <td><?php echo $mostrar["SERIE"]; ?></td>
                        <td><?php echo $mostrar["SECUENCIAL"]; ?></td>
                        <td><?php echo $mostrar["DNI"]; ?></td>
                        <td><?php echo $mostrar["NOMBRE"]; ?></td>
                        <td><?php echo $mostrar["DIRECCION"]; ?></td>
                        <td><?php echo $mostrar["CELULAR"]; ?></td>
                        <td><?php echo $mostrar["CODIGO_PROSERV"]; ?></td>
                        <td><?php echo $mostrar["DESCRIPCION"]; ?></td>
                        <td><?php echo $mostrar["CORREO"]; ?></td>
                        <td><?php echo $mostrar["HORA_ENTREGA"]; ?></td>
                        <td><?php echo $mostrar["PRECIO_UNITARIO"]; ?></td>
                        <td><?php echo $mostrar["IGV"]; ?></td>
                        <td><?php echo $mostrar["SUB_TOTAL"]; ?></td>
                        <td><?php echo $mostrar["ACUENTA"]; ?></td>
                        <td><?php echo $mostrar["DEBE"]; ?></td>
                        <td><?php echo $mostrar["NOMBRE_VENDEDOR"]; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
