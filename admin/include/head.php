<?php
ob_start(); // ← Agregar esta línea al inicio
session_start();
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

      <!-- ===============================================-->
      <!--    Document Title & Favicons-->
      <!-- ===============================================-->
      <title>Movieminto es Tiempo</title>

      <!-- Favicons -->
      <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicons/apple-touch-icon.png">
      <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicons/favicon-32x32.png">
      <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicons/favicon-16x16.png">
      <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicons/favicon.png">
      <link rel="manifest" href="assets/img/favicons/manifest.json">

      <!-- ===============================================-->
      <!--    Stylesheets-->
      <!-- ===============================================-->
      <link href="vendors/dropzone/dropzone.css" rel="stylesheet">
      <link href="vendors/flatpickr/flatpickr.min.css" rel="stylesheet" />
      <link rel="stylesheet" href="assets/css/style.css">

    <meta name="msapplication-TileImage" content="assets/img/favicons/favicon.png">
    <meta name="theme-color" content="#000000">
    <script src="vendors/simplebar/simplebar.min.js"></script>
    <script src="assets/js/config.js"></script>

    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link href="vendors/simplebar/simplebar.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="assets/css/theme-rtl.min.css" type="text/css" rel="stylesheet" id="style-rtl">
    <link href="assets/css/theme.min.css" type="text/css" rel="stylesheet" id="style-default">
    <link href="assets/css/user-rtl.min.css" type="text/css" rel="stylesheet" id="user-style-rtl">
    <link href="assets/css/user.min.css" type="text/css" rel="stylesheet" id="user-style-default">
    
    
    <script>
      var phoenixIsRTL = window.config.config.phoenixIsRTL;
      if (phoenixIsRTL) {
        var linkDefault = document.getElementById('style-default');
        var userLinkDefault = document.getElementById('user-style-default');
        linkDefault.setAttribute('disabled', true);
        userLinkDefault.setAttribute('disabled', true);
        document.querySelector('html').setAttribute('dir', 'rtl');
      } else {
        var linkRTL = document.getElementById('style-rtl');
        var userLinkRTL = document.getElementById('user-style-rtl');
        linkRTL.setAttribute('disabled', true);
        userLinkRTL.setAttribute('disabled', true);
      }
    </script>
    <script src="/vendors/dropzone/dropzone-min.js"></script>
    <link href="vendors/leaflet/leaflet.css" rel="stylesheet">
    <link href="vendors/leaflet.markercluster/MarkerCluster.css" rel="stylesheet">
    <link href="vendors/leaflet.markercluster/MarkerCluster.Default.css" rel="stylesheet">
    <style>
  /* ===== HEADER PRO: PC + iPad ===== */
  #navbarDefault{
    height: 64px;
    padding: 0;
    z-index: 1035; /* encima de overlays */
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
  }

  /* Ajusta el color del header aquí si ya tienes uno global, o déjalo */
  /* #navbarDefault { background: #1f5d6a !important; } */

  #navbarDefault .nav-wrap{
    height: 64px;
    padding-left: .75rem;
    padding-right: .75rem;
  }

  /* Botón hamburguesa: más pro, más clickeable, mejor para iPad */
  #navbarDefault .navbar-toggler{
    width: 44px !important;
    height: 44px !important;
    border-radius: 12px;
    border: 1px solid rgba(255,255,255,.18);
    background: rgba(255,255,255,.06);
    transition: all .18s ease;
    position: relative;
    z-index: 1040; /* por encima de cualquier cosa del navbar */
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    -webkit-tap-highlight-color: transparent;
    user-select: none;
    touch-action: manipulation;
  }

  #navbarDefault .navbar-toggler:hover{
    background: rgba(255,255,255,.10);
    transform: translateY(-1px);
  }
  #navbarDefault .navbar-toggler:active{
    transform: translateY(0);
  }

  /* ✅ Las 3 líneas BLANCAS (hamburger icon) */
  #navbarDefault .navbar-toggle-icon{
    width: 22px;
    height: 16px;
    position: relative;
    display: inline-block;
  }
  #navbarDefault .navbar-toggle-icon .toggle-line{
    position: absolute;
    left: 0;
    width: 100%;
    height: 2px;
    background: #ffffff !important; /* <-- BLANCO */
    border-radius: 3px;
    box-shadow: 0 1px 0 rgba(0,0,0,.18);
    transition: transform .2s ease, top .2s ease, opacity .2s ease;
  }
  #navbarDefault .navbar-toggle-icon .toggle-line:nth-child(1){ top: 0; }
  #navbarDefault .navbar-toggle-icon .toggle-line:nth-child(2){ top: 7px; }
  #navbarDefault .navbar-toggle-icon .toggle-line:nth-child(3){ top: 14px; }

  /* Logo responsive y centrado vertical */
  #navbarDefault .navbar-brand img{
    height: 42px !important;
    max-width: 180px;
    object-fit: contain;
    display: block;
  }

  /* Iconos derecha: mejor espacio y clic */
  #navbarDefault .navbar-nav-icons .nav-link{
    padding: .25rem .35rem;
    border-radius: 12px;
  }

  /* Línea inferior del header */
  .navbar-bottom-line{
    position: fixed;
    top: 64px;
    left: 0;
    right: 0;
    height: 1px;
    background: rgba(255,255,255,.12);
    z-index: 1034;
  }

  /* iPad / pantallas medianas */
  @media (max-width: 992px){
    #navbarDefault{ height: 62px; }
    #navbarDefault .nav-wrap{ height: 62px; }
    .navbar-bottom-line{ top: 62px; }
    #navbarDefault .navbar-brand img{ max-width: 160px; height: 40px !important; }
  }

  /* Muy pequeño */
  @media (max-width: 420px){
    #navbarDefault .navbar-brand img{ max-width: 140px; }
  }
</style>

    
  </head>
