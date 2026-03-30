<?php
include './admin/include/head.php';

function getUrl()
{
  $port = $_SERVER["SERVER_PORT"];
  $nameServer = $port != "80" ? $_SERVER['SERVER_NAME'] . ":" . $port : $_SERVER['SERVER_NAME'];
  $url = sprintf(
    "%s://%s%s",
    isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' ? 'https' : 'http',
    $nameServer,
    $_SERVER['REQUEST_URI']
  );
  $final = str_replace(basename($_SERVER["SCRIPT_FILENAME"], '.php') . ".php", "", $url);
  $exists = strpos($final, "?");
  if ($exists == !false) {
    $final = substr($final, 0, $exists);
    return $final;
  } else {
    return $final;
  }
}

require_once './admin/include/generic_classes.php';
include './admin/db/colores.php';
include './admin/classes/Main.php';
include './admin/classes/MapaConfig.php';
include './admin/include/menu_movil_vistas.php';

// Permisos
$permissions = [
  'view' => SessionData::getPermission(70),
  'create' => SessionData::getPermission(71),
  'edit' => SessionData::getPermission(72),
];

// Validación de permiso de visualización
if (!$permissions['view']) {
  require_once 'permiso_denegado.php';
  exit;
}


try {
  $codigoDepartamento = isset($_REQUEST['dep']) ? $_REQUEST['dep'] : Util::getDepartamentoPrincipal();
  $mapaMostrar = MapaConfig::obtenerRutaMapa($codigoDepartamento);
} catch (InvalidArgumentException $e) {
  echo "<script>
      alert('Información enviada no es correcta');
      window.location = 'dashboard.php';
  </script>";
  exit;
}



// Información del main
$arr = Main::getDataMain(['codigoDepartamento' => $codigoDepartamento]);
$isvalid = $arr['output']['valid'];
$visitas = $arr['output']['visitas'];
$lideres = $arr['output']['lideres'];
$municipios = $arr['output']['municipios'];
$inscritos = $arr['output']['inscritos'];
$reuniones = $arr['output']['reuniones'];
$departamentoInfo = $arr['output']['departamento'];


