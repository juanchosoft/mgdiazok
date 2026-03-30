<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';
//Permisos
$view = SessionData::getPermission(1);
$create = SessionData::getPermission(1);
$edit = SessionData::getPermission(1);
//Validación
if (!$view) {
    require 'permiso_denegado.php';
}

include './admin/classes/Reuniones.php';

//Información de Reuniones
$arr = Reuniones::getAll(null);
$isvalid = $arr['output']['valid'];
$arr = $arr['output']['response'];
$modulo = 'Listado de reuniones';
?>

<body class="">
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <!-- [ navigation menu ] start -->
    <?php
    include './admin/include/navbar.php';
    ?>
    <!-- [ navigation menu ] end -->
    <!-- [ Header ] start -->
    <?php
    include './admin/include/header.php';
    ?>
    <div class="content">
<?php include 'admin/include/submenu_candidatos.php'; ?>
        <h2 class="mb-2">Cuadro Control Registros Reuniones</h2>
        <h5 class="text-body-tertiary fw-semibold">Aquí encontrarás todos los registros de Reuniones</h5>

        <div style="margin-top:20px" class="table-responsive">
            <div class="table-responsive">
                <table id="dynamictable" class="table table-striped table-sm fs-9 mb-0">
                    <thead>
                        <tr class="border-1">
                            <th>Fecha</th>
                            <th>Cantidato</th>
                            <th>Aspirante</th>
                            <th>Temas</th>
                            <th>Tipo</th>
                            <th>Observaciones</th>
                            <th>Municipio</th>
                            <th>Cant</th>
                        </tr>
                    </thead>
                    <tbody class="list">
                        <?php if ($isvalid): ?>
                        <?php foreach ($arr as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['date']); ?></td>
                            <th><?php echo htmlspecialchars($item['nombre'] . ' ' . $item['apellido']); ?></th>
                            <th><?php echo htmlspecialchars($item['aspirante']); ?></th>
                            <td><?php echo htmlspecialchars($item['temas']); ?></td>
                            <td><?php echo htmlspecialchars($item['tipo']); ?></td>
                            <td><?php echo htmlspecialchars($item['observaciones']); ?></td>
                            <th><?php echo htmlspecialchars($item['municipio']); ?></th>
                            <td><?php echo htmlspecialchars($item['cantidad']); ?> personas</td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php include './admin/include/footer.php'; ?>
    </div>

    <!-- Required Js -->
    <?php include 'admin/include/gerenic_script.php'; ?>
    <script type="text/javascript" src="admin/js/departamento.js"></script>
    <script type="text/javascript" src="admin/js/detalle_visitas.js"></script>

    <script src="assets/js/vendor-all.min.js"></script>
    <script src="assets/js/plugins/bootstrap.min.js"></script>
    <script src="assets/js/pcoded.min.js"></script>

    <?php include './admin/include/generic_dataTables.php'; ?>
    <?php include 'admin/include/scriptsgober360.php'; ?>
</body>

</html>