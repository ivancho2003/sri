<!DOCTYPE html>
<html>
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
    }

    /* Estilo para los contenedores de los gráficos */
    .chart-container {
        width: 400px; /* Aumentado a 400px */
        height: 250px; /* Aumentado a 250px */
        margin-bottom: 30px; /* Aumentado para mayor separación */
        padding: 20px; /* Aumentado el padding */
        border-radius: 20px; /* Bordes redondeados más grandes */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); /* Sombra aumentada */
        background-color: #fff; /* Fondo blanco */
        overflow: hidden; /* Oculta cualquier contenido que sobresalga */
    }

    .chart-container canvas {
        border-radius: 20px; /* Bordes redondeados para los gráficos */
    }

    /* Estilo para los encabezados de los gráficos */
    .chart-container h4 {
        font-size: 20px; /* Aumentado el tamaño de fuente */
        margin-bottom: 15px; /* Aumentado el margen inferior */
        text-align: center;
        color: #333; /* Color del texto */
    }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
    <ul class="navbar-nav ml-auto">
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
      <span class="brand-text font-weight-light">Mini sistema</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Usuario</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Botones especificados -->
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <img src="Img/venta.png" alt="Icono 2" width="28" height="28">
              <p>
                Venta nueva
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">6</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="indexfact.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Factura</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                Mostrar
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="mostrarventa.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ventas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="mostraralmacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="mostrargasto.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Gastos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="mostrarpro_serv.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod.gasto</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="mostrarcod_venta.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod.prod.serv</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="mostrarcod_almacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod.almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="mostrarnota.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Nota legal</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <img src="Img/buscar.png" alt="Icono 2" width="22" height="22">
              <p>
                Buscar
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="buscarventa.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ventas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="buscaralmacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="buscargasto.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Gastos</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Registro
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="cod_pro_serv.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod.gasto</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="indexgasto.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Gastos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="indexalmacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="usoalmacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Uso.almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="cod_venta.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod.prod.serv</p>
                </a>
              </li>
   
              <li class="nav-item">
                <a href="listar_productos.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Lista producto</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="kardex.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kardex</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="nuevo_pedido.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cotizaciones y pedidos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="crear_presupuesto.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Presupuesto y compras</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="ver_pedidos.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ver pedido compra</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="cod_almacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod.almacen</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                Acciones
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="notacredito.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Nota credito</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="notadebito.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Nota debito</p>
                </a>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->






<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="plugins/moment/moment.min.js"></script>
<script src="plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard.js"></script>
<!-- AdminLTE for demo purposes -->
<script src="dist/js/demo.js"></script>
</body>
</html>
