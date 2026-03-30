<?php
// Las clases ya están cargadas por el archivo padre

$colombia = Colombia::getInformacionMapaColombia(NULL);
$responseColombia = $colombia['output']['response'];

// Obtener colaboradores por departamento (IGUAL QUE dashboard.php)
$resp = Colombia::getTotalColaboradoresPorDepartamento();
$valoresPorDep = [];

if (!empty($resp['output']['valid'])) {
    foreach ($resp['output']['response'] as $row) {
        // IMPORTANTE: En tbl_lideres, tbl_departamento_id almacena el código DANE (05, 08, 11...)
        // Por eso usamos este valor como clave para buscar por codigo_departamento
        $codigoDane = str_pad($row['tbl_departamento_id'], 2, '0', STR_PAD_LEFT); // 5 → '05', 8 → '08'
        $valoresPorDep[$codigoDane] = [
            'total' => (int)$row['total'],
            'senado' => (int)($row['senado'] ?? 0),
            'camara' => (int)($row['camara'] ?? 0),
            'lideres' => (int)($row['lideres'] ?? 0)
        ];
    }
}

/* FUNCIÓN PARA DETERMINAR COLOR SEGÚN TOTAL DE LÍDERES */
function obtenerColorPorCantidad($total) {
    if ($total == 0) return "#ffffff";      // blanco - sin datos
    if ($total <= 50) return "#dc3545";     // rojo - Bajo (1-50)
    if ($total <= 100) return "#ffc107";    // amarillo - Medio (51-100)
    if ($total <= 150) return "#0d6efd";    // azul - Alto (101-150)
    return "#198754";                        // verde - Muy alto (151+)
}
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="utf-8">
	<title>MAPA DE LÍDERES - COLOMBIA</title>
</head>

<style>
	.mapaClick {
		transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
		transform-origin: center;
		cursor: pointer;
	}

	.mapaClick:hover {
		stroke: #667eea;
		stroke-width: 2.5px;
		filter: drop-shadow(0 0 8px rgba(102, 126, 234, 0.6));
		transform: scale(1.02);
	}
</style>

<body>


	<svg version="1.1" xmlns="http://www.w3.org/2000/svg"
		viewBox="60 60 1000 1000" xml:space="preserve">
		<style type="text/css">
			.st1 {
				font-family: 'IBM Plex Sans', sans-serif;
			}

			.st6 {
				font-size: 13.8544px;
			}

			.st29 {
				font-size: 13.8654px;
			}
		</style>

		<?php foreach ($responseColombia as $value): ?>

			<?php if ($value['habilitado'] !== "si") continue; ?>

			<?php
			$codigoDep = $value['codigo_departamento'];
			// Buscar datos usando codigo_departamento (código DANE: '05', '08', etc.)
			$infoLideres = $valoresPorDep[$codigoDep] ?? null;

			// Determinar color según cantidad total de líderes
			if ($infoLideres) {
				$total = $infoLideres['total'];
				$senado = $infoLideres['senado'];
				$camara = $infoLideres['camara'];
				$lideres = $infoLideres['lideres'];
				$colorFill = obtenerColorPorCantidad($total);
			} else {
				$total = 0;
				$senado = 0;
				$camara = 0;
				$lideres = 0;
				$colorFill = "#ffffff"; // blanco - sin datos
			}
			?>

			<g id="dep-<?php echo $codigoDep; ?>">
				
				<path
				
					d="<?php echo $value['d']; ?>"
					class="mapaClick"
					data-codigo="<?php echo $codigoDep; ?>"
					data-nombre="<?php echo $value['departamento']; ?>"
					data-total="<?php echo $total; ?>"
					data-lideres="<?php echo $lideres; ?>"

					data-senado="<?php echo $senado; ?>"
					data-camara="<?php echo $camara; ?>"
					fill="<?php echo $colorFill; ?>"
					fill-rule="evenodd"
					clip-rule="evenodd"
					stroke="#363636ff"
					stroke-linecap="square"
					stroke-linejoin="bevel"
					stroke-miterlimit="10"
					stroke-width="0.75" />
			</g>

		<?php endforeach; ?>

		<g id="labels-departamentos" style="pointer-events:none">

			<?php foreach ($responseColombia as $value): ?>
				<?php if ($value['habilitado'] !== 'si') continue; ?>

				<?php
				$nombre = $value['departamento'];
				$transform = $value['transform'];
				?>

				<?php
				if ($nombre === 'Valle Del Cauca'): ?>

					<text transform="matrix(1 0 0 1 342 585)">
						<tspan x="0" y="0" class="st1 st29">Valle de</tspan>
						<tspan x="0" y="15" class="st1 st29">el Cauca</tspan>
					</text>

				<?php continue;
				endif; ?>

				<text transform="matrix(<?php echo $transform; ?>)"
					class="st1 st6">
					<?php echo $nombre; ?>
				</text>

			<?php endforeach; ?>

		</g>


	</svg>

	<!-- Tooltip -->
	<!-- <div id="tooltip"></div> -->

	<!-- JS -->
	<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

	<script>
		$(document).ready(function() {

			// Mostrar tooltip al pasar el mouse
			$('.mapaClick').on('mouseenter', function(e) {
				const nombre = $(this).data('nombre');
				const total = $(this).data('total');
				const senado = $(this).data('senado');
				const camara = $(this).data('camara');

				const tooltipHTML = `
					<div class="dept-name">${nombre}</div>
					<div class="stat-line">
						<span class="stat-label"><i class="bi bi-people-fill stat-icon"></i>Total</span>
						<span class="stat-value">${total.toLocaleString()}</span>
					</div>
					<div class="stat-line">
						<span class="stat-label"><i class="bi bi-building stat-icon"></i>Senado</span>
						<span class="stat-value">${senado.toLocaleString()}</span>
					</div>
					<div class="stat-line">
						<span class="stat-label"><i class="bi bi-bank stat-icon"></i>Cámara</span>
						<span class="stat-value">${camara.toLocaleString()}</span>
					</div>
				`;

				$('#tooltip').html(tooltipHTML).fadeIn(200);
			});

			// Mover tooltip con el mouse
			$('.mapaClick').on('mousemove', function(e) {
				$('#tooltip').css({
					left: e.pageX + 15 + 'px',
					top: e.pageY + 15 + 'px'
				});
			});

			// Ocultar tooltip al salir
			$('.mapaClick').on('mouseleave', function() {
				$('#tooltip').hide();
			});

			// Opcional: manejar click en el mapa
			$('.mapaClick').on('click', function(e) {
				const codigo = $(this).data('codigo');
				const nombre = $(this).data('nombre');
				console.log('Departamento clickeado:', nombre, 'Código:', codigo);

				// Aquí puedes agregar la lógica para abrir un modal o redirigir
				// Por ejemplo:
				// window.location.href = 'detalle_departamento.php?codigo=' + codigo;
			});
		});
	</script>

</body>

</html>
