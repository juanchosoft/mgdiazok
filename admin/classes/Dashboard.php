<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Dashboard
{

    public function __construct() {}

    /**
     * Cuenta el número de líderes por código de municipio
     * @param int $codigo_municipio Código del municipio
     * @return int Número de líderes en el municipio
     */
    public static function contarLideresPorMunicipio($codigo_municipio) {
        $db = new DbConection();
        $pdo = $db->openConect();
        
        $qConteo = "SELECT COUNT(*) as total_lideres 
                   FROM " . $db->getTable('tbl_lideres') . " 
                   WHERE tbl_municipio_id = :codigo_municipio";
        
        $stmt = $pdo->prepare($qConteo);
        $stmt->bindValue(':codigo_municipio', $codigo_municipio, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $db->closeConect();
        return $resultado ? intval($resultado['total_lideres']) : 0;
    }

    public static function getInformacionDashboardGraficos($rqst)
    {
        $codigo = isset($rqst['codigo']) ? intval($rqst['codigo']) : Util::getDepartamentoPrincipal();

        $db  = new DbConection();
        $pdo = $db->openConect();

        // Definición de los buckets de color
        $buckets = [
            ['key' => '0',   'label' => '0',   'desc' => 'Sin líderes', 'range' => [0, 0],            'hex' => '#FFFFFF'], // Blanco
            ['key' => '1-2', 'label' => '1 – 2', 'desc' => 'Bajo',       'range' => [1, 2],            'hex' => '#DC143C'], // Rojo
            ['key' => '3-4', 'label' => '3 – 4', 'desc' => 'Medio',      'range' => [3, 4],            'hex' => '#FFFF00'], // Amarillo
            ['key' => '5-6', 'label' => '5 – 6', 'desc' => 'Alto',       'range' => [5, 6],            'hex' => '#4169E1'], // Azul
            ['key' => '7+',  'label' => '7+',   'desc' => 'Muy alto',   'range' => [7, PHP_INT_MAX], 'hex' => '#62af0a'], // Verde
        ];

        $results = [];

        // --- Lógica para Líderes ---
        $qSubLideres = " (SELECT COUNT(tl.tbl_municipio_id) AS num_val
                    FROM " . $db->getTable('tbl_lideres') . " AS tl
                    WHERE tl.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio) AS num_val";

        // Función para contar líderes por código de municipio específico
        $contarLideresPorMunicipio = function($codigo_municipio) use ($db, $pdo) {
            $qConteo = "SELECT COUNT(*) as total_lideres 
                       FROM " . $db->getTable('tbl_lideres') . " 
                       WHERE tbl_municipio_id = :codigo_municipio";
            
            $stmt = $pdo->prepare($qConteo);
            $stmt->bindValue(':codigo_municipio', $codigo_municipio, PDO::PARAM_INT);
            $stmt->execute();
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ? intval($resultado['total_lideres']) : 0;
        };
        
        // Ejemplo de uso: $totalLideres = $contarLideresPorMunicipio($codigo_municipio);

        // Consulta principal: todas las filas del mapa + el conteo de líderes
        $qLideres = "SELECT tbl_ciudades_accion_unificada.*, $qSubLideres
            FROM " . $db->getTable('tbl_ciudades_accion_unificada') . "
            WHERE codigo_departamento = :codigo";

        try {
            $stmtLideres = $pdo->prepare($qLideres);
            $stmtLideres->bindValue(':codigo', $codigo, PDO::PARAM_INT);
            $stmtLideres->execute();
            $municipalitiesLideres = $stmtLideres->fetchAll(PDO::FETCH_ASSOC);

            $totalMunicipalitiesLideres = count($municipalitiesLideres);
            $colorCountsLideres = [];

            foreach ($buckets as $bucket) {
                $colorCountsLideres[$bucket['key']] = 0;
            }

            foreach ($municipalitiesLideres as $municipio) {
                $numVal = (int) $municipio['num_val'];
                foreach ($buckets as $bucket) {
                    if ($numVal >= $bucket['range'][0] && $numVal <= $bucket['range'][1]) {
                        $colorCountsLideres[$bucket['key']]++;
                        break;
                    }
                }
            }

            $percentagesLideres = [];
            if ($totalMunicipalitiesLideres > 0) {
                foreach ($buckets as $bucket) {
                    $key = $bucket['key'];
                    $count = $colorCountsLideres[$key];
                    $valorPorcentaje = ($count / $totalMunicipalitiesLideres) * 100;
                    $percentagesLideres[] = [
                        'label' => $bucket['label'],
                        'desc' => $bucket['desc'],
                        'hex' => $bucket['hex'],
                        'count' => $count,
                        'percentage' => round($valorPorcentaje, 2)
                    ];
                }
            }
            $results['lideres'] = $percentagesLideres;
        } catch (PDOException $e) {
            error_log("Error en getInformacionDashboardGraficos (Lideres): " . $e->getMessage());
            // No lanzar una excepción aquí, solo registrar y devolver un array vacío para esta sección
            $results['lideres'] = Util::error_general('Error al obtener datos de líderes.');
        }

        // --- Lógica para Candidatos (candidatos)
        $qSubCandidatos = " (SELECT COUNT(tc.id) AS num_val
                            FROM " . $db->getTable('candidatos') . " AS tc
                            WHERE tc.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio) AS num_val";

        // Consulta principal: todas las filas del mapa + el conteo de participantes
        $qCandidatos = "SELECT tbl_ciudades_accion_unificada.*, $qSubCandidatos
                        FROM " . $db->getTable('tbl_ciudades_accion_unificada') . "
                        WHERE codigo_departamento = :codigo";

        try {
            $stmtCandidatos = $pdo->prepare($qCandidatos);
            $stmtCandidatos->bindValue(':codigo', $codigo, PDO::PARAM_INT);
            $stmtCandidatos->execute();
            $municipalitiesCandidatos = $stmtCandidatos->fetchAll(PDO::FETCH_ASSOC);

            $totalMunicipalitiesCandidatos = count($municipalitiesCandidatos);
            $colorCountsCandidatos = [];

            foreach ($buckets as $bucket) {
                $colorCountsCandidatos[$bucket['key']] = 0;
            }

            foreach ($municipalitiesCandidatos as $municipio) {
                $numVal = (int) $municipio['num_val'];
                foreach ($buckets as $bucket) {
                    if ($numVal >= $bucket['range'][0] && $numVal <= $bucket['range'][1]) {
                        $colorCountsCandidatos[$bucket['key']]++;
                        break;
                    }
                }
            }

            $percentagesCandidatos = [];
            if ($totalMunicipalitiesCandidatos > 0) {
                foreach ($buckets as $bucket) {
                    $key = $bucket['key'];
                    $count = $colorCountsCandidatos[$key];
                    $valorPorcentaje = ($count / $totalMunicipalitiesCandidatos) * 100;
                    $percentagesCandidatos[] = [
                        'label' => $bucket['label'],
                        'desc' => $bucket['desc'],
                        'hex' => $bucket['hex'],
                        'count' => $count,
                        'percentage' => round($valorPorcentaje, 2)
                    ];
                }
            }
            $results['candidatos'] = $percentagesCandidatos;
        } catch (PDOException $e) {
            return Util::error_general('Error al obtener datos de candidatos.');
        }

        // --- Lógica para Reuniones (tbl_reuniones) ---
        $qSubReuniones = " (SELECT COUNT(tr.id) AS num_val
                            FROM " . $db->getTable('tbl_reuniones') . " AS tr
                            WHERE tr.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio) AS num_val";

        // Consulta principal: todas las filas del mapa + el conteo de reuniones
        $qReuniones = "SELECT tbl_ciudades_accion_unificada.*, $qSubReuniones
                        FROM " . $db->getTable('tbl_ciudades_accion_unificada') . "
                        WHERE codigo_departamento = :codigo";

        try {
            $stmtReuniones = $pdo->prepare($qReuniones);
            $stmtReuniones->bindValue(':codigo', $codigo, PDO::PARAM_INT);
            $stmtReuniones->execute();
            $municipalitiesReuniones = $stmtReuniones->fetchAll(PDO::FETCH_ASSOC);

            $totalMunicipalitiesReuniones = count($municipalitiesReuniones);
            $colorCountsReuniones = [];

            foreach ($buckets as $bucket) {
                $colorCountsReuniones[$bucket['key']] = 0;
            }

            foreach ($municipalitiesReuniones as $municipio) {
                $numVal = (int) $municipio['num_val'];
                foreach ($buckets as $bucket) {
                    if ($numVal >= $bucket['range'][0] && $numVal <= $bucket['range'][1]) {
                        $colorCountsReuniones[$bucket['key']]++;
                        break;
                    }
                }
            }

            $percentagesReuniones = [];
            if ($totalMunicipalitiesReuniones > 0) {
                foreach ($buckets as $bucket) {
                    $key = $bucket['key'];
                    $count = $colorCountsReuniones[$key];
                    $valorPorcentaje = ($count / $totalMunicipalitiesReuniones) * 100;
                    $percentagesReuniones[] = [
                        'label' => $bucket['label'],
                        'desc' => $bucket['desc'],
                        'hex' => $bucket['hex'],
                        'count' => $count,
                        'percentage' => round($valorPorcentaje, 2)
                    ];
                }
            }
            $results['reuniones'] = $percentagesReuniones;

        } catch (PDOException $e) {
            $results['reuniones'] = Util::error_general('Error al obtener datos de reuniones.');
        } finally {
            $db->closeConect();
        }

        $arrjson = array('output' => array('valid' => true, 'response' => $results));
        return $arrjson;
    }
    
}
