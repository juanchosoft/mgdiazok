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
  $final =  str_replace(basename($_SERVER["SCRIPT_FILENAME"], '.php') . ".php", "", $url);
  $exists = strpos($final, "?");
  if ($exists == !false) {
    $final =  substr($final, 0, $exists);
    return $final;
  } else {
    return $final;
  }
}

require_once './admin/include/generic_classes.php';
include './admin/classes/Colombia.php';
include './admin/classes/Ciudad.php';
require './admin/classes/Departamento.php';
include './admin/classes/Lideres.php';
include './admin/db/colores.php';
include './admin/classes/Main.php';

// Obtener permisos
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

// Información del dashboard principal
$arr = Main::getDataMain(null);
$lideres = $arr['output']['lideres'];

// Información del proyecto
$config = Util::getInformacionConfiguracion();
$nombreProyecto = $config[0]['nombre_proyecto'] ?? '';
$logo = $config[0]['logo'] ?? '';
?>
<!DOCTYPE html>
<html lang="en-US" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    /* Efectos del mapa */
    .mapaClick {
      transition: all 0.2s ease-in-out;
      cursor: pointer;
      transform-origin: center;
    }

    .mapaClick:hover {
      stroke: rgb(0, 238, 255);
      stroke-width: 2px;
      filter: drop-shadow(0 0 4px rgba(0, 0, 0, 0.7));
    }

    /* Leyenda flotante */
   .leyenda-mapa {
  position: absolute;
  top: 20px;
  right: 20px;
  left: auto;
  bottom: auto;

  background: rgba(255, 255, 255, 0.95);
  padding: 12px 14px;
  border-radius: 10px;
  font-size: 0.75rem;
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
  z-index: 25;
}
    #fingerClick {
        position: absolute;
        width: 60px;
        top: 50%;
        left: 60%;
        z-index: 10;
        pointer-events: none;
        animation: tapAnim 2s infinite;
    }

    .hide-finger {
        display: none !important;
    }

    @keyframes tapAnim {
        0%, 100% { transform: scale(1); opacity: 0.8; }
        50% { transform: scale(0.8); opacity: 0.5; }
    }
