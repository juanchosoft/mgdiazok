<?php
include './admin/include/head.php';
session_start();
$mensaje = '';


include './admin/classes/DbConection.php';
include './admin/classes/Util.php';

$departamentoPrincipal = Util::getIdentificadorDepartamentoPrincipal();

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Acción Unificada - Gobernación de Santander</title>
    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/libs/css/style.css">
    <link rel="stylesheet" href="../assets/libs/css/stylenew.css">
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="icon" href="./assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/custom-styles.css">
</head>

<body>
    <div class="video-background">
        <video autoplay muted loop>
            <source src="assets/vid/antioquia.mp4" type="video/mp4">
            Tu navegador no soporta la reproducción de videos.
        </video>
    </div>
    <div class="auth-wrapper login-wrapper">
        <div class="auth-content text-center">

            <div class="card borderless login-card">
                <div class="row">
                    <div class="col-md-6 login-form">


                        <form class="form" method="POST" action="enviar_enlace.php">
                            <input type="hidden" name="op" value="pms_usrlogin">
                            <img src="assets/img/gob360.png" alt="" width="200px" style="display: block; margin: 0 auto; width: 40%;">
                            <h1 style="display: block;text-align: center; color:white;" class="welcome-title">Recupera tu acceso</h1>
                            <h4 class="subtitulo">Por favor ingresa tu correo registrado</h4>
                            <hr>
                            <div class="form-group mb-3">
                                <input style="border-radius: 10px;" type="text" class="form-control" id="nickname" name="nickname" placeholder="Correo" required>
                            </div>


                            <div class="form-check text-left mb-4 mt-2 d-flex justify-content-between align-items-center">
                                <a></a>
                                <a href="login.php" style="font-size: 13px; color: white; text-decoration: none;">Volver al inicio</a>
                            </div>                            
                            
                            <button type="submit" style="background-color: #28a745;color: white; font-size: 16px; margin-top: 15px !important;display: block; margin: 0 auto; width: 280px;" class="btn btn-primary1 mb-4">
                            Enviar correo de recuperacción
                            </button>

                            <!-- <hr> -->
                            <!-- <p class="mb-2 text-muted">¿Olvidaste tu Contraseña? <a href="auth-reset-password.html" class="f-w-400 red-text">Renuevala</a></p> -->
                        </form>
                    </div>
                    <div class="col-md-6 login-image">
                        <img src="assets/images/putumayoimg.png" alt="Imagen Derecha" class="img-right">
                    </div>
                </div>
            </div>

        </div>
    </div>
    <script src="assets/js/vendor-all.min.js"></script>
    <script src="assets/js/plugins/bootstrap.min.js"></script>
    <script src="assets/js/pcoded.min.js"></script>
</body>

</html>
