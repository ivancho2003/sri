<?php include_once "encabezado1.php" ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap 4 - Tablas</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: url('desk.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: #333;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            border-radius: 10px;
            margin-top: 50px;
            position: relative;
            animation: fadeIn 1s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .title {
            font-size: 2rem;
            font-weight: 700;
            color: #457b9d;
            text-align: center;
            margin-bottom: 20px;
            animation: slideIn 1s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        table {
            border-radius: 5px;
            overflow: hidden;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        th, td {
            text-align: center;
            vertical-align: middle;
            color: #333;
        }

        .table thead th {
            background-color: #a8dadc;
            color: #1d3557;
            font-weight: 700;
            text-transform: uppercase;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(168, 218, 220, 0.2);
            transition: background-color 0.3s ease;
        }

        .form-group select, 
        .form-group input {
            background-color: rgba(255, 255, 255, 0.9);
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            transition: all 0.3s ease;
        }

        .form-group select:focus, 
        .form-group input:focus {
            box-shadow: 0px 0px 5px rgba(69, 123, 157, 0.5);
            border-color: #457b9d;
        }

        td {
            font-size: 1rem;
        }

        td:last-child {
            font-weight: bold;
        }

        /* Microinteracciones */
        tr td {
            position: relative;
            overflow: hidden;
        }

        tr td::before {
            content: '✨';
            position: absolute;
            top: 50%;
            left: -20px;
            transform: translateY(-50%);
            transition: left 0.3s ease;
            opacity: 0;
            color: #457b9d;
        }

        tr:hover td::before {
            left: 10px;
            opacity: 1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="title">🌿 Código de producto/servicio Interno 🌿</div>
        <div class="row">
            <div class="col">
                <?php
                date_default_timezone_set("America/Lima"); 
                include 'conexion1.php';

                $conectar = mysqli_connect($servidor, $nombre, $clave, $base);
                $sql = "SELECT * from cod_venta";
                $result = mysqli_query($conectar, $sql);
                ?>

                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr class="table-info">
                            <td>ID</td>
                            <td>FECHA_REGISTRO</td>
                            <td>HORA_REGISTRO</td>
                            <td>CODIGO</td>
                            <td>PRODUCTO_SERVICIO</td>
                            <td>PRECIO</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($mostrar = mysqli_fetch_array($result)) {
                        ?>
                        <tr>
                            <td><?php echo $mostrar["ID"] ?></td>
                            <td><?php echo $mostrar["FECHA_REGISTRO"] ?></td>
                            <td><?php echo $mostrar["HORA_REGISTRO"] ?></td>
                            <td><?php echo $mostrar["CODIGO"] ?></td>
                            <td><?php echo $mostrar["PRODUCTO_SERVICIO"] ?></td>
                            <td><?php echo $mostrar["PRECIO"] ?></td>
                        </tr>
                        <?php
                        }
                        ?>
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