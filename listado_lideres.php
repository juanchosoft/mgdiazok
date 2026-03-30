<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

/* =========================
   Cargar clase Colombia
========================= */
$pathColombia = __DIR__ . '/admin/classes/Colombia.php';
if (!is_file($pathColombia)) $pathColombia = __DIR__ . '/admin/classes/colombia.php';
if (!is_file($pathColombia)) die('No se encontró el archivo de la clase Colombia en: ' . __DIR__ . '/admin/classes/');
require_once $pathColombia;
if (!class_exists('Colombia')) die('Se cargó el archivo, pero no existe la clase Colombia.');

require_once __DIR__ . '/admin/classes/Departamento.php';

/* =========================
   Parámetros
========================= */
$tipo = $_GET['tipo'] ?? 'lideres';
$mun  = filter_input(INPUT_GET, 'mun', FILTER_VALIDATE_INT) ?: 0;

$dep = isset($_GET['dep']) && is_numeric($_GET['dep'])
  ? (int) $_GET['dep']
  : (int) Util::getDepartamentoPrincipal();

$depSeleccionado = $dep ?: Util::getDepartamentoPrincipal();

/* =========================
   Helpers (blindados)
========================= */
if (!function_exists('e')) {
  function e($v): string {
    if ($v === null) return '';
    if (is_bool($v)) return $v ? '1' : '0';
    if (is_array($v) || is_object($v)) return '';
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
  }
}

$clean = static function ($v): string {
  $v = trim((string)$v);
  return $v === '' ? '' : preg_replace('/\s+/', ' ', $v);
};

$fmtDate = static function ($val): string {
  if (!$val) return '';
  $ts = strtotime((string)$val);
  return $ts !== false ? date('Y-m-d H:i', $ts) : (string)$val;
};

// Color determinístico (pastel) para chips de Secretarías (SIN mbstring)
if (!function_exists('secretariaBadgeStyle')) {
  function secretariaBadgeStyle(string $name): string {
    $name = trim($name);
    if ($name === '') return "background:#e9ecef;border:1px solid #ced4da;color:#495057;";

    $hash = substr(md5(strtolower($name)), 0, 6);
    $r = hexdec(substr($hash, 0, 2));
    $g = hexdec(substr($hash, 2, 2));
    $b = hexdec(substr($hash, 4, 2));

    // pastel elegante
    $r = (int)(($r + 255) / 2.2);
    $g = (int)(($g + 255) / 2.2);
    $b = (int)(($b + 255) / 2.2);

    return sprintf(
      "background: rgba(%d,%d,%d,.45); border:1px solid rgba(%d,%d,%d,.75); color:#0f172a;",
      $r, $g, $b, $r, $g, $b
    );
  }
}

/* =========================
   Departamentos (display)
========================= */
$optionDep = '';
$deps = Departamento::getAll(null);
if (!empty($deps['output']['valid']) && !empty($deps['output']['response'])) {
  foreach ($deps['output']['response'] as $val) {
    $codigo   = $val['codigo_departamento'];
    $selected = ((string)$codigo === (string)$depSeleccionado) ? 'selected' : '';
    $optionDep .= "<option {$selected} value='".e($codigo)."'>".e($codigo.' - '.$val['departamento'])."</option>";
  }
}

/* =========================
   Cargar datos
========================= */
$rows = [];
$isvalid = false;

if ($mun > 0) {
  $resp = Colombia::getColaboradoresByMunicipio([
    'municipio'    => $mun,
    'departamento' => 0
  ]);

  $isvalid = $resp['output']['valid'] ?? false;
  $rows    = $resp['output']['response'] ?? [];
}

/* =========================
   Config
========================= */
$nombreProyecto = Util::nombreDelProyecto();
$logo = '';
if ($cfg = Util::getInformacionConfiguracion()) $logo = $cfg[0]['logo'] ?? '';

/* =========================
   Normalizar rows
========================= */
$rowsFixed = [];
if (!empty($rows)) {
  foreach ($rows as $r) {
    $nombre   = $clean($r['nombre'] ?? '');
    $apellido = $clean($r['apellido'] ?? '');
    $usuario  = $clean($r['usuario_nombre'] ?? ($r['usuario'] ?? ''));

    $rowsFixed[] = [
      'id'               => $r['id'] ?? '',
      'secretaria'       => $clean($r['secretaria'] ?? ''),
      'contratista'      => $clean($r['contratista'] ?? ''),
      'nombre_completo'  => trim($nombre . ' ' . $apellido),
      'telefono'         => $clean($r['telefono'] ?? ''),
      'usuario'          => $usuario,
      'observaciones'    => $clean($r['observaciones'] ?? ''),
      'created_at'       => $fmtDate($r['created_at'] ?? ''),

      // Campos de puesto
      'municipio_puesto' => $clean($r['municipio_puesto'] ?? ''),
      'puesto_votacion'  => $clean($r['puesto_votacion'] ?? ''),
      'direccion_puesto' => $clean($r['direccion_puesto'] ?? ''),
      'mesa'             => $clean($r['mesa'] ?? ''),
    ];
  }
}
$rows = $rowsFixed;

