<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Registro de ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">
    <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
    <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
    <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

    <!-- Estilos personalizados -->
    <style>
        /* Fondo con imagen del sidebar */
        .main-sidebar {
            background-image: url('desk.jpg'); /* Reemplaza 'desk.jpg' con la ruta de tu imagen */
            background-size: cover; /* Ajusta la imagen para cubrir todo el sidebar */
            background-repeat: no-repeat;
            background-position: center;
            position: relative; /* Posicionamiento relativo para aplicar capas */
        }

        /* Capa de fondo semitransparente */
        .main-sidebar::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7); /* Fondo negro semitransparente */
            z-index: 1; /* Posiciona la capa detrás de los elementos del sidebar */
        }

        /* Elementos internos del sidebar */
        .main-sidebar .sidebar {
            position: relative;
            z-index: 2; /* Posiciona los elementos encima de la capa de fondo */
        }

        .main-sidebar .brand-link, 
        .main-sidebar .user-panel, 
        .main-sidebar .nav-link {
            background-color: rgba(255, 255, 255, 0.2) !important; /* Fondo blanco con transparencia */
            border-radius: 5px;
        }

        /* Ajustes de texto e íconos */
        .main-sidebar .nav-link {
            color: #fff !important; /* Texto blanco */
        }
        .main-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.3) !important; /* Efecto hover */
            color: #000 !important; /* Cambia el color del texto al pasar el mouse */
        }

        /* Fondo del body con imagen */
        body {
            background-image: url('desk.jpg'); /* Reemplaza 'desk.jpg' con la ruta de tu imagen */
            background-size: cover; /* Ajusta la imagen para cubrir todo el body */
            background-repeat: no-repeat; /* Evita que la imagen se repita */
            background-position: center; /* Centra la imagen */
            height: 100%; /* Asegura que el body ocupe toda la pantalla */
        }

        /* Estilo para el contenedor principal de contenido */
        .content-wrapper {
            background: transparent; /* Fondo transparente para ver la imagen del body */
            min-height: 100vh; /* Asegura que cubra toda la altura de la ventana */
            padding-top: 20px; /* Espacio superior para el navbar */
        }

        /* Estilo para los botones de colores en el navbar */
        .btn-custom {
            margin-left: 10px;
        }

        /* Contenedor de la columna */
        .column {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 20px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Contenedor de la columna -->
    <div class="column">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a href="#" class="btn btn-danger btn-custom">Botón Rojo</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="btn btn-success btn-custom">Botón Verde</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="btn btn-warning btn-custom">Botón Amarillo</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="btn btn-info btn-custom">Botón Azul</a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->