<?php

include './admin/include/head.php';
require './admin/include/generic_classes.php';
require_once __DIR__ . '/admin/classes/Colombia.php';
require_once __DIR__ . '/admin/classes/Departamento.php';
$tipo = $_GET['tipo'] ?? 'lideres';

$mun = filter_input(INPUT_GET, 'mun', FILTER_VALIDATE_INT) ?: 0;
$dep = filter_input(INPUT_GET, 'dep', FILTER_VALIDATE_INT) ?: 0;
$depSeleccionado = $dep ?:  Util::getDepartamentoPrincipal();

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$optionDep = '';
if (($deps = Departamento::getAll(null)) && !empty($deps['output']['valid']) && !empty($deps['output']['response'])) {
  foreach ($deps['output']['response'] as $val) {
    $codigo =  $val['codigo_departamento'];
    $selected = ((string)$codigo === (string)$depSeleccionado) ? 'selected' : '';
    $optionDep .= "<option $selected value='" . e((string) $codigo) . "'>" . e($codigo . ' - ' . $val['departamento']) . "</option>";
  }
}

$rows = [];
$isvalid = false;
if ($mun > 0) {
  $resp = Colombia::getLideresByMunicipio(['municipio' => $mun, 'departamento' => $depSeleccionado]);
  $isvalid = $resp['output']['valid'] ?? false;
  $rows    = $resp['output']['response'] ?? [];
}

$nombreProyecto = Util::nombreDelProyecto();
$logo = '';
if ($cfg = Util::getInformacionConfiguracion()) {
  $logo = $cfg[0]['logo'] ?? '';
}

$allowedCols = [
  'nombre','identificacion_tipo','identificacion_num','email','telefono','tipo','tipo_persona','profesion','habilitado','observaciones','created_at'
];
$pretty = [
  'nombre'=>'Nombre','identificacion_tipo'=>'Tipo Identificación','identificacion_num'=>'Número Identificación','email'=>'Email','telefono'=>'Teléfono','tipo'=>'Tipo','tipo_persona'=>'Tipo Persona','profesion'=>'Profesión','habilitado'=>'Habilitado','observaciones'=>'Observaciones','created_at'=>'Creado'
];

$fmtDate = static function ($val): string {
  if (!$val) return '';
  $ts = strtotime((string)$val);
  return $ts !== false ? date('Y-m-d H:i', $ts) : (string)$val;
};
?>
<body>
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <div class="pcoded-content">
      <div id="divListadoLideres" class="row">
        <div class="col-sm-12">
          <div class="card">
            <div class="card-header d-flex align-items-center">
              <?php if (!empty($logo)): ?>
                <img src="<?php echo e($logo); ?>" alt="Logo" style="height:55px" class="img-fluid img-thumbnail me-2">
              <?php endif; ?>
              <h5 class="mb-0" style="font-size:20px;">
                <i class="uil uil-users-alt me-2" style="color:black;font-size:1.6rem;"></i>
                Listado de Líderes — <?php echo e($nombreProyecto); ?>
              </h5>
            </div>

            <div class="card-body">
<?php
$tipoMapa = $_GET['tipo'] ?? 'lideres';
$mun      = (int)($_GET['mun'] ?? 0);

// mapeo para unico mapa de comunas existente 
$mapasPorMunicipio = [
    68001 => 'bucaramanga',
];

// slug dinámico
$slugMunicipio = $mapasPorMunicipio[$mun] ?? 'bucaramanga';

// path final
$mapaComunasPath = __DIR__ .
    "/admin/mapa_comunas/mapa_comunas_{$slugMunicipio}/mapa_comunas_{$slugMunicipio}.php";

if (is_file($mapaComunasPath)) {
    include $mapaComunasPath;
} else {
    echo '<div class="alert alert-warning text-center mb-3">
            Mapa de comunas no disponible
          </div>';
}

