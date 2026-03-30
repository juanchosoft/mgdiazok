<?php
  // ✅ Base fija del proyecto en producción
  $BASE_URL = '/new/estiemponew';
?>

<!-- jQuery (SOLO UNA VEZ) -->
<script src="<?= $BASE_URL ?>/plugins/jquery/jquery.min.js"></script>

<!-- jQuery UI -->
<script src="<?= $BASE_URL ?>/plugins/jquery-ui/jquery-ui.min.js"></script>

<script>
  // Resolve conflict in jQuery UI tooltip with Bootstrap tooltip
  if (window.jQuery && jQuery.ui) {
    $.widget.bridge('uibutton', $.ui.button);
  }
</script>

<!-- Bootstrap 4 (SOLO UNA VEZ) -->
<script src="<?= $BASE_URL ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<!-- ChartJS -->
<script src="<?= $BASE_URL ?>/plugins/chart.js/Chart.min.js"></script>

<!-- JQVMap -->
<script src="<?= $BASE_URL ?>/plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="<?= $BASE_URL ?>/plugins/jqvmap/maps/jquery.vmap.usa.js"></script>

<!-- jQuery Knob Chart -->
<script src="<?= $BASE_URL ?>/plugins/jquery-knob/jquery.knob.min.js"></script>

<!-- Moment + Daterangepicker -->
<script src="<?= $BASE_URL ?>/plugins/moment/moment.min.js"></script>
<script src="<?= $BASE_URL ?>/plugins/daterangepicker/daterangepicker.js"></script>

<!-- Tempusdominus Bootstrap 4 -->
<script src="<?= $BASE_URL ?>/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Summernote -->
<script src="<?= $BASE_URL ?>/plugins/summernote/summernote-bs4.min.js"></script>

<!-- overlayScrollbars -->
<script src="<?= $BASE_URL ?>/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- Select2 (LOCAL - SOLO UNA VEZ) -->
<script src="<?= $BASE_URL ?>/plugins/select2/js/select2.full.min.js"></script>

<!-- SweetAlert2 (SOLO UNA VEZ) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Dropzone (SOLO UNA VEZ - RUTA CORRECTA) -->
<script src="<?= $BASE_URL ?>/vendors/dropzone/dropzone-min.js"></script>

<!-- JS propios -->
<script src="<?= $BASE_URL ?>/admin/js/lib/util.js"></script>
<script src="<?= $BASE_URL ?>/admin/js/jquery/solonumeros.js"></script>
<script src="<?= $BASE_URL ?>/admin/js/jquery/numeral.min.2.0.6.js"></script>