</style>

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
              <h2 class="mb-0">Mapa Nacional de Líderes</h2>
            </div>
          </div>

          <div class="row align-items-center g-4">
            <div class="col-12 col-md-auto">
              <div class="d-flex align-items-center">
                <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                  <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-success-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                  <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-success" data-fa-transform="up-4 right-3 grow-2"></span>
                  <span class="fa-stack-1x fa-solid fa-users text-success" data-fa-transform="shrink-2 up-8 right-6"></span>
                </span>
                <div class="ms-3">
                  <h4 class="mb-0">Total Nacional</h4>
                  <center>
                    <h4><?php echo number_format($lideres); ?></h4>
                  </center>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-auto">
              <div class="d-flex align-items-center">
                <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                  <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-warning-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                  <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-warning" data-fa-transform="up-4 right-3 grow-2"></span>
                  <span class="fa-stack-1x fa-solid fa-building text-warning" data-fa-transform="shrink-2 up-8 right-6"></span>
                </span>
                <div class="ms-3">
                  <h4 class="mb-0">Total Senado</h4>
                  <center>
                    <h4 id="totalSenado">-</h4>
                  </center>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-auto">
              <div class="d-flex align-items-center">
                <span class="fa-stack" style="min-height: 46px;min-width: 46px;">
                  <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-danger-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                  <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-danger" data-fa-transform="up-4 right-3 grow-2"></span>
                  <span class="fa-stack-1x fa-solid fa-landmark text-danger" data-fa-transform="shrink-2 up-8 right-6"></span>
                </span>
                <div class="ms-3">
                  <h4 class="mb-0">Total Cámara</h4>
                  <center>
                    <h4 id="totalCamara">-</h4>
                  </center>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-auto">
              <div class="d-flex align-items-center">
                <span class="fa-stack" style="min-height: 46px; min-width: 46px;">
                  <span class="fa-solid fa-square fa-stack-2x dark__text-opacity-50 text-primary-light" data-fa-transform="down-4 rotate--10 left-4"></span>
                  <span class="fa-solid fa-circle fa-stack-2x stack-circle text-stats-circle-primary" data-fa-transform="up-4 right-3 grow-2"></span>
                  <span class="fa-stack-1x fa-solid fa-map text-primary" data-fa-transform="shrink-2 up-8 right-6"></span>
                </span>
                <div class="ms-3">
                  <h4 class="mb-0">Departamentos</h4>
                  <center>
                    <h4 id="totalDepartamentos">-</h4>
                  </center>
                </div>
              </div>
            </div>
          </div>

      <div class="row mt-5">

        <!-- Columna izquierda: Mapa -->
        <div class="col-12 col-lg-7">
          <div class="card h-100 shadow-none border">
            <div class="card-body p-3">
              <h5 class="mb-3"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Mapa Encuesta</h5>
              <div class="cuerpoMapa w-100" style="position: relative;">

                <img id="fingerClick" src="assets/img/admin/finger.png" alt="Interactivo">

                <div id="mapaContainer">
                  <?php include './admin/mapa_colombia_v2/mapa_index.php'; ?>
                </div>

                <div class="leyenda-mapa border">
                  <h6 class="fw-bold mb-2 small">Cantidad de Líderes</h6>
                  <div class="d-flex flex-column gap-1">
                    <div class="d-flex align-items-center gap-2">
                      <span style="width:12px; height:12px; background:#ffffff; border-radius:2px; border:0.2px solid #000000;"></span>
                      Sin datos
                    </div>
                    <div class="d-flex align-items-center gap-2"><span style="width:12px; height:12px; background:#dc3545; border-radius:2px;"></span> 1 - 50</div>
                    <div class="d-flex align-items-center gap-2"><span style="width:12px; height:12px; background:#ffc107; border-radius:2px;"></span> 51 - 100</div>
                    <div class="d-flex align-items-center gap-2"><span style="width:12px; height:12px; background:#0d6efd; border-radius:2px;"></span> 101 - 150</div>
                    <div class="d-flex align-items-center gap-2"><span style="width:12px; height:12px; background:#198754; border-radius:2px;"></span> 151+</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-lg-5">
          <div class="row g-4">

            <div class="col-12">
              <div class="card mb-3 border shadow-sm">
                <div class="card-body py-3">
                  <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                    <div>
                      <h6 class="mb-1 fw-semibold">Filtro de Corporación</h6>
                      <small class="text-muted">
                        Selecciona el tipo de líderes a visualizar en el mapa
                      </small>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-funnel-fill text-primary fs-5"></i>
                      <div class="btn-group" role="group">
                        <input type="radio" class="btn-check" name="filtroLideres" id="filtroTodos" value="todos" checked>
                        <label class="btn btn-outline-primary btn-sm" for="filtroTodos">Todos</label>
                        <input type="radio" class="btn-check" name="filtroLideres" id="filtroSenado" value="senado">
                        <label class="btn btn-outline-success btn-sm" for="filtroSenado">Senado</label>
                        <input type="radio" class="btn-check" name="filtroLideres" id="filtroCamara" value="camara">
                        <label class="btn btn-outline-warning btn-sm" for="filtroCamara">Cámara</label>
                      </div>
                    </div>

                  </div>
                </div>
              </div>

              <!-- <div class="card border shadow-sm">
                <div class="card-body p-3">
                  <h6 class="fw-bold mb-3">Leyenda de Colores</h6>
                  <table class="table table-sm table-bordered mb-0">
                    <thead>
                      <tr>
                        <th>Color</th>
                        <th>Rango</th>
                        <th>Nivel</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><span style="display:inline-block; width:20px; height:20px; background:#f4ececed; border:1px solid #ccc;"></span></td>
                        <td>0</td>
                        <td>Sin datos</td>
                      </tr>
                      <tr>
                        <td><span style="display:inline-block; width:20px; height:20px; background:#dc3545; border:1px solid #ccc;"></span></td>
                        <td>1 - 50</td>
                        <td>Bajo</td>
                      </tr>
                      <tr>
                        <td><span style="display:inline-block; width:20px; height:20px; background:#ffc107; border:1px solid #ccc;"></span></td>
                        <td>51 - 100</td>
                        <td>Medio</td>
                      </tr>
                      <tr>
                        <td><span style="display:inline-block; width:20px; height:20px; background:#0d6efd; border:1px solid #ccc;"></span></td>
                        <td>101 - 150</td>
                        <td>Alto</td>
                      </tr>
                      <tr>
                        <td><span style="display:inline-block; width:20px; height:20px; background:#198754; border:1px solid #ccc;"></span></td>
                        <td>151+</td>
                        <td>Muy Alto</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div> -->

            <!-- Información de ayuda -->
            <div class="col-12">
              <div class="card border shadow-sm">
                <div class="card-body p-3">
                  <div class="text-center py-4">
                    <i class="bi bi-info-circle text-primary" style="font-size: 3rem;"></i>
                    <h6 class="fw-bold mt-3 mb-2">Cómo usar el mapa</h6>
                    <p class="text-muted small mb-0">
                      Haz clic en cualquier departamento del mapa para ver estadísticas detalladas de líderes en esa región.
                    </p>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>

      <div class="row mt-2">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <h5 class="fw-bold mb-4"><i class="bi bi-trophy-fill text-warning me-2"></i>Top 5 Departamentos con Más Líderes</h5>
              <div id="top5Departamentos" style="height: 350px;"></div>
            </div>
          </div>
        </div>
      </div>

        </div>
      </div>
    </div>
  </main>

  <!-- Modal de Departamento -->
