<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Registro de visitas</title>

  <!-- Responsive -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">

  <!-- Ionicons -->
  <link rel="stylesheet" href="dist/css/ionicons.min.css">

  <!-- Bootstrap4 Duallistbox -->
  <link rel="stylesheet" href="plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">

  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">

  <!-- Select2 -->
  <link rel="stylesheet" href="plugins/select2/css/select2.min.css">
  <link rel="stylesheet" href="plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">

  <!-- JQVMap -->
  <link rel="stylesheet" href="plugins/jqvmap/jqvmap.min.css">

  <!-- AdminLTE (deja SOLO uno) -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <!-- style principal -->
  <link rel="stylesheet" href="dist/css/stylePrin.css">

  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">

  <!-- Daterange picker -->
  <link rel="stylesheet" href="plugins/daterangepicker/daterangepicker.css">

  <!-- summernote -->
  <link rel="stylesheet" href="plugins/summernote/summernote-bs4.css">

  <!-- Favicon -->
  <link rel="icon" href="./assets/img/favicon.png" type="image" />

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">

  <!-- SweetAlert2 -->
  <link rel="stylesheet" href="plugins/sweetalert2/sweetalert2.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    window.BASE_URL = "<?= '/estiemponew' ?>";
  </script>

  <style>
    /* ✅ CRÍTICO: que el preloader JAMÁS bloquee clicks (paginación DataTables) */
    #preloader{
      position: fixed;
      inset: 0;
      z-index: 99999;
      pointer-events: none !important; /* 👈 el fix */
    }
    #loader{
      pointer-events: none !important;
    }
  </style>
</head>

<body>
  <!-- ✅ Preloader SIEMPRE dentro del BODY (DOM válido) -->
  <div id="preloader">
    <div id="loader"></div>
  </div>

  <script>
    // ✅ Auto-oculta el preloader al cargar (sin romper nada)
    window.addEventListener('load', function () {
      var p = document.getElementById('preloader');
      if (p) {
        p.style.opacity = '0';
        p.style.transition = 'opacity .2s ease';
        setTimeout(function(){ p.style.display = 'none'; }, 250);
      }
    });
  </script>
