<?php
$arr = array('codigo' => Util::getDepartamentoPrincipal());

$data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaVisitas($arr);
$isvalid = isset($arr['output']['valid']) ? $arr['output']['valid'] : false;
$datosMapa = isset($data['output']['response']) ? $data['output']['response'] : [];

?>
<div id="contenido-mapa" class="cuerpoMapa ">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="-90 0 1000 1000">
        <?php foreach ($datosMapa as $key => $value) : ?>
        <g id="<?php echo strtoupper($value['id']); ?>">
            <path id="<?php echo strtoupper($value['path']); ?>" d="<?php echo $value['d']; ?>"
                fill="<?php echo getColorByNum($value['num_val']); ?>"
                class="municipios mapaClick <?php echo getClasePorcentaje($value['porcentaje_participacion']); ?>"
                data-url="<?php echo getUrl() . 'municipios_secretarias.php?mun=' . $value['codigo_muncipio'] . '&dep=' . $value['codigo_departamento']; ?>&pilar=<?php echo Util::getIdentificadorPilarPrincipal();?>"
                data-name="<?php echo strtolower($value['municipio']); ?>"
                title="<?php echo strtoupper(str_replace("-", " ", $value['nombre_mapa'])); ?>" stroke="#000"
                stroke-miterlimit="10" stroke="#000" stroke-width="0.1px"></path>
            
        </g>
        <?php endforeach; ?>

        <!-- Coordenadas de los nombres de los municipios del departamento segun sea el caso -->
        <?php require_once 'nombres_mapa_antioquia.php' ?>
    </svg>
</div>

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