<div class="modal fade" id="modalDepartamento" tabindex="-1" aria-labelledby="modalDepartamentoLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden bg-light">

      <!-- Header -->
  <div class="modal-header border-0 px-4 px-md-5 pt-4 pb-3 bg-white">
  <div class="w-100 position-relative text-center">

    <!-- Botón cerrar -->
    <button
      type="button"
      class="btn-close position-absolute top-0 end-0 mt-1"
      data-bs-dismiss="modal"
      aria-label="Close">
    </button>

    <!-- Título -->
    <h4
      id="modalDepartamentoLabel"
      class="fw-bold text-uppercase mb-1"
      style="letter-spacing:1.2px; color:#2c3e50;"
    >
      SANTANDER
    </h4>

    <!-- Subtítulo -->
    <p class="text-muted small mb-0">
      Distribución de líderes
    </p>

  </div>
</div>


      <!-- Body -->
      <div class="modal-body px-4 px-md-5 pt-0 pb-4">


        <!-- Estadísticas -->
        <div class="d-flex flex-column gap-3">

          <!-- Total líderes -->
          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3">
                <img src="assets/img/icons/senado/todosli.png" alt="Total líderes">
              </div>

              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Total de Líderes</h6>
                <small class="text-muted">Cantidad</small>
              </div>

              <div class="text-end">
                <h5 class="mb-0 fw-bold text-primary" style="font-size:25px"id="modalDepTotal">0</h5>
              </div>
            </div>

            <div class="progress progress-soft">
              <div
                class="progress-bar bg-gradient-primary"
                role="progressbar"
                style="width:100%">
              </div>
            </div>
          </div>

          <!-- Senado -->
          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3">
                <img src="assets/img/icons/senado/senado.png" alt="Senado">
              </div>

              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Senado</h6>
                <small class="text-muted">Líderes</small>
              </div>

              <div class="text-end">
                <h5 class="mb-0 fw-bold text-success" style="font-size:25px" id="modalDepSenado">0</h5>
                <small class="text-muted fw-semibold" style="font-size:15px" id="modalPorcentajeSenado">0%</small>
              </div>
            </div>

            <div class="progress progress-soft">
              <div
                class="progress-bar bg-gradient-success"
                id="modalProgressSenado"
                role="progressbar"
                style="width:0%">
              </div>
            </div>
          </div>

          <!-- Cámara -->
          <div class="estadistica-card">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3">
                <img src="assets/img/icons/senado/camara.png" alt="Cámara">
              </div>

              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Cámara de Representantes</h6>
                <small class="text-muted">Líderes</small>
              </div>

              <div class="text-end">
                <h5 class="mb-0 fw-bold text-danger" style="font-size:25px" id="modalDepCamara">0</h5>
                <small class="text-muted fw-semibold" style="font-size:15px" id="modalPorcentajeCamara">0%</small>
              </div>
            </div>

            <div class="progress progress-soft">
              <div
                class="progress-bar bg-gradient-danger"
                id="modalProgressCamara"
                role="progressbar"
                style="width:0%">
              </div>
            </div>
          </div>

          <!-- Peso nacional -->
          <div class="estadistica-card border-top pt-3 mt-2">
            <div class="d-flex align-items-center mb-2">
              <div class="icon-stat me-3">
                <img src="assets/img/icons/senado/todos.png" alt="Total nacional">
              </div>

              <div class="flex-grow-1">
                <h6 class="mb-0 fw-semibold text-dark">Peso en el total nacional</h6>
                <small class="text-muted">Porcentaje país</small>
              </div>

              <div class="text-end">
                <h5 class="mb-0 fw-bold text-secondary" style="font-size:25px" id="modalPorcentajeNacional">0%</h5>
              </div>
            </div>

            <div class="progress progress-soft">
              <div
                class="progress-bar bg-gradient-secondary"
                id="modalProgressNacional"
                role="progressbar"
                style="width:0%">
              </div>
            </div>
          </div>

        </div>

      </div>
    </div>
  </div>
</div>

  <?php include 'admin/include/gerenic_script.php'; ?>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/vendor-all.min.js"></script>
  <script src="assets/js/pcoded.min.js"></script>
  <script src="vendors/echarts/echarts.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  <script src="admin/js/mapa_nacional_lideres.js"></script>
  <?php include 'admin/include/scriptsgober360.php'; ?>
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

</body>
</html>