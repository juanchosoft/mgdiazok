<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);
define("DS", DIRECTORY_SEPARATOR);
require_once __DIR__ . '/../classes/Colombia.php';
require_once __DIR__ . '/../db/colores.php';
$tipoMapa = $_GET['tipo'] ?? 'lideres';

$dep = isset($_GET['dep']) && is_numeric($_GET['dep'])
    ? (int) $_GET['dep']
    : (int) Util::getDepartamentoPrincipal();

$arr = ['codigo' => $dep];
switch ($tipoMapa) {

    case 'inscritos':
        $data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaInscritos($arr);
        break;

    case 'reuniones':
        $data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaReuniones($arr);
        break;

    case 'candidatos':
        $data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaCandidatos($arr);
        break;
        
    case 'colaboradores':
        $data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaColaboradores($arr);
        break;

    case 'lideres':
    default:
        $data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaLideres($arr);
        break;
}
$isvalid = isset($arr['output']['valid']) ? $arr['output']['valid'] : false;
$santander = isset($data['output']['response']) ? $data['output']['response'] : [];
?>
<link
  href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600&display=swap"
  rel="stylesheet">
<!DOCTYPE html>
<html lang="es">


<body>



	<div id="contenido-mapa" class="cuerpoMapa w-12">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 30 1250 1400" width="100%" height="auto"
			preserveAspectRatio="xMidYMid meet" style="max-width: 100%; display: block;">
<style type="text/css">
  .municipio-text{
    font-family: 'IBM Plex Sans', sans-serif;
    font-size: 12.5px;
    font-weight: 500;
    letter-spacing: 0.2px;
    text-transform: lowercase;
    pointer-events: none;
    fill: #1f2937;
  }
</style>

			<?php foreach ($santander as $value) : 

  $num = isset($value['num_val']) ? (int)$value['num_val'] : 0;
  $fill = getColorByNum($num);
  $claseColor = getClaseColorVeredas($fill);

  $urlListado = 'listado_' . $tipoMapa . '.php?mun=' .
              urlencode($value['codigo_muncipio']) .
              '&dep=' . urlencode($value['codigo_departamento']) .
              '&tipo=' . urlencode($tipoMapa);

?>

<g id="<?= strtoupper($value['id']) ?>">

  <!-- PATH DEL MUNICIPIO -->
  <path
    d="<?= $value['d'] ?>"
    fill="<?= $fill ?>"
    class="municipios mapaClick <?= $claseColor ?: 'neutro' ?>"
    data-url="<?= $urlListado ?>"
    data-name="<?= strtolower($value['municipio']) ?>"
    title="<?= strtoupper(str_replace('-', ' ', $value['nombre_mapa'])) ?>"
    stroke="#000000"
    stroke-miterlimit="10"
    stroke-width="0.3px"
  ></path>

  <!-- TEXTO SVG (nombre del municipio) -->
  <?php if (!empty($value['transform'])): ?>
   <text
	transform="matrix(<?= $value['transform'] ?>)"
	class="<?= $value['class2'] ?> municipio-text">
	<?= htmlspecialchars(strtolower($value['municipio'])) ?>
	</text>

  <?php endif; ?>

</g>

<?php endforeach; ?>



		
		</svg>
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.min.js"
		integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"
		integrity="sha384-b5kHyXgcpbZJO/tY9Ul7kGkf1S0CWuKcCD38l8YkeH8z8QjE0GmW1gYU5S9FOnJ0" crossorigin="anonymous">
	</script>

	<script>
		$("img").each(function(index, el) {
			$(this).attr("data-bs-toggle", "tooltip");
			$(this).attr("data-bs-placement", "left");
			tooltip = new bootstrap.Tooltip($(this)[0], {})
		});
		$(".mapaClick").click(function(event) {
			location.href = $(this).data("url");
		});
	</script>
</body>

</html>
