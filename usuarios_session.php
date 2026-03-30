<?php
include './admin/include/head.php';

require './admin/include/generic_classes.php';
include './admin/classes/Usuario.php';

// Permisos
$view    = SessionData::getPermission(1);
$create  = SessionData::getPermission(2);
$edit    = SessionData::getPermission(3);
$permits = SessionData::getPermission(4);

if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

$arrResp = Usuario::getAllInicioSesion([]);
$isvalid = isset($arrResp['output']['valid']) ? (bool)$arrResp['output']['valid'] : false;
$rows    = ($isvalid && !empty($arrResp['output']['response'])) ? $arrResp['output']['response'] : [];
$modulo  = 'Usuarios del sistema';
?>

<body>

<main class="main" id="top">
  <?php include './admin/include/navbar.php'; ?>
  <?php include './admin/include/header.php'; ?>

  <div class="content">
    <h2 class="mb-2">Sesión de Usuarios</h2>
    <h5 class="text-body-tertiary fw-semibold">
      Aquí encontrarás toda la información sobre los inicios de sesión de Usuarios
    </h5>

    <div class="p-4 code-to-copy">
      <div class="table-responsive">
        <table id="dynamictable" class="table table-striped table-sm fs-9 mb-0 w-100">
          <thead>
            <tr>
              <th>Item</th>
              <th>Fecha</th>
              <th>Nickname</th>
              <th>Usuario</th>
              <th>Ip</th>
              <th>Navegador</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($rows)): ?>
              <?php foreach ($rows as $item): ?>
                <tr>
                  <td class="text-center"><?= htmlspecialchars($item['id'] ?? '') ?></td>
                  <td><?= htmlspecialchars($item['dtcreate'] ?? '') ?></td>
                  <td><?= htmlspecialchars($item['nickname'] ?? '') ?></td>
                  <td><?= htmlspecialchars(trim(($item['nombre'] ?? '') . ' ' . ($item['apellido'] ?? ''))) ?></td>
                  <td><?= htmlspecialchars($item['ip'] ?? '') ?></td>
                  <td><?= htmlspecialchars($item['navegador'] ?? '') ?></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center">No se encontraron registros.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php include './admin/include/footer.php'; ?>
  </div>
</main>

<?php include 'admin/include/gerenic_script.php'; ?>
<script>window.jQuery || document.write('<script src="https://code.jquery.com/jquery-3.7.1.min.js"><\/script>')</script>
<?php include 'admin/include/scriptsgober360.php'; ?>

<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(function(){
  var $t = $('#dynamictable');
  if (!$t.length || $.fn.DataTable.isDataTable($t)) return;
  $t.DataTable({
    paging: true, pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Todos"]],
    pagingType: "simple_numbers", searching: true, ordering: true, info: true,
    order: [[0, 'desc']], deferRender: true, autoWidth: false, responsive: false,
    dom: "<'row g-2 align-items-center'<'col-12 col-md-6'l><'col-12 col-md-6'f>><'row'<'col-12'tr>><'row g-2 align-items-center'<'col-12 col-md-5'i><'col-12 col-md-7'p>>",
    language: { search: "Buscar:", lengthMenu: "Mostrar _MENU_ registros",
      info: "Mostrando _START_ a _END_ de _TOTAL_ registros", infoEmpty: "Sin registros",
      infoFiltered: "(filtrado de _MAX_)", zeroRecords: "No se encontraron resultados",
      paginate: { first: "Primero", last: "&Uacute;ltimo", next: "&rarr;", previous: "&larr;" }, processing: "Procesando..." }
  });
});
</script>

</body>
</html>
