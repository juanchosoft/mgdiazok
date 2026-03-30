<?php
$arr = array('codigo' => Util::getDepartamentoPrincipal());
$data = Colombia::getDepartamentoByCodigoCiudadesAccionUnificadaVisitas($arr);
$isvalid = isset($arr['output']['valid']) ? $arr['output']['valid'] : false;
$datosMapa = isset($data['output']['response']) ? $data['output']['response'] : [];

?>
<div id="contenido-mapa" class="cuerpoMapa w-12">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1595.26 974.44">
        <?php foreach ($datosMapa as $key => $value) : ?>
        <g id="<?php echo strtoupper($value['id']); ?>">
            <path id="<?php echo strtoupper($value['path']); ?>" d="<?php echo $value['d']; ?>"
                fill="<?php echo getColorByNum($value['num_val']); ?>"
                class="municipios mapaClick <?php echo getClasePorcentaje($value['porcentaje_participacion']); ?>"
                data-url="<?php echo getUrl() . 'estado_municipios.php?mun=' . $value['codigo_muncipio'] . '&dep=' . $value['codigo_departamento']; ?>"
                data-name="<?php echo strtolower($value['municipio']); ?>"
                title="<?php echo strtoupper(str_replace("-", " ", $value['nombre_mapa'])); ?>" stroke="#000"
                stroke-miterlimit="10" stroke-width="0.1px"></path>
            </text>
        </g>
        <?php endforeach; ?>

        <!-- Coordenadas de los nombres de los municipios del departamento segun sea el caso -->
        <?php require_once 'nombres_mapa_putumayo.php' ?>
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

<style>
    .content-map {
        background-color: #ffffff !important;
        padding: 20px 0;
    }


    #mapa {
        background-color: transparent;
        background-repeat: no-repeat;
        background-position: center;
        width: 100%;
        height: auto;
        margin: 0 auto;
        text-align: center;
        padding: 0.1px 0;
    }

    #mapa svg {
        max-width: 950px;

        width: 100%;

    }

    #mapa svg path {
        fill: #fff;
        transition: all .4s;
    }

    #mapa svg path:hover {
        fill: #636363
    }

    #mapa img {
        position: absolute;
    }
</style>