?>


              <form id="formFiltros" class="row g-3">

                <!-- Departamento -->
                <div class="col-md-4">
                  <div class="form-floating">
                    <select
                      class="form-select"
                      id="tbl_departamento_id"
                      name="tbl_departamento_id"
                      disabled
                    >
                      <?php echo $optionDep; ?>
                    </select>
                    <label for="tbl_departamento_id">
                      Departamento <span class="text-danger">*</span>
                    </label>
                  </div>
                </div>

                <!-- Municipio -->
                <div class="col-md-4">
                  <div class="form-floating">
                    <select
                      class="form-select"
                      id="tbl_municipio_id"
                      name="tbl_municipio_id"
                    ></select>
                    <label for="tbl_municipio_id">
                      Municipio <span class="text-danger">*</span>
                    </label>
                  </div>
                </div>

                <!-- Tipo de dato (Mapa) -->
               

              </form>


              <hr>

              <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div class="small text-muted">
                  <?php if ($mun > 0): ?>
                    Municipio: <b><?php echo e((string)$mun); ?></b> · Dep: <b><?php echo e((string)$depSeleccionado); ?></b>
                  <?php else: ?>
                    <b>Seleccione un municipio para ver los líderes</b>
                  <?php endif; ?>
                </div>
                <div class="d-flex align-items-center gap-2">
                  <label for="q" class="form-label mb-0 small">Buscar</label>
                  <input id="q" type="search" class="form-control form-control-sm" placeholder="Filtrar en la tabla...">
                </div>
              </div>

              <?php if ($mun === 0): ?>
                <div class="alert alert-info mb-0">Use el selector superior para escoger el municipio.</div>
              <?php elseif (!$isvalid || empty($rows)): ?>
                <div>No se encontraron líderes registrados para este municipio.</div>
              <?php else: ?>
                <?php
                  $filteredRows = array_map(function(array $row) use ($allowedCols) {
                    $clean = [];
                    foreach ($allowedCols as $c) { $clean[$c] = $row[$c] ?? ''; }
                    return $clean;
                  }, $rows);
                  $headers = $allowedCols;
                ?>
                <div class="table-responsive">
                  <table id="tabla" class="table table-sm table-striped align-middle">
                    <thead class="table-light">
                      <tr>
                        <?php foreach ($headers as $h): ?>
                          <th><?php echo e($pretty[$h] ?? strtoupper(str_replace('_',' ',$h))); ?></th>
                        <?php endforeach; ?>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($filteredRows as $r): ?>
                        <tr>
                          <?php foreach ($headers as $h):
                            $val = $r[$h] ?? '';
                            if ($h === 'created_at') { $val = $fmtDate($val); }
                          ?>
                            <td><?php echo e((string)$val); ?></td>
                          <?php endforeach; ?>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              <?php endif; ?>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include 'admin/include/scriptsgober360.php'; ?>
  <script src="assets/js/vendor-all.min.js"></script>
  <script src="assets/js/plugins/bootstrap.min.js"></script>
  <script src="assets/js/pcoded.min.js"></script>
  <script src="admin/js/departamento.js"></script>

  <script>
    (() => {
      const q = document.getElementById('q');
      const tabla = document.getElementById('tabla');
      if (!q || !tabla || !tabla.tBodies[0]) return;
      const rows = Array.from(tabla.tBodies[0].rows);
      q.addEventListener('input', () => {
        const term = q.value.toLowerCase().trim();
        rows.forEach(tr => { tr.style.display = tr.textContent.toLowerCase().includes(term) ? '' : 'none'; });
      });
    })();

    const DEPTO_PRINCIPAL = <?php echo json_encode($depSeleccionado, JSON_UNESCAPED_UNICODE); ?>;
    const MUN_INICIAL     = <?php echo json_encode($mun ?: null, JSON_UNESCAPED_UNICODE); ?>;

    document.addEventListener('DOMContentLoaded', () => {
      const selTipo = document.getElementById('filtroMapa');

if (selTipo) {
  selTipo.addEventListener('change', () => {
    const tipoSel = selTipo.value;

    const params = new URLSearchParams({
      mun: selMun ? selMun.value : <?= json_encode($mun) ?>,
      dep: String(DEPTO_PRINCIPAL),
      tipo: tipoSel
    });

    window.location.href =
      `${window.location.origin}${window.location.pathname}?${params.toString()}`;
  });
}

      if (window.DEPARTAMENTO && typeof DEPARTAMENTO.getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio === 'function') {
        DEPARTAMENTO.getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio(DEPTO_PRINCIPAL, MUN_INICIAL);
      }
      const selMun = document.getElementById('tbl_municipio_id');
      if (!selMun) return;
      selMun.addEventListener('change', () => {
        const munSel = selMun.value || '';
const params = new URLSearchParams({
  mun: munSel,
  dep: String(DEPTO_PRINCIPAL),
  tipo: <?php echo json_encode($tipo); ?>
});
        window.location.href = `${window.location.origin}${window.location.pathname}?${params.toString()}`;
      });
    });
  </script>
</body>
</html>
