<?php
declare(strict_types=1);

ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mensaje = '';

include './admin/classes/SessionData.php';
include './admin/classes/DbConection.php';
include './admin/classes/Util.php';
include './admin/classes/Usuario.php';

$departamentoPrincipal = Util::getIdentificadorDepartamentoPrincipal();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit;
}

if (isset($_SESSION['session_user'])) {
    header('Location: dashboardnew.php');
    exit;
}

$rqst = $_REQUEST;
$op = $rqst['op'] ?? '';

$nickname = trim((string)($rqst['nickname'] ?? ''));
$hashpass = (string)($rqst['hashpass'] ?? '');

if ($op === 'pms_usrlogin') {
    if ($nickname !== '' && $hashpass !== '') {
        $arr = [
            'nickname' => $nickname,
            'hashpass' => md5($hashpass)
        ];

        $res = Usuario::login($arr);
        $isvalid = $res['output']['valid'] ?? false;

        if ($isvalid) {
            $_SESSION['session_user'] = $res['output']['response'][0];
            $_SESSION['session_user']['permisos'] = $res['output']['permisos'] ?? [];
            $_SESSION['session_user']['configuracion'] = $res['output']['configuracion'] ?? [];

            $userType = SessionData::getUserType();
            $isAlcaldeOAuxiliar = ($userType === Util::Alcalde() || $userType === Util::Auxiliar_Alcalde());

            if ($isAlcaldeOAuxiliar) {
                header('Location: departamentos.php?pilar=' . Util::getIdentificadorPilarPrincipal());
            } else {
                header('Location: dashboardnew.php');
            }
            exit;
        } else {
            $mensaje = $res['output']['response']['content'] ?? 'Usuario o contraseña incorrectos.';
        }
    } else {
        $mensaje = 'Todos los campos son obligatorios.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movimiento es Tiempo | Iniciar sesión</title>

    <link rel="stylesheet" href="../assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="../assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/libs/css/style.css">
    <link rel="stylesheet" href="../assets/libs/css/stylenew.css">
    <link rel="stylesheet" href="../assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="icon" href="./assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/custom-styles.css">

    <style>
        :root{
            --bg-1:#03111f;
            --bg-2:#071a2d;
            --bg-3:#0b2340;
            --card-border:rgba(255,255,255,.08);
            --input-bg:rgba(255,255,255,.08);
            --input-border:rgba(255,255,255,.10);
            --text-main:#ffffff;
            --text-soft:rgba(255,255,255,.72);
            --accent:#28a745;
            --accent-hover:#22913c;
            --danger:#c9302c;
            --shadow:0 25px 80px rgba(0,0,0,.35);
        }

        *{
            box-sizing:border-box;
        }

        html, body{
            width:100%;
            min-height:100%;
            margin:0;
            padding:0;
            font-family:'Circular Std', Arial, sans-serif;
            background:#06111e;
            overflow-x:hidden;
        }

        body{
            position:relative;
            color:var(--text-main);
        }

        .video-background{
            position:fixed;
            inset:0;
            z-index:0;
            overflow:hidden;
            background:linear-gradient(135deg, var(--bg-1), var(--bg-3));
        }

        .video-background video{
            width:100%;
            height:100%;
            object-fit:cover;
            filter:brightness(.28) saturate(1.05);
        }

        .video-background::before{
            content:"";
            position:absolute;
            inset:0;
            background:
                radial-gradient(circle at 15% 20%, rgba(40,167,69,.16), transparent 26%),
                radial-gradient(circle at 85% 80%, rgba(0,153,255,.12), transparent 28%),
                linear-gradient(135deg, rgba(3,10,20,.80), rgba(4,12,22,.82));
        }

        .video-background::after{
            content:"";
            position:absolute;
            inset:0;
            background-image:
                linear-gradient(rgba(255,255,255,.018) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.018) 1px, transparent 1px);
            background-size:34px 34px;
            opacity:.28;
        }

        .login-page{
            position:relative;
            z-index:1;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:28px;
        }

        .login-shell{
            width:100%;
            max-width:1120px;
            display:flex;
            align-items:stretch;
            justify-content:center;
            border:1px solid var(--card-border);
            border-radius:28px;
            overflow:hidden;
            background:rgba(4,12,24,.38);
            backdrop-filter:blur(16px);
            -webkit-backdrop-filter:blur(16px);
            box-shadow:var(--shadow);
        }

        .login-left{
            flex:0 0 52%;
            padding:48px 46px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:linear-gradient(180deg, rgba(7,17,31,.40), rgba(7,17,31,.68));
        }

        .login-form-box{
            width:100%;
            max-width:460px;
        }

        .brand-wrap{
            text-align:center;
            margin-bottom:18px;
        }

        .brand-logo{
            width:120px;
            max-width:42%;
            display:block;
            margin:0 auto 16px;
        }

        .welcome-title{
            margin:0 0 14px;
            font-size:2.15rem;
            font-weight:700;
            line-height:1.15;
            color:#fff;
        }

        .welcome-subtitle{
            margin:0 auto 22px;
            max-width:360px;
            font-size:15px;
            line-height:1.7;
            color:var(--text-soft);
        }

        .form-section-title{
            text-align:center;
            font-size:15px;
            font-weight:600;
            color:#fff;
            margin-bottom:22px;
        }

     .form-group{
    margin-bottom:16px;
    width:100%;
}

    .input-wrap{
    position:relative;
    width:100%;
}

        .input-icon-left{
            position:absolute;
            left:16px;
            top:50%;
            transform:translateY(-50%);
            color:rgba(255,255,255,.55);
            font-size:14px;
            z-index:3;
            pointer-events:none;
        }

  .form-control{
    width:100%;
    height:54px;
    border-radius:14px;
    border:1px solid var(--input-border);
    background:var(--input-bg);
    color:#fff;
    padding-left:44px;
    font-size:15px;
    box-shadow:none !important;
}

        .form-control::placeholder{
            color:rgba(255,255,255,.42);
        }

        .form-control:focus{
            background:rgba(255,255,255,.11);
            border-color:rgba(40,167,69,.55);
            color:#fff;
            box-shadow:0 0 0 4px rgba(40,167,69,.12) !important;
        }

        .login-error{
            background:rgba(201,48,44,.90);
            color:#fff;
            border-radius:12px;
            padding:10px 14px;
            font-size:13px;
            font-weight:500;
            text-align:center;
            margin:10px 0 14px;
        }

.login-options{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    flex-wrap:wrap;
    margin:8px 0 20px;
}

        .form-check{
            margin:0;
        }

        .form-check-label{
            color:rgba(255,255,255,.82);
            font-size:14px;
        }

        .forgot-link{
            color:rgba(255,255,255,.85);
            text-decoration:none;
            font-size:14px;
        }

        .forgot-link:hover{
            color:#fff;
            text-decoration:none;
        }

        .btn-login{
            width:100%;
            height:56px;
            border:none;
            border-radius:14px;
            background:linear-gradient(135deg, var(--accent), var(--accent-hover));
            color:#fff;
            font-size:18px;
            font-weight:700;
            letter-spacing:.2px;
            box-shadow:0 16px 35px rgba(40,167,69,.28);
            transition:all .25s ease;
        }

        .btn-login:hover{
            color:#fff;
            transform:translateY(-1px);
            box-shadow:0 20px 38px rgba(40,167,69,.34);
        }

        .bottom-text{
            margin-top:18px;
            text-align:center;
            font-size:14px;
            color:var(--text-soft);
        }

        .bottom-text a{
            color:#fff;
            font-weight:700;
            text-decoration:none;
        }

        .bottom-text a:hover{
            text-decoration:underline;
        }

        .login-right{
            flex:0 0 48%;
            position:relative;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px 30px;
            background:
                linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02)),
                radial-gradient(circle at 50% 20%, rgba(40,167,69,.10), transparent 32%);
            border-left:1px solid rgba(255,255,255,.06);
            overflow:hidden;
        }

        .login-right::before{
            content:"";
            position:absolute;
            inset:0;
            background:linear-gradient(180deg, rgba(5,12,22,.10), rgba(5,12,22,.50));
        }

        .right-visual{
            position:relative;
            z-index:2;
            width:100%;
            max-width:460px;
            text-align:center;
        }

        .right-visual img{
            width:100%;
            max-width:420px;
            height:auto;
            object-fit:contain;
            filter:drop-shadow(0 26px 50px rgba(0,0,0,.42));
            margin-bottom:22px;
        }

        .info-card{
            margin:0 auto;
            width:100%;
            max-width:360px;
            text-align:left;
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.10);
            border-radius:18px;
            padding:18px 18px 16px;
            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);
            box-shadow:0 18px 38px rgba(0,0,0,.18);
        }

        .info-card .label{
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.8px;
            color:rgba(255,255,255,.62);
            margin-bottom:5px;
        }

        .info-card .title{
            font-size:1.35rem;
            font-weight:700;
            color:#fff;
            margin-bottom:8px;
        }

        .info-card .desc{
            font-size:14px;
            line-height:1.6;
            color:rgba(255,255,255,.75);
            margin:0;
        }

        .password-wrap .form-control{
            padding-right:58px;
        }

        .toggle-password{
            position:absolute;
            top:50%;
            right:14px;
            transform:translateY(-50%);
            width:32px;
            height:32px;
            border:none;
            background:transparent;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
            z-index:4;
            padding:0;
            outline:none;
        }

        .toggle-password svg{
            width:20px;
            height:20px;
            stroke:rgba(255,255,255,.72);
            transition:.2s ease;
        }

        .toggle-password:hover svg{
            stroke:#fff;
        }

        .toggle-password:focus{
            outline:none;
        }

        .toggle-password.is-visible .eye-open{
            display:none;
        }

        .toggle-password.is-visible .eye-closed{
            display:block;
        }

        .toggle-password .eye-closed{
            display:none;
        }

        @media (max-width: 991.98px){
            .login-shell{
                max-width:540px;
                flex-direction:column;
            }

            .login-left{
                flex:1 1 auto;
                padding:38px 26px;
            }

            .login-right{
                display:none;
            }

            .welcome-title{
                font-size:1.9rem;
            }
        }

        @media (max-width: 575.98px){
            .login-page{
                padding:16px;
            }

            .login-shell{
                border-radius:22px;
            }

            .login-left{
                padding:28px 18px;
            }

            .brand-logo{
                width:100px;
            }

            .welcome-title{
                font-size:1.65rem;
            }

            .welcome-subtitle{
                font-size:14px;
            }

            .form-section-title,
            .bottom-text,
            .forgot-link,
            .form-check-label{
                font-size:13px;
            }

            .form-control,
            .btn-login{
                height:52px;
            }

            .login-options{
                flex-direction:column;
                align-items:flex-start;
            }
        }
    </style>