/* =========================
   Filtros Secretaría ↔ Contratista (NO TOCAR)
========================= */
$pairs = [];
$secretarias  = [];
$contratistas = [];

if (!empty($rows)) {
  foreach ($rows as $r) {
    if (($r['secretaria'] ?? '') !== '') $secretarias[$r['secretaria']] = $r['secretaria'];
    if (($r['contratista'] ?? '') !== '') $contratistas[$r['contratista']] = $r['contratista'];

    if (($r['secretaria'] ?? '') !== '' && ($r['contratista'] ?? '') !== '') {
      $key = $r['secretaria'].'||'.$r['contratista'];
      $pairs[$key] = ['secretaria' => $r['secretaria'], 'contratista' => $r['contratista']];
    }
  }

  $sortFlags = defined('SORT_NATURAL') ? (SORT_NATURAL | SORT_FLAG_CASE) : SORT_STRING;
  ksort($secretarias, $sortFlags);
  ksort($contratistas, $sortFlags);
  $pairs = array_values($pairs);
}

/* =========================
   Agrupar: Secretaría + Contratista
========================= */
$groups = [];
foreach ($rows as $r) {
  $sec = trim((string)($r['secretaria'] ?? ''));
  $con = trim((string)($r['contratista'] ?? ''));
  $key = md5($sec . '||' . $con);

  if (!isset($groups[$key])) {
    $groups[$key] = [
      'key'         => $key,
      'secretaria'  => $sec,
      'contratista' => $con,
      'items'       => []
    ];
  }
  $groups[$key]['items'][] = $r;
}
$groups = array_values($groups);

