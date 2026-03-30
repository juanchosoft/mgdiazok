<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// =======================
// PERMISOS
// =======================
$view = SessionData::getPermission(73);
if (!$view) {
  require 'permiso_denegado.php';
  exit;
}

// =======================
// FECHA ACTUAL (COLOMBIA)
// =======================
date_default_timezone_set('America/Bogota');
$fechaHoy = date('Y-m-d');

$fechaFiltro = isset($_GET['fecha']) && $_GET['fecha'] !== ''
  ? $_GET['fecha']
  : $fechaHoy;

// =======================
// CONSULTA
// =======================
$db  = new DbConection();
$pdo = $db->openConect();

$sql = "
SELECT 
  u.nombre,
  DATE(l.fecha_verificacion) AS fecha,
  COUNT(*) AS total_registros
FROM tbl_lideres l
INNER JOIN tbl_usuarios u 
  ON l.tbl_usuario_id_verificado = u.id
WHERE DATE(l.fecha_verificacion) = :fecha
GROUP BY u.nombre, DATE(l.fecha_verificacion)
ORDER BY u.nombre ASC
";

$stmt = $pdo->prepare($sql);
$stmt->bindParam(':fecha', $fechaFiltro);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// =======================
// SUMATORIA TOTAL
// =======================
$totalGeneral = 0;
foreach ($data as $r) {
  $totalGeneral += (int)$r['total_registros'];
}
?>

<body>
<main class="main" id="top">

<?php include './admin/include/navbar.php'; ?>
<?php include './admin/include/header.php'; ?>

<!-- (Opcional pero recomendado en tus vistas) -->
<?php if (file_exists('./admin/include/menu_movil_vistas.php')) { include './admin/include/menu_movil_vistas.php'; } ?>

<div class="content">
  <div class="col-11 col-xl-11 mx-auto">

    <div class="card shadow border my-4">
      <div class="card-header bg-body border-bottom p-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
          <h4 class="mb-0">
            <i class="uil uil-user-check me-2"></i>
            Registros verificados por usuario
          </h4>

          <div class="badge bg-dark text-white fs-6 px-3 py-2">
            Total del día: <span class="fw-bold"><?= (int)$totalGeneral ?></span>
          </div>
        </div>

        <small class="text-muted d-block mt-2">
          Fecha filtrada: <b><?= htmlspecialchars($fechaFiltro) ?></b>
        </small>
      </div>

      <div class="card-body">

        <!-- FILTROS -->
        <form method="GET" class="row g-3 mb-4">
          <div class="col-md-4">
            <label class="form-label fw-bold">Fecha</label>
            <input type="date" name="fecha" class="form-control"
                   value="<?= htmlspecialchars($fechaFiltro) ?>">
          </div>

          <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary w-100" type="submit">
              <i class="uil uil-search me-1"></i> Buscar
            </button>
          </div>

          <div class="col-md-4 d-flex align-items-end">
            <a class="btn btn-outline-secondary w-100" href="<?= basename($_SERVER['PHP_SELF']); ?>">
              <i class="uil uil-refresh me-1"></i> Hoy
            </a>
          </div>
        </form>

        <!-- TABLA -->
        <div class="table-responsive">
          <table id="dynamictable" class="table table-striped table-bordered align-middle w-100">
            <thead class="table-dark">
              <tr>
                <th>Nombre</th>
                <th>Fecha</th>
                <th>Total registros</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($data)): ?>
                <?php foreach ($data as $row): ?>
                  <tr>
                    <td><?= htmlspecialchars($row['nombre']) ?></td>
                    <td><?= htmlspecialchars($row['fecha']) ?></td>
                    <td class="text-center fw-bold"><?= (int)$row['total_registros'] ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="3" class="text-center text-muted">
                    No hay registros para la fecha seleccionada
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

      </div>
    </div>

  </div>
</div>

<?php include './admin/include/footer.php'; ?>

<?php include './admin/include/generic_script.php'; ?>
<?php include './admin/include/generic_dataTables.php'; ?>

<script>
/**
 * =========================
 * FIX REAL: MENÚ “TIESO”
 * =========================
 * Causa típica: Bootstrap 4 (jQuery plugins) + Bootstrap 5 (window.bootstrap) cargados juntos.
 * El choque rompe dropdown/collapse/offcanvas.
 *
 * Este parche NO toca tus includes, pero neutraliza los plugins BS4 si existen,
 * dejando a BS5 gobernar el menú.
 */
(function () {
  function patchBootstrapConflict() {
    if (!window.jQuery) return;
    var $ = window.jQuery;

    // Si hay BS5 (window.bootstrap) y también plugins BS4 (jQuery), neutralizamos BS4
    if (window.bootstrap && $.fn) {
      var plugins = ['modal','dropdown','tooltip','collapse','popover','tab','scrollspy'];
      plugins.forEach(function(p){
        if (typeof $.fn[p] === 'function') {
          try { delete $.fn[p]; } catch(e) { $.fn[p] = undefined; }
        }
      });
    }

    // Re-inicializa dropdowns/collapses/offcanvas con BS5 si aplica
    if (window.bootstrap) {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        try { bootstrap.Tooltip.getOrCreateInstance(el); } catch (e) {}
      });
      document.querySelectorAll('.dropdown-toggle').forEach(function (el) {
        try { bootstrap.Dropdown.getOrCreateInstance(el); } catch (e) {}
      });
      document.querySelectorAll('.offcanvas').forEach(function (el) {
        try { bootstrap.Offcanvas.getOrCreateInstance(el); } catch (e) {}
      });
      document.querySelectorAll('.collapse').forEach(function (el) {
        try { bootstrap.Collapse.getOrCreateInstance(el, { toggle: false }); } catch (e) {}
      });
    }
  }

  // Espera a que carguen scripts
  function boot(retries){
    retries = retries || 200;
    if (!window.jQuery) {
      if (retries <= 0) return;
      return setTimeout(function(){ boot(retries-1); }, 50);
    }

    window.jQuery(function($){
      patchBootstrapConflict();

      // DataTables: orden alfabético por nombre SIEMPRE
      var TABLE_ID = '#dynamictable';
      if (!$(TABLE_ID).length) return;

      if ($.fn.DataTable && $.fn.DataTable.isDataTable(TABLE_ID)) {
        try { $(TABLE_ID).DataTable().order([0,'asc']).draw(); } catch(e){}
        return;
      }

      $(TABLE_ID).DataTable({
        order: [[0,'asc']],
        pageLength: 10,
        language: {
          search: "Buscar por nombre:",
          lengthMenu: "Mostrar _MENU_ registros",
          info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
          paginate: { previous: "Anterior", next: "Siguiente" },
          zeroRecords: "No se encontraron resultados",
          infoEmpty: "No hay datos para mostrar"
        }
      });
    });
  }

  boot();
})();
</script>

</main>
</body>
</html>