</head>
<body>

    <div class="video-background">
        <video autoplay muted loop playsinline>
            <source src="assets/vid/antioquia.mp4" type="video/mp4">
            Tu navegador no soporta la reproducción de videos.
        </video>
    </div>

    <main class="login-page">
        <div class="login-shell">
            <section class="login-left">
                <div class="login-form-box">
                    <div class="brand-wrap">
                        <img src="assets/images/logorelsinf.png" alt="Logo" class="brand-logo">
                        <h1 class="welcome-title">Bienvenido al portal</h1>
                        <p class="welcome-subtitle">
                            Accede con tu usuario y contraseña para gestionar la información de forma rápida, segura y centralizada.
                        </p>
                        <div class="form-section-title">Por favor ingresa tu información</div>
                    </div>

                    <form method="POST" action="login.php" autocomplete="off">
                        <input type="hidden" name="op" value="pms_usrlogin">

                        <div class="form-group">
                            <div class="input-wrap">
                                <span class="input-icon-left">
                                    <i class="fas fa-user"></i>
                                </span>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nickname"
                                    name="nickname"
                                    placeholder="Usuario"
                                    value="<?php echo htmlspecialchars($nickname, ENT_QUOTES, 'UTF-8'); ?>"
                                    required
                                    autocomplete="username"
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-wrap password-wrap">
                                <span class="input-icon-left">
                                    <i class="fas fa-lock"></i>
                                </span>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="hashpass"
                                    name="hashpass"
                                    placeholder="Contraseña"
                                    required
                                    autocomplete="current-password"
                                >

                                <button type="button" class="toggle-password" id="togglePasswordBtn" aria-label="Mostrar u ocultar contraseña">
                                    <svg class="eye-open" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>

                                    <svg class="eye-closed" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19C5 19 1 12 1 12a21.76 21.76 0 0 1 5.06-5.94"></path>
                                        <path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c7 0 11 7 11 7a21.8 21.8 0 0 1-2.16 3.19"></path>
                                        <path d="M14.12 14.12A3 3 0 1 1 9.88 9.88"></path>
                                        <path d="M1 1l22 22"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <?php if (!empty($mensaje)): ?>
                            <div class="login-error">
                                <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        <?php endif; ?>

                        <div class="login-options">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="customCheck1" checked>
                                <label class="form-check-label" for="customCheck1">Recuérdame</label>
                            </div>

                            <a href="recuperar-contrasena.php" class="forgot-link">¿Olvidaste tu contraseña?</a>
                        </div>

                        <button type="submit" class="btn btn-login">Ingresar</button>

                        <div class="bottom-text">
                            ¿Necesitas restablecer el acceso?
                            <a href="recuperar-contrasena.php">Renuévala aquí</a>
                        </div>
                    </form>
                </div>
            </section>

            <aside class="login-right">
                <div class="right-visual">
                    <img src="assets/images/putumayoimg.png" alt="Visual del portal">

                    <div class="info-card">
                        <div class="label">Plataforma</div>
                        <div class="title">Movimiento es Tiempo</div>
                        <p class="desc">
                            Gestión centralizada para el control de la información.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <script src="assets/js/vendor-all.min.js"></script>
    <script src="assets/js/plugins/bootstrap.min.js"></script>
    <script src="assets/js/pcoded.min.js"></script>

    <script>
        (function () {
            const input = document.getElementById('hashpass');
            const toggleBtn = document.getElementById('togglePasswordBtn');

            if (input && toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = input.getAttribute('type') === 'password';

                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    toggleBtn.classList.toggle('is-visible', isPassword);
                });
            }
        })();
    </script>
</body>
</html>
<?php
ob_end_flush();
?>