<?php
define("DS", DIRECTORY_SEPARATOR);
include './admin/classes/Colombia.php';

$arr = array('codigo_departamento' => Util::getDepartamentoPrincipal());
$data = Colombia::getInformacionParaMapaPae($arr);
$isvalid = $arr['output']['valid'];
$santander =  $data['output']['response'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
	<title>Mapa</title>
	<meta charset="UTF-8">
	<meta name="title" content="">
	<meta name="description" content="">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&display=swap"
		rel="stylesheet">
</head>

<body>
	<!-- <div class="content-map infoMapa">
		<div class="titles_jurisdicciones btll">

		</div>
	</div>

 -->
<style>
  #contenido-mapa path:hover,
  #contenido-mapa polygon:hover {
    stroke: rgb(0, 238, 255);
    stroke-width: 2px;
    filter: drop-shadow(0 0 4px rgba(0, 0, 0, 0.7));
    cursor: pointer;
    transition: all 0.2s ease-in-out;
  }
    .content-map {
        background-color: #ffffff !important;
        padding: 20px 0;
    }

</style>
	<div id="contenido-mapa" class="cuerpoMapa w-12">

		<svg xmlns="http://www.w3.org/2000/svg" viewBox="-100 0 1000 974.44" width="900" height="900">

			<?php foreach ($santander as $key => $value) : ?>
			<g id="<?php echo strtoupper($value['path']); ?>">
				<path id="<?php echo strtoupper($value['path']); ?>" d="<?php echo $value['d']; ?>"
					fill="<?php echo getColorByNumPAE($value["total"]) ?>"
					class="carmen-del-chucuri municipios mapaClick <?php echo getClasePorcentaje(0,2); ?>"
					data-url="<?php echo getUrl() . 'estado_pae_municipios.php?mun=' . $value['codigo_muncipio'] . '&dep=' . $value['codigo_departamento']; ?>"
					data-name="<?php echo strtolower($value['municipio']); ?>"
					title="<?php echo strtoupper(str_replace("-", " ", $value['nombre_mapa'])); ?>" stroke="#000"
					stroke-miterlimit="10" stroke-width="0.1px"></path><text transform="translate(264.48 382.8)"
					font-family="IBM Plex Sans" font-size="10" font-weight="500">
				</text>
			</g>
			<?php endforeach; ?>
				<!-- Coordenadas de los nombres de los municipios de santander -->
				<?php require_once 'nombres_mapa_antioquia.php' ?>
			</g>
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
