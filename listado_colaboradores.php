<?php

include './admin/include/head.php';
require './admin/include/generic_classes.php';
require_once __DIR__ . '/admin/classes/Colombia.php';
require_once __DIR__ . '/admin/classes/Departamento.php';

$tipo = $_GET['tipo'] ?? 'colaboradores';
$mun = filter_input(INPUT_GET, 'mun', FILTER_VALIDATE_INT) ?: 0;
$dep = isset($_GET['dep']) && is_numeric($_GET['dep'])
    ? (int) $_GET['dep']
    : (int) Util::getDepartamentoPrincipal();
    $depSeleccionado = $dep ?: Util::getDepartamentoPrincipal();

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$optionDep = '';
if (($deps = Departamento::getAll(null)) && !empty($deps['output']['valid']) && !empty($deps['output']['response'])) {
    foreach ($deps['output']['response'] as $val) {
        $codigo = $val['codigo_departamento'];
        $selected = ((string)$codigo === (string)$depSeleccionado) ? 'selected' : '';
        $optionDep .= "<option $selected value='".e((string)$codigo)."'>".e($codigo.' - '.$val['departamento'])."</option>";
    }
}

$rows = [];
$isvalid = false;

if ($mun > 0) {
    $resp = Colombia::getColaboradoresByMunicipio([
        'municipio' => $mun,
        'departamento' => $depSeleccionado
    ]);

    $isvalid = $resp['output']['valid'] ?? false;
    $rows = $resp['output']['response'] ?? [];
}


$perPage = 10;
$page = max(1, (int)($_GET['page'] ?? 1));
$totalRows = count($rows);
$totalPages = (int)ceil($totalRows / $perPage);
$offset = ($page - 1) * $perPage;
$rowsPage = array_slice($rows, $offset, $perPage);

$nombreProyecto = Util::nombreDelProyecto();
$logo = '';
if ($cfg = Util::getInformacionConfiguracion()) {
    $logo = $cfg[0]['logo'] ?? '';
}

$allowedCols = [
    'nombre','identificacion_tipo','identificacion_num','email','telefono',
    'secretaria','contratista','profesion','observaciones','created_at'
];

$pretty = [
    'nombre'=>'Nombre',
    'identificacion_tipo'=>'Tipo Identificación',
    'identificacion_num'=>'Número Identificación',
    'email'=>'Email',
    'telefono'=>'Teléfono',
    'secretaria'=>'Secretaria',
    'contratista'=>'Contratista',
    'profesion'=>'Profesión',  
    'observaciones'=>'Observaciones',
    'created_at'=>'Creado'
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
<div class="row">
<div class="col-sm-12">

<div class="card">
<div class="card-header d-flex align-items-center">
<?php if (!empty($logo)): ?>
<img src="<?= e($logo) ?>" style="height:55px" class="img-fluid img-thumbnail me-2">
<?php endif; ?>
<h5 class="mb-0">
Listado de Colaboradores — <?= e($nombreProyecto) ?>
</h5>
</div>

<div class="card-body">

<?php
if ((int)$depSeleccionado === 68) {

    $mapasPorMunicipio = [
        68001 => 'bucaramanga'
    ];

    $slugMunicipio = $mapasPorMunicipio[$mun] ?? null;

    if ($slugMunicipio) {
        $mapaComunasPath = __DIR__ .
            "/admin/mapa_comunas/mapa_comunas_{$slugMunicipio}/mapa_comunas_{$slugMunicipio}.php";

        if (is_file($mapaComunasPath)) {
            $_GET['tipo'] = $tipo;
            include $mapaComunasPath;
        }
    }
}
?>

<form class="row g-3">
<div class="col-md-4">
<div class="form-floating">
<select class="form-select" disabled><?= $optionDep ?></select>
<label>Departamento</label>
</div>
</div>

<div class="col-md-4">
<div class="form-floating">
<select class="form-select" id="tbl_municipio_id"></select>
<label>Municipio</label>
</div>
</div>
</form>

<hr>

<?php if ($mun === 0): ?>
<div class="alert alert-info">Seleccione un municipio.</div>

<?php elseif (!$isvalid || empty($rows)): ?>
<div>No se encontraron líderes.</div>

<?php else: ?>

<div class="table-responsive">
<table class="table table-sm table-striped align-middle">
<thead class="table-light">
<tr>
<?php foreach ($allowedCols as $h): ?>
<th><?= e($pretty[$h]) ?></th>
<?php endforeach; ?>
</tr>
</thead>
<tbody>
<?php foreach ($rowsPage as $r): ?>
<tr>
<?php foreach ($allowedCols as $h):
$val = $r[$h] ?? '';
if ($h === 'created_at') $val = $fmtDate($val);
?>
<td><?= e((string)$val) ?></td>
<?php endforeach; ?>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>

<?php if ($totalPages > 1): ?>
<nav class="mt-3">
<ul class="pagination pagination-sm justify-content-end">

<?php
$range = 2;
$start = max(2, $page - $range);
$end   = min($totalPages - 1, $page + $range);
?>

<li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
  <a class="page-link"
     href="?mun=<?= $mun ?>&dep=<?= $depSeleccionado ?>&page=<?= $page - 1 ?>">
    ‹
  </a>
</li>

<li class="page-item <?= $page == 1 ? 'active' : '' ?>">
  <a class="page-link"
     href="?mun=<?= $mun ?>&dep=<?= $depSeleccionado ?>&page=1">
    1
  </a>
</li>

<?php if ($start > 2): ?>
<li class="page-item disabled">
  <span class="page-link">…</span>
</li>
<?php endif; ?>

<?php for ($i = $start; $i <= $end; $i++): ?>
<li class="page-item <?= $i == $page ? 'active' : '' ?>">
  <a class="page-link"
     href="?mun=<?= $mun ?>&dep=<?= $depSeleccionado ?>&page=<?= $i ?>">
    <?= $i ?>
  </a>
</li>
<?php endfor; ?>

<?php if ($end < $totalPages - 1): ?>
<li class="page-item disabled">
  <span class="page-link">…</span>
</li>
<?php endif; ?>

<li class="page-item <?= $page == $totalPages ? 'active' : '' ?>">
  <a class="page-link"
     href="?mun=<?= $mun ?>&dep=<?= $depSeleccionado ?>&page=<?= $totalPages ?>">
    <?= $totalPages ?>
  </a>
</li>

<li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
  <a class="page-link"
     href="?mun=<?= $mun ?>&dep=<?= $depSeleccionado ?>&page=<?= $page + 1 ?>">
    ›
  </a>
</li>

</ul>
</nav>
<?php endif; ?>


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
const DEPTO = <?= json_encode($depSeleccionado) ?>;
const MUN = <?= json_encode($mun ?: null) ?>;

document.addEventListener('DOMContentLoaded', () => {
  if (window.DEPARTAMENTO) {
    DEPARTAMENTO.getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio(DEPTO, MUN);
  }
  const selMun = document.getElementById('tbl_municipio_id');
  if (selMun) {
    selMun.addEventListener('change', () => {
      location.href = `?mun=${selMun.value}&dep=${DEPTO}&tipo=<?= e($tipo) ?>`;
    });
  }
});
</script>
</body>
</html>
