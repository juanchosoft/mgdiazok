<?php

include './admin/include/head.php';
require './admin/include/generic_classes.php';
require_once __DIR__ . '/admin/classes/Colombia.php';

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$tipo   = $_GET['tipo'] ?? 'lideres';
$comuna = filter_input(INPUT_GET, 'comuna', FILTER_VALIDATE_INT) ?: 0;

$rows = [];
$isvalid = false;

if ($comuna > 0) {
    switch ($tipo) {
        case 'inscritos':
            $resp = Colombia::getInscritosByComuna(['comuna' => $comuna]);
            break;
        case 'reuniones':
            $resp = Colombia::getReunionesByComuna(['comuna' => $comuna]);
            break;
        case 'candidatos':
            $resp = Colombia::getCandidatosByComuna(['comuna' => $comuna]);
            break;
        default:
            $resp = Colombia::getLideresByComuna(['comuna' => $comuna]);
            break;
    }

    $isvalid = $resp['output']['valid'] ?? false;
    $rows    = $resp['output']['response'] ?? [];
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
switch ($tipo) {

    case 'reuniones':
        $allowedCols = [
            'created_at',
            'cantidad',
            'temas',
            'tipo',
            'observaciones',
            'candidato_nombre',
            'candidato_apellido',
            'candidato_aspirante',
            'candidato_partido'
        ];

        $pretty = [
            'created_at' => 'Fecha',
            'cantidad' => 'Cantidad',
            'temas' => 'Temas',
            'tipo' => 'Tipo',
            'observaciones' => 'Observaciones',
            'candidato_nombre' => 'Nombre ',
            'candidato_apellido' => 'Apellido ',
            'candidato_aspirante' => 'Aspirante',
            'candidato_partido' => 'Partido'
        ];
        break;

    case 'inscritos':
        $allowedCols = [
            'nombre','telefono','cedula','profesion','dtcreate_at'
        ];
        $pretty = [
            'nombre'=>'Nombre',
            
            'telefono'=>'Teléfono',
            'cedula'=>'Cédula',
            'profesion'=>'Profesión',
            
            'dtcreate_at'=>'Fecha registro'
        ];
        break;

    case 'candidatos':
        $allowedCols = [
            'nombre','apellido','partido','aspirante','telefono'
        ];
        $pretty = [
            'nombre'=>'Nombre',
            'apellido'=>'Apellido',
            'partido'=>'Partido',
            'aspirante'=>'Aspirante',
            'telefono'=>'Teléfono',
          
        ];
        break;

    default:
        $allowedCols = [
            'nombre','identificacion_tipo','identificacion_num','email','telefono',
            'tipo','tipo_persona','profesion','habilitado','observaciones','created_at'
        ];
        $pretty = [
            'nombre'=>'Nombre',
            'identificacion_tipo'=>'Tipo Identificación',
            'identificacion_num'=>'Número Identificación',
            'email'=>'Email',
            'telefono'=>'Teléfono',
            'tipo'=>'Tipo',
            'tipo_persona'=>'Tipo Persona',
            'profesion'=>'Profesión',
            'habilitado'=>'Habilitado',
            'observaciones'=>'Observaciones',
            'created_at'=>'Creado'
        ];
        break;
}


$fmtDate = static function ($val): string {
    if (!$val) return '';
    $ts = strtotime((string)$val);
    return $ts !== false ? date('Y-m-d H:i', $ts) : (string)$val;
};

$titulos = [
    'lideres'    => 'Listado de Líderes por Comuna',
    'inscritos'  => 'Listado de Inscritos por Comuna',
    'reuniones'  => 'Listado de Reuniones por Comuna',
    'candidatos' => 'Listado de Candidatos por Comuna'
];

$tituloVista = $titulos[$tipo] ?? $titulos['lideres'];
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
<?php if ($logo): ?>
<img src="<?= e($logo) ?>" style="height:55px" class="img-fluid img-thumbnail me-2">
<?php endif; ?>
<h5 class="mb-0"><?= e($tituloVista) ?> — <?= e($nombreProyecto) ?></h5>
</div>

<div class="card-body">

<?php if (!$comuna): ?>
<div class="alert alert-warning">No se recibió una comuna válida.</div>

<?php elseif (!$isvalid || empty($rows)): ?>
<div class="alert alert-info">No se encontraron registros.</div>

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
    if (in_array($h, ['created_at','dtcreate_at'])) $val = $fmtDate($val);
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
<a class="page-link" href="?comuna=<?= $comuna ?>&tipo=<?= e($tipo) ?>&page=<?= $page - 1 ?>">‹</a>
</li>

<li class="page-item <?= $page === 1 ? 'active' : '' ?>">
<a class="page-link" href="?comuna=<?= $comuna ?>&tipo=<?= e($tipo) ?>&page=1">1</a>
</li>

<?php if ($start > 2): ?>
<li class="page-item disabled"><span class="page-link">…</span></li>
<?php endif; ?>

<?php for ($i = $start; $i <= $end; $i++): ?>
<li class="page-item <?= $i === $page ? 'active' : '' ?>">
<a class="page-link" href="?comuna=<?= $comuna ?>&tipo=<?= e($tipo) ?>&page=<?= $i ?>"><?= $i ?></a>
</li>
<?php endfor; ?>

<?php if ($end < $totalPages - 1): ?>
<li class="page-item disabled"><span class="page-link">…</span></li>
<?php endif; ?>

<li class="page-item <?= $page === $totalPages ? 'active' : '' ?>">
<a class="page-link" href="?comuna=<?= $comuna ?>&tipo=<?= e($tipo) ?>&page=<?= $totalPages ?>"><?= $totalPages ?></a>
</li>

<li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
<a class="page-link" href="?comuna=<?= $comuna ?>&tipo=<?= e($tipo) ?>&page=<?= $page + 1 ?>">›</a>
</li>

</ul>
</nav>
<?php endif; ?>

<?php endif; ?>

<a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary mt-3">← Volver al mapa</a>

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

</body>
</html>
