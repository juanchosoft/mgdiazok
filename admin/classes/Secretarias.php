<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Secretarias
{

    public function __construct() {}

    public static function getAll($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        try {
            $db = new DbConection();
            $pdo = $db->openConect();

            $where = ["1=1"];
            $params = [];

            if ($id > 0) {
                $where[] = "id = :id";
                $params[':id'] = $id;
            }

            $query = "SELECT * FROM " . $db->getTable('tbl_secretarias') .
                " WHERE " . implode(' AND ', $where) .
                " ORDER BY secretaria ASC";

            $stmt = $pdo->prepare($query);
            $stmt->execute($params);

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $response = $data
                ? ['output' => ['valid' => true, 'response' => $data]]
                : Util::error_no_result();
        } catch (Exception $e) {
            $response = Util::error_general("Error al obtener secretarías: " . $e->getMessage());
        }

        if (isset($db)) {
            $db->closeConect();
        }

        return $response;
    }


    /**
     * Obtiene el total de secretarías
     * Incluye totales económicos consolidados y conteo de proyectos por estado
     * Informe Secretaria Actividades, secretaria.php
     * @param array $rqst
     * @return array
     */
    public static function getTotalEjecucionSecretaria($rqst)
    {
        $secretariaId = isset($rqst['secretariaId']) ? intval($rqst['secretariaId']) : 0;

        if ($secretariaId <= 0) {
            return Util::error_missing_data();
        }

        $db = new DbConection();
        $pdo = $db->openConect();

        $query = "SELECT 
                tbl_proyectos.provincia, 
                tbl_secretarias.id AS secretaria_id, 
                tbl_secretarias.secretaria,

                SUM(tbl_proyectos.valor_proyecto) AS valor_proyecto_total, 
                SUM(tbl_proyectos.aporte_municipio) AS valor_municipio_total, 
                SUM(tbl_proyectos.aporte_nacion) AS valor_nacion_total, 
                SUM(tbl_proyectos.aporte_gobernacion) AS valor_departamento_total,

                COUNT(CASE WHEN tbl_proyectos.estado = 'Suspendido' THEN 1 END) AS suspendido,
                COUNT(CASE WHEN tbl_proyectos.estado = 'Terminado' THEN 1 END) AS terminado,
                COUNT(CASE WHEN tbl_proyectos.estado = 'Ejecutado' THEN 1 END) AS ejecutado,
                COUNT(CASE WHEN tbl_proyectos.estado = 'En Contrataciòn' THEN 1 END) AS en_contratacion,
                COUNT(CASE WHEN tbl_proyectos.estado = 'En Formulación' THEN 1 END) AS en_formulacion,
                COUNT(CASE WHEN tbl_proyectos.estado = 'Entregado' THEN 1 END) AS entregado,
                COUNT(CASE 
                    WHEN tbl_proyectos.estado NOT IN (
                        'Suspendido', 
                        'Terminado', 
                        'Ejecutado', 
                        'En Contrataciòn', 
                        'En Formulación', 
                        'Entregado'
                    ) THEN 1 
                END) AS en_ejecucion

            FROM 
                " . $db->getTable('tbl_proyectos') . " AS tbl_proyectos

            INNER JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . " AS tbl_ciudades_accion_unificada 
                ON tbl_proyectos.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio

            INNER JOIN " . $db->getTable('tbl_secretarias') . " AS tbl_secretarias 
                ON tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id

            LEFT JOIN " . $db->getTable('tbl_proyectos_x_observaciones') . " AS tbl_proyectos_x_observaciones
                ON tbl_proyectos.id = tbl_proyectos_x_observaciones.tbl_proyecto_id
            WHERE
                tbl_secretarias.id = $secretariaId
            GROUP BY
                tbl_proyectos.provincia,
                tbl_secretarias.id,
                tbl_secretarias.secretaria

            UNION ALL

            SELECT 
                'Todos' AS provincia, 
                tbl_secretarias.id AS secretaria_id, 
                tbl_secretarias.secretaria,

                SUM(tbl_proyectos.valor_proyecto) AS valor_proyecto_total, 
                SUM(tbl_proyectos.aporte_municipio) AS valor_municipio_total, 
                SUM(tbl_proyectos.aporte_nacion) AS valor_nacion_total, 
                SUM(tbl_proyectos.aporte_gobernacion) AS valor_departamento_total,

                COUNT(CASE WHEN tbl_proyectos.estado = 'Suspendido' THEN 1 END) AS suspendido,
                COUNT(CASE WHEN tbl_proyectos.estado = 'Terminado' THEN 1 END) AS terminado,
                COUNT(CASE WHEN tbl_proyectos.estado = 'Ejecutado' THEN 1 END) AS ejecutado,
                COUNT(CASE WHEN tbl_proyectos.estado = 'En Contrataciòn' THEN 1 END) AS en_contratacion,
                COUNT(CASE WHEN tbl_proyectos.estado = 'En Formulación' THEN 1 END) AS en_formulacion,
                COUNT(CASE WHEN tbl_proyectos.estado = 'Entregado' THEN 1 END) AS entregado,
                COUNT(CASE 
                    WHEN tbl_proyectos.estado NOT IN (
                        'Suspendido', 
                        'Terminado', 
                        'Ejecutado', 
                        'En Contrataciòn', 
                        'En Formulación', 
                        'Entregado'
                    ) THEN 1 
                END) AS en_ejecucion

            FROM 
                " . $db->getTable('tbl_proyectos') . " AS tbl_proyectos

            INNER JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . " AS tbl_ciudades_accion_unificada 
                ON tbl_proyectos.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio

            INNER JOIN " . $db->getTable('tbl_secretarias') . " AS tbl_secretarias 
                ON tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id

            LEFT JOIN " . $db->getTable('tbl_proyectos_x_observaciones') . " AS tbl_proyectos_x_observaciones
                ON tbl_proyectos.id = tbl_proyectos_x_observaciones.tbl_proyecto_id
            WHERE  
                tbl_secretarias.id = $secretariaId

            GROUP BY 
                tbl_secretarias.id, 
                tbl_secretarias.secretaria
        ";
        $stmt = $pdo->prepare($query);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $response = $data ? ['output' => ['valid' => true, 'response' => $data]] : [];

        $db->closeConect();
        return $response;
    }


    public static function getDashboardSecretariaGraficas($rqst)
    {
        $db = new DbConection();
        $pdo = $db->openConect();

        // Consulta principal: estados de los proyectos agrupados por secretaría
        $query = " 
        SELECT
            tbl_secretarias.id AS secretaria_id,
            tbl_secretarias.secretaria,
            COUNT(CASE WHEN tbl_proyectos.estado = 'Suspendido' THEN 1 END) AS suspendido,
            COUNT(CASE WHEN tbl_proyectos.estado = 'Terminado' THEN 1 END) AS terminado,
            COUNT(CASE WHEN tbl_proyectos.estado = 'Ejecutado' THEN 1 END) AS ejecutado,
            COUNT(CASE WHEN tbl_proyectos.estado = 'En Contrataciòn' THEN 1 END) AS en_contratacion,
            COUNT(CASE WHEN tbl_proyectos.estado = 'En Formulación' THEN 1 END) AS en_formulacion,
            COUNT(CASE WHEN tbl_proyectos.estado = 'Entregado' THEN 1 END) AS entregado,
            COUNT(CASE
                WHEN tbl_proyectos.estado NOT IN (
                    'Suspendido', 
                    'Terminado', 
                    'Ejecutado', 
                    'En Contrataciòn', 
                    'En Formulación', 
                    'Entregado'
                ) THEN 1 
            END) AS en_ejecucion
        FROM 
            " . $db->getTable('tbl_proyectos') . "
        INNER JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . "  
            ON tbl_proyectos.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio
        INNER JOIN " . $db->getTable('tbl_secretarias') . "   
            ON tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id
        GROUP BY
            tbl_secretarias.id, 
            tbl_secretarias.secretaria";

        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Consulta secundaria: última fecha de observación por secretaría
        $qUltimaFecha = "SELECT 
            p.tbl_secretarias_id as secretaria_id,
            MAX(o.dtcreate) AS ultima_fecha
        FROM 
            " . $db->getTable('tbl_proyectos') . " p
        INNER JOIN 
            " . $db->getTable('tbl_proyectos_x_observaciones') . " o
            ON p.id = o.tbl_proyecto_id
        GROUP BY 
            p.tbl_secretarias_id";

        $stmtUltimaFecha = $pdo->prepare($qUltimaFecha);
        $stmtUltimaFecha->execute();
        $dataUltimaFecha = $stmtUltimaFecha->fetchAll(PDO::FETCH_ASSOC);

        // Mapeo de última fecha por secretaría
        $mapFechas = [];
        foreach ($dataUltimaFecha as $row) {
            $mapFechas[$row['secretaria_id']] = $row['ultima_fecha'];
        }

        // Agregar 'ultima_fecha' al arreglo principal
        foreach ($data as &$item) {
            $id = $item['secretaria_id'];
            $item['ultima_fecha'] = $mapFechas[$id] ?? null;
            switch ($id) {
                case 1:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=1';
                    break;
                case 2:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=2';
                    break;
                case 3:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=3';
                    break;
                case 4:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=4';
                    break;
                case 5:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=5';
                    break;
                case 6:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=6';
                    break;
                case 7:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=7';
                    break;
                case 8:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=8';
                    break;
                case 9:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=9';
                    break;
                case 10:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=10';
                    break;
                case 11:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=11';
                    break;
                case 12:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=12';
                    break;
                case 13:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=13';
                    break;
                case 14:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=14';
                    break;
                case 15:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=15';
                    break;
                case 16:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=16';
                    break;
                default:
                    $item['url'] = 'secretaria.php?depto_id=21&secretaria=' . $id;
                    break;
            }
        }

        $response = $data
            ? ['output' => ['valid' => true, 'response' => $data]]
            : Util::error_no_result();

        $db->closeConect();
        return $response;
    }

    public static function getDashboardSecretariaGraficasHacienda($rqst)
    {
        $db = new DbConection();
        $pdo = $db->openConect();

        $query = "SELECT tbl_hacienda.accion, tbl_hacienda.cantidad, tbl_hacienda.incautacion_licores, 
                     tbl_hacienda.valor_licores, tbl_hacienda.incautacion_cigarrillos, 
                     tbl_hacienda.valor_cigarrillos, tbl_hacienda.capacitacion_programada, 
                     tbl_hacienda.cantidad_personas
              FROM " . $db->getTable('tbl_hacienda');

        $stmt = $pdo->prepare($query);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $response = $data
            ? ['output' => ['valid' => true, 'response' => $data]]
            : [];

        $db->closeConect();
        return $response;
    }




    public static function getAllproyectosOLD($rqst)
    {
        // Parámetros de entrada
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $tipoUsuario = SessionData::getUserType();
        $codigoMunicipio = SessionData::getCodigoMunicipio();


        // Inicializar conexión
        $db = new DbConection();
        $pdo = $db->openConect();

        // Base de la consulta
        $q = "SELECT tbl_secretarias.id AS tbl_secretarias_id, 
                    tbl_secretarias.secretaria, 
                    SUM(tbl_proyectos.valor_proyecto) AS sumaproyectos
            FROM " . $db->getTable('tbl_proyectos') . " 
            INNER JOIN " . $db->getTable('tbl_secretarias') . " 
            ON tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id
            WHERE 1=1";

        // Parámetros dinámicos
        $params = [];
        if ($id > 0) {
            $q .= " AND tbl_secretarias.id = :id";
            $params[':id'] = $id;
        }

        // Si es alcalde o auxiliar de alcalde
        if (Util::Auxiliar_Alcalde() == $tipoUsuario || Util::Alcalde() == $tipoUsuario) {
            $q .= " AND tbl_proyectos.tbl_municipio_id = :codigo_muncipio";
            $params[':codigo_muncipio'] = $codigoMunicipio;
        }
        // Si es secretario de despacho
        if (Util::Secretario_Despacho() == $tipoUsuario) {
            $q .= " AND tbl_secretarias.id = :id";
            $params[':id'] = SessionData::getSecretaria();
        }

        // Agrupar resultados
        $q .= " GROUP BY tbl_secretarias.secretaria";

        // Preparar y ejecutar consulta
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);

        // Obtener resultados
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Cerrar conexión
        $db->closeConect();

        // Devolver respuesta
        if ($data) {
            return [
                'output' => [
                    'valid' => true,
                    'response' => $data
                ]
            ];
        } else {
            return Util::error_no_result();
        }
    }

    public static function getAllproyectos($rqst)
    {
        // Parámetros de entrada
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $tipoUsuario = SessionData::getUserType();
        $codigoMunicipio = SessionData::getCodigoMunicipio();

        $isAdmin = ($tipoUsuario === Util::Administrador() || $tipoUsuario === Util::SuperAdministrador());
        $isSecretarioDespacho = ($tipoUsuario === Util::Secretario_Despacho());
        $isSecretarioDespachoOAdmin = $isSecretarioDespacho || $isAdmin;

        // Inicializar conexión
        $db = new DbConection();
        $pdo = $db->openConect();


        $q = "SELECT
                    tbl_secretarias.id AS tbl_secretarias_id,
                    tbl_secretarias.secretaria,
                    IFNULL(SUM(tbl_proyectos.valor_proyecto), 0) AS sumaproyectos
            FROM " . $db->getTable('tbl_secretarias') . "
            LEFT JOIN " . $db->getTable('tbl_proyectos') . "
            ON tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id
            WHERE 1=1";

        // Parámetros dinámicos
        $params = [];

        if ($id > 0) {
            $q .= " AND tbl_secretarias.id = :id";
            $params[':id'] = $id;
        }

        // Si es alcalde o auxiliar de alcalde, filtrar por municipio
        if (Util::Auxiliar_Alcalde() == $tipoUsuario || Util::Alcalde() == $tipoUsuario) {
            $q .= " AND tbl_proyectos.tbl_municipio_id = :codigo_muncipio";
            $params[':codigo_muncipio'] = $codigoMunicipio;
        }

        // Si es secretario de despacho o admin, no se filtra por secretaria
        if ($isSecretarioDespachoOAdmin) {
            // No se agrega filtro de `tbl_secretarias.id` si el usuario es secretario o admin
        } else {
            // Si es solo secretario de despacho, se filtra por su secretaria
            if (Util::Secretario_Despacho() == $tipoUsuario) {
                $q .= " AND tbl_secretarias.id = :id";
                $params[':id'] = SessionData::getSecretaria();
            }
        }

        // Agrupar resultados por secretaria
        $q .= " GROUP BY tbl_secretarias.secretaria";

        // Preparar y ejecutar consulta
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);

        // Obtener resultados
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Cerrar conexión
        $db->closeConect();

        // Devolver respuesta
        if ($data) {
            return [
                'output' => [
                    'valid' => true,
                    'response' => $data
                ]
            ];
        } else {
            return Util::error_no_result();
        }
    }

    public static function save($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $secretaria = isset($rqst['secretaria']) ? trim($rqst['secretaria']) : '';
        $secretario = isset($rqst['secretario']) ? trim($rqst['secretario']) : '';
        $correo = isset($rqst['correo']) ? trim($rqst['correo']) : '';
        $tbl_usuario_id = $_SESSION['session_user']['id'] ?? 0;
        $image = isset($_SESSION['file']['nombrearchivo']) ? ($_SESSION['file']['nombrearchivo']) : '';

        if (!Util::validate_email($correo)) {
            return Util::error_general('El email no es correcto');
        }

        $db = new DbConection();
        $pdo = $db->openConect();

        try {
            $pdo->beginTransaction();

            if ($id > 0) {
                // Verifica si el registro existe antes de actualizar
                $q = "SELECT id FROM " . $db->getTable('tbl_secretarias') . " WHERE id = :id";
                $stmt = $pdo->prepare($q);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                if ($stmt->rowCount() > 0) {
                    $table = $db->getTable('tbl_secretarias');
                    $arrfieldscomma = array(
                        'secretaria' => $secretaria,
                        'secretario' => $secretario,
                        'correo' => $correo,
                        'tbl_usuario_id' => $tbl_usuario_id,
                        'image' => $image
                    );
                    $arrfieldsnocomma = array('update_at' => Util::date_now_server());
                    $q = Util::make_query_update($table, "id = '$id'", $arrfieldscomma, $arrfieldsnocomma);

                    $result = $pdo->query($q);
                    if (!$result) {
                        throw new Exception('Error actualizando los datos del secraetaría');
                    }

                    $arrjson = array('output' => array('valid' => true, 'id' => $id));
                } else {
                    throw new Exception('El registro no existe');
                }
            } else {
                if (!empty($secretaria)) {
                    // Inserta un nuevo registro
                    $q = "INSERT INTO " . $db->getTable('tbl_secretarias') . " (created_at, secretaria, secretario, correo, tbl_usuario_id, image)
                        VALUES (:created_at, :secretaria, :secretario, :correo, :tbl_usuario_id, :image)";
                    $stmt = $pdo->prepare($q);
                    $stmt->execute([
                        ':created_at' => Util::date_now_server(),
                        ':secretaria' => $secretaria,
                        ':secretario' => $secretario,
                        ':correo' => $correo,
                        ':tbl_usuario_id' => $tbl_usuario_id,
                        ':image' => $image
                    ]);

                    $arrjson = array('output' => array('valid' => true, 'response' => $pdo->lastInsertId()));
                } else {
                    throw new Exception('Faltan datos obligatorios');
                }
            }

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            $arrjson = Util::error_general($e->getMessage());
        } finally {
            $db->closeConect();
        }

        return $arrjson;
    }

    public static function calcularColorPorSecretaria($rqst)
    {
        $codigoDepartamento = isset($rqst['codigo_departamento']) ? intval($rqst['codigo_departamento']) : 0;
        $codigoMunicipio = isset($rqst['codigo_municipio']) ? intval($rqst['codigo_municipio']) : 0;
        $secretariaId = isset($rqst['secretariaId']) ? intval($rqst['secretariaId']) : 0;

        if ($codigoDepartamento == 0 || $codigoMunicipio == 0 || $secretariaId == 0) {
            return Util::error_missing_data();
        }

        $db = new DbConection();

        try {
            // Consultamos la configuración de puntaje por Pilar Id
            $puntajes = Util::sb_db_get("SELECT * FROM " . $db->getTable('tbl_puntajes_secretarias') . " WHERE tbl_secretaria_id = $secretariaId", false);

            $query = "";

            $cantidades = Util::sb_db_get($query, false);

            // Inicializar color neutro por defecto
            $colorDefecto = Util::getColorNeutroMapa();

            // Verificar si $puntajes tiene datos o está vacío
            $puntajesVacios = isset($puntajes['output']['response']['code']) && $puntajes['output']['response']['code'] == 104;
            $puntajesValidos = !$puntajesVacios && is_array($puntajes);

            $resultado = [];
            foreach ($cantidades as $cantidad) {
                // Asignar color neutro por defecto inicialmente
                $color = $colorDefecto;

                // Si hay puntajes válidos, verificar rangos
                if ($puntajesValidos) {
                    foreach ($puntajes as $puntaje) {
                        if ($cantidad['cantidad'] >= $puntaje['rango_desde'] && $cantidad['cantidad'] <= $puntaje['rango_hasta']) {
                            $color = $puntaje['color'];
                            break;
                        }
                    }
                }

                // Añadir todos los campos 
                $veredaData = $cantidad;
                $veredaData['color_calculado'] = $color;

                $resultado[] = $veredaData;
            }

            $arrjson = ['output' => ['valid' => true, 'response' => $resultado]];
            return $arrjson;
        } catch (Exception $e) {
            return Util::error_general("Error generando los colores: " . $e->getMessage());
        } finally {
            $db->closeConect();
        }
    }
}