// Información del proyecto
$config = Util::getInformacionConfiguracion();
$nombreProyecto = $config[0]['nombre_proyecto'] ?? '';
$logo = $config[0]['logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en-US" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
  <body>
    <main class="main" id="top">
      <?php include './admin/include/navbar.php'; ?>
      <?php include './admin/include/header.php'; ?>

      <div class="content">
        <div class="pb-5">
          <div class="col-12 col-xxl-20">
            <div class="mb-8">
              <div class="d-flex align-items-center mb-2">
                <?php if (!empty($logo)): ?>
                  <img src="<?php echo htmlspecialchars($logo); ?>" alt="Logo" style="height: 55px;" class="img-fluid img-thumbnail me-3">
                <?php endif; ?>
                <h2 class="mb-0">Dashboard General - Colombia</h2>
                <input type="hidden" id="codigoDepartamentoSeleccionado" name="codigoDepartamentoSeleccionado" value="<?php echo ($codigoDepartamento); ?>">
              </div>
              <!-- <h5 class="text-body-tertiary fw-semibold">Aquí encontrarás información importante sobre tus métricas</h5> -->
            </div>

            <div class="row align-items-center g-4">
              <div class="col-12 col-md-auto">
                <div class="d-flex align-items-center">
                  <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                    <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-success-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                    <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-success" data-fa-transform="up-4 right-3 grow-2"></span>
                    <span class="fa-stack-1x fa-solid fa-star text-success" data-fa-transform="shrink-2 up-8 right-6"></span>
                  </span>
                  <div class="ms-3">
                    <h4 class="mb-0">Visitas realizadas a Municipios</h4>
                    <center><h4><?php echo (int)$municipios; ?></h4></center>
                  </div>
                </div>
              </div>

              <div class="col-12 col-md-auto">
                <div class="d-flex align-items-center">
                  <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                    <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-warning-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                    <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-warning" data-fa-transform="up-4 right-3 grow-2"></span>
                    <span class="fa-stack-1x fa-solid fa-pause text-warning" data-fa-transform="shrink-2 up-8 right-6"></span>
                  </span>
                  <div class="ms-3">
                    <h4 class="mb-0">Cantidad de Inscritos</h4>
                    <center><h4><?php echo (int)$inscritos; ?></h4></center>
                    <p class="text-body-secondary fs-9 mb-0">Cantidad de Personas inscritas a nivel nacional</p>
                  </div>
                </div>
              </div>

              <div class="col-12 col-md-auto">
                <div class="d-flex align-items-center">
                  <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                    <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-danger-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                    <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-danger" data-fa-transform="up-4 right-3 grow-2"></span>
                    <span class="fa-stack-1x fa-solid fa-xmark text-danger" data-fa-transform="shrink-2 up-8 right-6"></span>
                  </span>
                  <div class="ms-3">
                    <h4 class="mb-0">Cantidad Líderes</h4>
                    <center><h4><?php echo (int)$lideres; ?></h4></center>
                    <p class="text-body-secondary fs-9 mb-0">Cantidad de Líderes inscritos a nivel nacional</p>
                  </div>
                </div>
              </div>

              <div class="col-12 col-md-auto">
                <div class="d-flex align-items-center">
                  <span class="fa-stack" style="min-height: 46px; min-width: 46px;">
                    <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-primary-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                    <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-primary" data-fa-transform="up-4 right-3 grow-2"></span>
                    <span class="fa-stack-1x fa-solid fa-chart-line text-primary" data-fa-transform="shrink-2 up-8 right-6"></span>
                  </span>
                  <div class="ms-3">
                    <h4 class="mb-0">Cantidad De Reuniones Realizadas</h4>
                    <center><h4><?php echo (int)$reuniones; ?></h4></center>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-5">

              <!-- Columna izquierda: Mapa -->
              <div class="col-12 col-lg-7">
                <div class="card h-100 shadow-none border">
                  <div class="card-body p-3">
                    <h5 class="mb-3">Departamento de <?php echo $departamentoInfo; ?></h5>
                    <div class="cuerpoMapa w-100">
                      <div class="santander munis">
                        <?php require_once $mapaMostrar; ?>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

                <div class="col-12 col-lg-5">
                  <div class="row g-4">

                    <div class="col-12">
                      <?php include __DIR__ . '/admin/include/tbl_colores_lideres.php'; ?>
                    </div>

                    <!-- Gráfica 1 -->
                    <div class="col-12">
                      <div class="card h-100 shadow-none border">
                        <div class="card-body p-3">
                          <div id="chartDonutA" style="height: 240px;"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Gráfica 2 -->
                    <div class="col-12">
                      <div class="card h-100 shadow-none border">
                        <div class="card-body p-3">
                          <div id="chartDonutB" style="height: 240px;"></div>
                        </div>
                      </div>
                    </div>

                    <!-- Gráfica 3 -->
                    <div class="col-12">
                      <div class="card h-100 shadow-none border">
                        <div class="card-body p-3">
                          <div id="chartDonutC" style="height: 240px;"></div>
                        </div>
                      </div>
                    </div>

                  </div>
                </div>



          <script>
            var navbarTopStyle = window.config?.config?.phoenixNavbarTopStyle;
            var navbarTop = document.querySelector('.navbar-top');
            if (navbarTop && navbarTopStyle === 'darker') {
              navbarTop.setAttribute('data-navbar-appearance', 'darker');
            }
            var navbarVerticalStyle = window.config?.config?.phoenixNavbarVerticalStyle;
            var navbarVertical = document.querySelector('.navbar-vertical');
            if (navbarVertical && navbarVerticalStyle === 'darker') {
              navbarVertical.setAttribute('data-navbar-appearance', 'darker');
            }
          </script>
        </div>
      </div>
    </main>

    <?php include 'admin/include/gerenic_script.php'; ?>
      <style>
    .mapaClick {
  transition: all 0.2s ease-in-out;
  transform-origin: center;
}

.mapaClick:hover {
  stroke: rgb(0, 238, 255);
  stroke-width: 2px;
  filter: drop-shadow(0 0 4px rgba(0, 0, 0, 0.7));
  cursor: pointer;
}

  </style>
    <script src="assets/js/vendor-all.min.js"></script>
    <script src="assets/js/plugins/bootstrap.min.js"></script>
    <script src="assets/js/pcoded.min.js"></script>

    <!-- Luego tu script -->
    <script src="admin/js/dashboard.js"></script>

    <!-- prism / charts -->
    <script src="assets/js/plugins/prism.js"></script>
    <script src="assets/js/plugins/apexcharts.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <?php include 'admin/include/scriptsgober360.php'; ?>

    <script>
      loadChartData();
    </script>
</html>
