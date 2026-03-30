<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

define("DS", DIRECTORY_SEPARATOR);

/**
 * BOOTSTRAP DEL PROYECTO
 */
require_once __DIR__ . '/../../include/generic_classes.php';
require_once __DIR__ . '/../../classes/Colombia.php';
require_once __DIR__ . '/../../db/colores.php';

/**
 * =============================
 * CONFIG
 * =============================
 */
$tipoMapa = $_GET['tipo'] ?? 'lideres';
$ciudadId = 843; // Bucaramanga

/**
 * =============================
 * OBTENER COMUNAS + num_val
 * =============================
 */
switch ($tipoMapa) {
    case 'inscritos':
        $comunas = Colombia::getTotalInscritosPorComuna($ciudadId);
        break;

    case 'reuniones':
        $comunas = Colombia::getTotalReunionesPorComuna($ciudadId);
        break;

    case 'candidatos':
        $comunas = Colombia::getTotalCandidatosPorComuna($ciudadId);
        break;

    case 'lideres':
    default:
        $comunas = Colombia::getTotalLideresPorComuna($ciudadId);
        break;
}

$responseComunas = $comunas['output']['response'] ?? [];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Mapa Comunas Bucaramanga</title>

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

<script>
$(function () {
  $('[data-bs-toggle="tooltip"]').each(function () {
    new bootstrap.Tooltip(this);
  });

  $('.mapaClick').on('click', function () {
    const url = $(this).data('url');
    if (url) location.href = url;
  });
});
</script>
</head>

<body>

<svg version="1.1"
     xmlns="http://www.w3.org/2000/svg"
     xmlns:xlink="http://www.w3.org/1999/xlink"
     viewBox="-500 50 3000 1100"
     xml:space="preserve">

<!-- ================= MAPA COMUNAS ================= -->
<?php foreach ($responseComunas as $comuna): ?>
<?php if (!empty($comuna['d'])): ?>

<?php
    $idComuna  = (int)$comuna['id'];
    $nombre    = $comuna['nombre'];
    $pathD     = $comuna['d'];
    $class1    = $comuna['class1'];
    $class2    = $comuna['class2'];
    $transform = $comuna['transform'];

    $valor = (int)($comuna['num_val'] ?? 0);
    $fill  = getColorByNum($valor);

    $urlMapa = 'listado_por_comunas.php?' .
           'comuna=' . $idComuna .
           '&ciudad=' . $ciudadId .
           '&tipo=' . urlencode($tipoMapa);

?>

<g id="comuna-<?php echo $idComuna; ?>">

<path
  class="mapaClick <?php echo $class1; ?>"
  d="<?php echo $pathD; ?>"
  style="fill: <?php echo $fill; ?>; stroke:#000; stroke-width:0.3"
  data-url="<?php echo $urlMapa; ?>"
  data-bs-toggle="tooltip"
  title="<?php echo htmlspecialchars($nombre); ?>: <?php echo $valor; ?>"
></path>


</g>

<?php endif; ?>
<?php endforeach; ?>

<!-- ================= LABELS ================= -->
<g id="labels-comunas" style="pointer-events:none">

<?php foreach ($responseComunas as $comuna): ?>
<?php if (!empty($comuna['transform'])): ?>

<text
    transform="matrix(<?php echo $comuna['transform']; ?>)"
    class="<?php echo $comuna['class2']; ?>"
    style="pointer-events:none">
    <?php echo htmlspecialchars($comuna['nombre'], ENT_QUOTES, 'UTF-8'); ?>
</text>

<?php endif; ?>
<?php endforeach; ?>

</g>

</svg>

</body>
</html>
