<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Prueba</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">
  <!-- Google Font: Source Sans Pro -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <!--<a href="index3.html" class="nav-link">Home</a>-->
      </li>
      <li class="nav-item d-none d-sm-inline-block">
       <!-- <a href="#" class="nav-link">Contact</a>-->
      </li>
    </ul>

    <!-- SEARCH FORM -->
    
    <form class="form-inline ml-3">
      <div class="input-group input-group-sm">
        <!--<input class="form-control form-control-navbar" type="search" placeholder="DNI cliente" aria-label="Search">-->
        <div class="input-group-append">
          <!--<button class="btn btn-navbar" type="submit">-->
           <!-- <i class="fas fa-search"></i>-->
          </button>
        </div>
      </div>
    </form>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      
      <!-- Notifications Dropdown Menu -->
  
 
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3"
           style="opacity: .8">
      <span class="brand-text font-weight-light">MINI SISTEMA</span>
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
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                VENTA NUEVA
                <i class="fas fa-angle-left right"></i>
                <span class="badge badge-info right">6</span>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="formulario1/indexfact.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Factura</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/indexbo.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Boleta</p>
                </a>
              </li>
            
              <li class="nav-item">
                <a href="formulario1/indexticket.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ticket</p>
                </a>
              </li>
          
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-chart-pie"></i>
              <p>
                MOSTRAR
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="formulario1/mostrarventa.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ventas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/mostraralmacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/mostrargasto.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Gastos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/mostrarpro_serv.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Producto servicio</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/mostrarcod_venta.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Codigo venta</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/mostrarnota.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Nota legal</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-tree"></i>
              <p>
                BUSCAR
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="formulario1/buscarventa.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ventas</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/buscaralmacen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/buscargasto.php" class="nav-link">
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
                REGISTRO
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="formulario1/cod_pro_serv.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod. compras</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/indexgasto.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Gastos</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/indexalmacen.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Almacen</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/cod_venta.html" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Cod. venta</p>
                </a>
              </li>
            </ul>
          </li>


          <li class="nav-item has-treeview">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-edit"></i>
              <p>
                ACCIONES
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="formulario1/notacredito.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Nota credito</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/notadebito.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Nota debito</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/bajafactura.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Baja factura</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/bajaboleta.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Baja boleta</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="formulario1/indexresumen.php" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Resumen diario</p>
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
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <!--<h1 class="m-0 text-dark">Detalles</h1>-->
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
             <!-- <li class="breadcrumb-item"><a href="#">Home</a></li>-->
             <!-- <li class="breadcrumb-item active">Estadistica</li>-->
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->

        <form>
        <div class="row">
          <div class="col-lg-2 col-6">
            <!-- small box -->
                <label for="first-name">Dni</label>
                <input type="text" class="form-control" placeholder="Ruc" id="dni">
          </div>
          <!-- ./col -->
          <div class="col-lg-5 col-6">
            <!-- small box -->
                <label for="last-name">Nombre</label>
                <input type="text" class="form-control" placeholder="Razon social" id="nombre">
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
                <label for="country">Direccion legal</label>
                <input type="text" class="form-control" placeholder="Direccion legal" id="direccion">
          </div>
          <!-- ./col -->
          <div class="col-lg-2 col-6">
            <!-- small box -->
                <label for="number">Celular</label>
                <input type="text" class="form-control" placeholder="Celular" id="celular">
          <!-- ./col -->
        </div>

        <div class="row">
        <div class="col-lg-2 col-6">
          <!-- small box -->
                <label for="age">Codigo</label>
                <input type="text" class="form-control" placeholder="Codigo servicio/producto" id="codserv">
        </div>

        <div class="col-lg-19 col-7">
          <!-- small box -->
                <label for="last-name">Descripcion</label>
                <input type="email" class="form-control" placeholder="Descripcion servicio/producto" id="descripcion">
        </div>
      
      <div class="col-lg-3 col-6">
        <!-- small box -->
                <label for="email">Fecha entrega</label>
                <input type="date" class="form-control" placeholder="Descripcion servicio/producto" id="fecha_entrega">
      </div>
    

      <div class="col-lg-3 col-6">
      <!-- small box -->
                <label for="email">Hora entrega</label>
                <input type="time" class="form-control" placeholder="Descripcion servicio/producto" id="hora_entrega">
      </div>

        <div class="col-lg-2 col-6">
          <!-- small box -->
                <label for="category">Importe total</label>
                <input type="text" class="form-control" placeholder="Precio" id="importe_total" onKeyUp="Suma21()" value="0">
        </div>

        <div class="col-lg-1 col-6">
          <!-- small box -->
                <label for="category">Igv</label>
                <input type="text" class="form-control" placeholder="Igv" id="igv">
        </div>

        <div class="col-lg-2 col-6">
          <!-- small box -->
                 <label for="category">Sub total</label>
                <input type="text" class="form-control" placeholder="Sub total" id="sub_total">
        </div>

        <div class="col-lg-2 col-6">
          <!-- small box -->
                <label for="education">Acuenta</label>
                <input type="text" class="form-control" placeholder="Acuenta" id="acuenta">
        </div>

        <div class="col-lg-2 col-6">
          <!-- small box -->
                <label for="education">Debe</label>
                <input type="text" class="form-control" placeholder="Debe" id="debe">
        </div>
        <div class="row w-50">
        <div class="col v-center"></div>
                <button type="submit" class="btn btn-info btn-lg btn-responsive" id="boton1"> <span class="glyphicon glyphicon-search"></span> Registra venta</button>
        </div>
        </div>
      </form>

  
  </div>
  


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
