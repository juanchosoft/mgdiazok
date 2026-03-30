<?php

class MapaDepartamentoResolver
{
    public static function resolve($codigoDepartamento, $tipo = 'lideres')
    {
        $base = __DIR__ . '/../';

        // Sanitizar
        $codigoDepartamento = (string)$codigoDepartamento;
        $tipo = preg_replace('/[^a-z]/', '', strtolower($tipo));

        $slug = self::slugDepartamento($codigoDepartamento);

        if ($slug) {

            $rutaPorTipo = $base . "mapa_{$slug}/mapa_{$tipo}.php";
            if (file_exists($rutaPorTipo)) {
                return $rutaPorTipo;
            }

            $rutaLideres = $base . "mapa_{$slug}/mapa_lideres.php";
            if (file_exists($rutaLideres)) {
                return $rutaLideres;
            }

 
            $rutaDefault = $base . "mapa_{$slug}/mapa.php";
            if (file_exists($rutaDefault)) {
                return $rutaDefault;
            }
        }

   
        return $base . 'mapa_colombia/mapa.php';
    }

    private static function slugDepartamento($codigo)
    {
        return match ($codigo) {
            '05' => 'antioquia',
            '08' => 'atlantico',
            '11' => 'distrito_capital',
            '13' => 'bolivar',
            '15' => 'boyaca',
            '17' => 'caldas',
            '18' => 'caqueta',
            '19' => 'cauca',
            '20' => 'cesar',
            '23' => 'cordoba',
            '25' => 'cundinamarca',
            '27' => 'choco',
            '41' => 'huila',
            '44' => 'guajira',
            '47' => 'magdalena',
            '50' => 'meta',
            '52' => 'narino',
            '54' => 'norte_santander',
            '63' => 'quindio',
            '66' => 'risaralda',
            '68' => 'santander',
            '70' => 'sucre',
            '73' => 'tolima',
            '76' => 'valle_del_cauca',
            '81' => 'casanare',
            '86' => 'putumayo',
            '94' => 'guainia',
            '95' => 'guaviare',
            '97' => 'vaupes',
            '99' => 'vichada',
            default => null
        };
    }
}
