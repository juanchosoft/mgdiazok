<?php

class Factores
{

    public function __construct() {}

    public static function getAll($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        try {
            if ($id > 0) {
                $query = "SELECT tbl_factores.*, tbl_area.nombre AS area, tbl_pilar.nombre AS pilar, tbl_ejes.nombre AS eje
                    FROM " . $db->getTable('tbl_factores') . "
                    INNER JOIN " . $db->getTable('tbl_area') . " ON tbl_factores.tec_area_id = tbl_area.id
                    INNER JOIN " . $db->getTable('tbl_pilar') . " ON tbl_factores.tec_pilar_id = tbl_pilar.id
                    INNER JOIN " . $db->getTable('tbl_ejes') . " ON tbl_factores.tbl_eje_id = tbl_ejes.id  
                    WHERE tbl_factores.id = :id"; 

                $stmt = $pdo->prepare($query);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            } else {
                $query = "SELECT tbl_factores.*, tbl_area.nombre AS area, tbl_pilar.nombre AS pilar, tbl_ejes.nombre AS eje
                        FROM " . $db->getTable('tbl_factores') . "
                        INNER JOIN " . $db->getTable('tbl_area') . " ON tbl_factores.tec_area_id = tbl_area.id
                        INNER JOIN " . $db->getTable('tbl_pilar') . " ON tbl_factores.tec_pilar_id = tbl_pilar.id
                        INNER JOIN " . $db->getTable('tbl_ejes') . " ON tbl_factores.tbl_eje_id = tbl_ejes.id"; 

                $stmt = $pdo->prepare($query);
            }

            $stmt->execute();
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($results) {
                $response = array('output' => array('valid' => true, 'response' => $results));
            } else {
                $response = Util::error_no_result();
            }
        } catch (Exception $e) {
            $response = Util::error_general($e->getMessage());
        } finally {
            $db->closeConect();
        }

        return $response;
    }

    public static function save($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $requiredFields = ['ejeId', 'pilarId', 'areaId', 'puntaje', 'tipo', 'tipo_medicion', 'secretariaId'];

        // Solo validar 'icono' si es un registro nuevo (id == 0)
        if ($id == 0) {
            $requiredFields[] = 'icono';
        }

        foreach ($requiredFields as $field) {
            if (empty($rqst[$field]) && $rqst[$field] !== '0') {
            return Util::error_missing_data();
            }
        }
        $ejeId = intval($rqst['ejeId']);
        $pilarId = intval($rqst['pilarId']);
        $areaId = intval($rqst['areaId']);
        $puntaje = intval($rqst['puntaje']);
        $secretariaId = intval($rqst['secretariaId']);
        $tipo = $rqst['tipo'];
        $tipo_medicion = $rqst['tipo_medicion'];
        $icono = $rqst['icono'];
        $tec_usuario_id =  intval($_SESSION['session_user']['id']);

        $db = new DbConection();
        $pdo = $db->openConect();

        if ($id > 0) {
            //actualiza la informacion
            $q = "SELECT id FROM " . $db->getTable('tbl_factores') . " WHERE id = " . $id;
            $result = $pdo->query($q);
            if ($result) {
                $table = $db->getTable('tbl_factores');
                $arrfieldscomma = array(
                    'tbl_eje_id' => $ejeId,
                    'tec_area_id' => $areaId,
                    'puntaje' => $puntaje,
                    'tec_pilar_id' => $pilarId,
                    'tipo' => $tipo,
                    'icono' => $icono,
                    'tipo_medicion' => $tipo_medicion,
                    'tec_usuario_id' => $tec_usuario_id,
                    'tbl_secretaria_id' => $secretariaId,
                );
                $arrfieldsnocomma = array('dtcreate' => Util::date_now_server());
                $q = Util::make_query_update($table, "id = '$id'", $arrfieldscomma, $arrfieldsnocomma);
                $result = $pdo->query($q);
                if (!$result) {
                    $arrjson = Util::error_general();
                } else {
                    $arrjson = array('output' => array('valid' => true, 'id' => $id));
                }
            } else {
                $arrjson = Util::error_general();
            }
        } else {
            if ($ejeId > 0 && $pilarId  > 0 && $tipo != '' && $areaId > 0 && $tipo_medicion != '') {
                $q = "INSERT INTO " . $db->getTable('tbl_factores') . " (dtcreate, tipo, tbl_eje_id, tec_area_id, tec_pilar_id, tec_usuario_id, tipo_medicion, icono, puntaje)
                VALUES ( " . Util::date_now_server() . ", :tipo, :tbl_eje_id, :tec_area_id, :tec_pilar_id, :tec_usuario_id, :tipo_medicion, :icono, :puntaje, :tbl_secretaria_id)";
                $result = $pdo->prepare($q);
                $arrparam = array(
                    ':tipo' => $tipo,
                    ':tbl_eje_id' => $ejeId,
                    ':tec_area_id' => $areaId,
                    ':tec_pilar_id' => $pilarId,
                    ':tec_usuario_id' => $tec_usuario_id,
                    ':tipo_medicion' => $tipo_medicion,
                    ':icono' => $icono,
                    ':puntaje' => $puntaje,
                    ':tbl_secretaria_id' => $secretariaId,
                );
                if ($result->execute($arrparam)) {
                    $arrjson = array('output' => array('valid' => true, 'response' => $pdo->lastInsertId()));
                } else {
                    $arrjson = Util::error_general(' Al guardar ingreso de factores');
                }
            } else {
                $arrjson = Util::error_missing_data();
            }
        }
        $db->closeConect();
        return $arrjson;
    }
}