// Ordenar grupos por Secretaría (A–Z) y luego por Contratista (SIN mbstring, SIN <=>)
usort($groups, function ($a, $b) {
  $secA = strtolower(trim((string)($a['secretaria'] ?? '')));
  $secB = strtolower(trim((string)($b['secretaria'] ?? '')));

  $cmp = strcmp($secA, $secB);
  if ($cmp !== 0) return $cmp;

  $conA = strtolower(trim((string)($a['contratista'] ?? '')));
  $conB = strtolower(trim((string)($b['contratista'] ?? '')));
  return strcmp($conA, $conB);
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php include './admin/include/generic_head.php'; ?>

  <!-- Bootstrap Icons (para íconos) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

  <style>
    .card-header.modern-header{
      background: linear-gradient(135deg, rgba(13,110,253,.12), rgba(32,201,151,.10));
      border-bottom: 1px solid rgba(0,0,0,.06);
    }
    .filters-panel{
      background: #fff;
      border: 1px solid rgba(0,0,0,.06);
      border-radius: 14px;
      padding: 14px;
      box-shadow: 0 8px 18px rgba(0,0,0,.05);
    }
    .filters-panel .form-floating > .form-select{ border-radius: 12px; }
    .filters-actions{ gap: 10px; }
    .badge-soft{
      background: rgba(13,110,253,.10);
      color: #0d6efd;
      border: 1px solid rgba(13,110,253,.20);
      font-weight: 700;
    }

    .modal-header{
      background: linear-gradient(135deg, rgba(13,110,253,.10), rgba(32,201,151,.10));
    }
    .table thead th{ white-space: nowrap; }

    /* Botón Ver Referidos - destacado */
    .btn-ref {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 14px;
      border-radius: 999px;
      font-weight: 800;
      font-size: 13px;
      letter-spacing: .2px;
      color: #fff;
      background: linear-gradient(135deg, #0d6efd, #20c997);
      border: none;
      box-shadow: 0 6px 16px rgba(13,110,253,.35);
      transition: all .25s ease;
      cursor: pointer;
    }
    .btn-ref i { font-size: 14px; }
    .btn-ref:hover {
      transform: translateY(-1px) scale(1.03);
      box-shadow: 0 10px 22px rgba(13,110,253,.45);
      background: linear-gradient(135deg, #0b5ed7, #198754);
    }
    .btn-ref:active {
      transform: scale(.97);
      box-shadow: 0 4px 10px rgba(13,110,253,.35);
    }
    .btn-ref .count {
      background: rgba(255,255,255,.25);
      padding: 2px 8px;
      border-radius: 999px;
      font-weight: 900;
      font-size: 12px;
    }

    /* Chips Secretarías */
    .sec-chip{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:6px 14px;
      border-radius:999px;
      font-weight:900;
      font-size:12px;
      letter-spacing:.3px;
      text-transform: uppercase;
      box-shadow: inset 0 -1px 0 rgba(255,255,255,.6);
      transition: transform .2s ease, box-shadow .2s ease;
      white-space: nowrap;
    }
    .sec-chip:hover{
      transform: translateY(-1px);
      box-shadow: 0 4px 12px rgba(0,0,0,.12);
    }
    .sec-chip i{ font-size:13px; opacity:.7; }
  </style>
</head>

<body>
<?php include './admin/include/navbar.php'; ?>
<?php include './admin/include/header.php'; ?>

<div class="content">
  <div class="pcoded-content">
    <div class="row">
      <div class="col-sm-12">

        <div class="card">
          <div class="card-header modern-header d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div class="d-flex align-items-center">
              <?php if (!empty($logo)): ?>
                <img src="<?= e($logo) ?>" style="height:50px" class="img-fluid img-thumbnail me-2" alt="Logo">
              <?php endif; ?>
              <div>
                <h5 class="mb-0">Listado de Colaboradores — <?= e($nombreProyecto ?? '') ?></h5>
                <small class="text-muted">Filtra por Secretaría y Contratista (relacionados)</small>
              </div>
            </div>

            <div class="d-flex align-items-center gap-2">
              <span class="badge badge-soft" id="badgeTotal">Total: <?= (int)count($groups) ?></span>
              <span class="badge bg-light text-dark border" id="badgeMostrando">Mostrando: <?= (int)count($groups) ?></span>
            </div>
          </div>

          <div class="card-body">

            <?php
            // BLOQUE MAPA (igual al tuyo)
            if ((int)($depSeleccionado ?? 0) === 68) {
              $mapasPorMunicipio = [68001 => 'bucaramanga'];
              $slugMunicipio = $mapasPorMunicipio[$mun] ?? null;

              if ($slugMunicipio) {
                $mapaComunasPath = __DIR__ . "/admin/mapa_comunas/mapa_comunas_{$slugMunicipio}/mapa_comunas_{$slugMunicipio}.php";
                if (is_file($mapaComunasPath)) {
                  $_GET['tipo'] = $tipo;
                  include $mapaComunasPath;
                }
              }
            }
            ?>

            <!-- Selectores principales -->
            <form class="row g-3 mb-3">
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

            <?php if ($mun === 0): ?>
              <div class="alert alert-info mb-0">Seleccione un municipio.</div>

            <?php elseif (!$isvalid || empty($rows)): ?>
              <div class="alert alert-warning mb-0">No se encontraron colaboradores.</div>

            <?php else: ?>

              <!-- Filtros modernos (relacionados) - NO TOCAR -->
              <div class="filters-panel mb-3">
                <div class="row g-3 align-items-end">
                  <div class="col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="filtroSecretaria">
                        <option value="">Todas las Secretarías</option>
                        <?php foreach ($secretarias as $s): ?>
                          <option value="<?= e($s) ?>"><?= e($s) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <label>Secretaría</label>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="form-floating">
                      <select class="form-select" id="filtroContratista">
                        <option value="">Todos los Contratistas</option>
                        <?php foreach ($contratistas as $c): ?>
                          <option value="<?= e($c) ?>"><?= e($c) ?></option>
                        <?php endforeach; ?>
                      </select>
                      <label>Contratista</label>
                    </div>
                  </div>

                  <div class="col-md-4 d-flex filters-actions">
                    <button type="button" id="btnLimpiarFiltros" class="btn btn-outline-secondary w-100">Limpiar</button>
                    <button type="button" id="btnVerTodo" class="btn btn-primary w-100">Ver todo</button>
                  </div>
                </div>
              </div>

              <!-- TABLA PRINCIPAL: Secretaría | Contratista | Ver referidos -->
              <div class="table-responsive">
                <table id="tblGrupos" class="table table-striped align-middle w-100">
                  <thead class="table-light">
                    <tr>
                      <th>Secretaría</th>
                      <th>Contratista/CPS</th>
                      <th style="width:220px;">Referidos</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($groups as $g): ?>
                      <?php
                        $sec = $g['secretaria'];
                        $con = $g['contratista'];
                        $items = $g['items'];
                        $count = count($items);
                        $modalId = 'modalRef_' . $g['key'];
                        $badgeStyle = secretariaBadgeStyle($sec);
                      ?>
                      <tr class="group-row"
                          data-secretaria="<?= e($sec) ?>"
                          data-contratista="<?= e($con) ?>">

                        <td>
                          <span class="sec-chip" style="<?= e($badgeStyle) ?>">
                            <i class="bi bi-building"></i>
                            <?= e($sec) ?>
                          </span>
                        </td>

                        <td class="fw-bold"><?= e($con) ?></td>

                        <td>
                          <button type="button"
                                  class="btn-ref"
                                  data-bs-toggle="modal"
                                  data-bs-target="#<?= e($modalId) ?>">
                            <i class="bi bi-people-fill"></i>
                            Ver referidos
                            <span class="count"><?= (int)$count ?></span>
                          </button>
                        </td>

                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <!-- MODALES (FUERA DE LA TABLA) -->
              <?php foreach ($groups as $g): ?>
                <?php
                  $sec     = $g['secretaria'];
                  $con     = $g['contratista'];
                  $items   = $g['items'];
                  $modalId = 'modalRef_' . $g['key'];

                  // Orden por puesto_votacion (A-Z) y luego mesa (numérico)
                  if (!empty($items) && is_array($items)) {
                    usort($items, function ($a, $b) {
                      $pa = strtolower(trim((string)($a['puesto_votacion'] ?? '')));
                      $pb = strtolower(trim((string)($b['puesto_votacion'] ?? '')));

                      if ($pa === $pb) {
                        $ma = (int) preg_replace('/\D+/', '', (string)($a['mesa'] ?? '0'));
                        $mb = (int) preg_replace('/\D+/', '', (string)($b['mesa'] ?? '0'));
                        if ($ma === $mb) return 0;
                        return ($ma < $mb) ? -1 : 1;
                      }
                      return strcmp($pa, $pb);
                    });
                  }
                ?>

                <div class="modal fade" id="<?= e($modalId) ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-xl modal-dialog-scrollable">
                    <div class="modal-content">
                      <div class="modal-header">
                        <div>
                          <h5 class="modal-title mb-0"><?= e($sec) ?></h5>
                          <small class="text-muted fw-bold"><?= e($con) ?></small>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>

                      <div class="modal-body">
                        <div class="table-responsive">
                          <table class="table table-sm table-striped align-middle w-100">
                            <thead class="table-light">
                              <tr>
                                <th>Nombre referido</th>
                                <th>Teléfono</th>
                                <th>Subido por</th>
                                <th>Municipio puesto</th>
                                <th>Puesto votación</th>
                                <th>Dirección puesto</th>
                                <th>Mesa</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php foreach ($items as $it): ?>
                                <tr>
                                  <td class="fw-bold"><?= e($it['nombre_completo'] ?? '') ?></td>
                                  <td><?= e($it['telefono'] ?? '') ?></td>
                                  <td><?= e($it['usuario'] ?? '') ?></td>
                                  <td><?= e($it['municipio_puesto'] ?? '') ?></td>
                                  <td class="fw-bold"><?= e($it['puesto_votacion'] ?? '') ?></td>
                                  <td><?= e($it['direccion_puesto'] ?? '') ?></td>
                                  <td><?= e($it['mesa'] ?? '') ?></td>
                                </tr>
                              <?php endforeach; ?>
                            </tbody>
                          </table>
                        </div>
                      </div>

                      <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>

            <?php endif; ?>

          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php include 'admin/include/scriptsgober360.php'; ?>

<!-- Bootstrap Bundle (Modal) - asegura que funcione el modal -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="admin/js/lib/util.js"></script>
<script src="admin/js/departamento.js"></script>

<script>
const DEPTO = <?= json_encode($depSeleccionado) ?>;
const MUN   = <?= json_encode($mun ?: null) ?>;
const PAIRS = <?= json_encode($pairs, JSON_UNESCAPED_UNICODE) ?>;

document.addEventListener('DOMContentLoaded', () => {

  // Municipios
  const selMun = document.getElementById('tbl_municipio_id');
  if (window.DEPARTAMENTO) {
    DEPARTAMENTO.getMunicipiosByDepartamentoIdV2SeteraCodigoMunicipio(DEPTO, MUN);
  }
  if (selMun) {
    selMun.addEventListener('change', () => {
      location.href = `?mun=${selMun.value}&dep=${DEPTO}&tipo=<?= e($tipo) ?>`;
    });
  }

  // Filtros (NO TOCAR: misma relación, aplicado a filas)
  const filtroSecretaria  = document.getElementById('filtroSecretaria');
  const filtroContratista = document.getElementById('filtroContratista');
  const btnLimpiar        = document.getElementById('btnLimpiarFiltros');
  const btnVerTodo        = document.getElementById('btnVerTodo');

  const badgeTotal     = document.getElementById('badgeTotal');
  const badgeMostrando = document.getElementById('badgeMostrando');

  const rows = Array.from(document.querySelectorAll('#tblGrupos tbody tr.group-row'));

  // --- construir mapas de relación ---
  const secToCons = {};
  const conToSecs = {};
  for (const p of PAIRS) {
    const s = (p.secretaria || '').trim();
    const c = (p.contratista || '').trim();
    if (!s || !c) continue;

    if (!secToCons[s]) secToCons[s] = new Set();
    secToCons[s].add(c);

    if (!conToSecs[c]) conToSecs[c] = new Set();
    conToSecs[c].add(s);
  }

  const allSecretarias = Array.from(new Set(PAIRS.map(x => x.secretaria))).filter(Boolean).sort((a,b)=>a.localeCompare(b,'es',{sensitivity:'base'}));
  const allContratistas = Array.from(new Set(PAIRS.map(x => x.contratista))).filter(Boolean).sort((a,b)=>a.localeCompare(b,'es',{sensitivity:'base'}));

  function setOptions(selectEl, placeholder, values, keepValue=true) {
    const current = selectEl.value;
    selectEl.innerHTML = '';
    const opt0 = document.createElement('option');
    opt0.value = '';
    opt0.textContent = placeholder;
    selectEl.appendChild(opt0);

    for (const v of values) {
      const op = document.createElement('option');
      op.value = v;
      op.textContent = v;
      selectEl.appendChild(op);
    }

    if (keepValue && current && values.includes(current)) {
      selectEl.value = current;
    } else {
      selectEl.value = '';
    }
  }

  let syncing = false;

  function aplicarFiltroVista() {
    const vSec = (filtroSecretaria.value || '').trim();
    const vCon = (filtroContratista.value || '').trim();

    let shown = 0;
    for (const tr of rows) {
      const sec = (tr.dataset.secretaria || '').trim();
      const con = (tr.dataset.contratista || '').trim();

      const okSec = !vSec || sec === vSec;
      const okCon = !vCon || con === vCon;

      if (okSec && okCon) {
        tr.style.display = '';
        shown++;
      } else {
        tr.style.display = 'none';
      }
    }

    badgeTotal.textContent = 'Total: ' + rows.length;
    badgeMostrando.textContent = 'Mostrando: ' + shown;
  }

  function syncFromSecretaria() {
    if (syncing) return;
    syncing = true;

    const sec = (filtroSecretaria.value || '').trim();
    if (!sec) {
      setOptions(filtroContratista, 'Todos los Contratistas', allContratistas, true);
    } else {
      const cons = Array.from(secToCons[sec] || []).sort((a,b)=>a.localeCompare(b,'es',{sensitivity:'base'}));
      setOptions(filtroContratista, 'Todos los Contratistas', cons, true);
    }

    syncing = false;
    aplicarFiltroVista();
  }

  function syncFromContratista() {
    if (syncing) return;
    syncing = true;

    const con = (filtroContratista.value || '').trim();
    if (!con) {
      setOptions(filtroSecretaria, 'Todas las Secretarías', allSecretarias, true);
    } else {
      const secs = Array.from(conToSecs[con] || []).sort((a,b)=>a.localeCompare(b,'es',{sensitivity:'base'}));
      setOptions(filtroSecretaria, 'Todas las Secretarías', secs, true);
    }

    syncing = false;
    aplicarFiltroVista();
  }

  filtroSecretaria.addEventListener('change', syncFromSecretaria);
  filtroContratista.addEventListener('change', syncFromContratista);

  btnLimpiar.addEventListener('click', () => {
    syncing = true;
    filtroSecretaria.value = '';
    filtroContratista.value = '';
    setOptions(filtroSecretaria, 'Todas las Secretarías', allSecretarias, false);
    setOptions(filtroContratista, 'Todos los Contratistas', allContratistas, false);
    syncing = false;
    aplicarFiltroVista();
  });

  btnVerTodo.addEventListener('click', () => {
    filtroSecretaria.value = '';
    filtroContratista.value = '';
    aplicarFiltroVista();
  });

  aplicarFiltroVista();
});
</script>

<?php include './admin/include/gerenic_footer.php'; ?>
<?php include './admin/include/gerenic_script.php'; ?>
</body>
</html>
