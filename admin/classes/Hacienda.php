<?php

class Hacienda {

    public function __construct() {}

    public static function getAll($rqst) {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_hacienda');
        if ($id > 0) {
            $q .= " WHERE id = " . $id;
        }

        $result = $pdo->query($q);
        $arr = [];

        if ($result) {
            foreach ($result as $valor) {
                $arr[] = $valor;
            }
            $arrjson = ['output' => ['valid' => true, 'response' => $arr]];
        } else {
            $arrjson = Util::error_no_result();
        }

        $db->closeConect();
        return $arrjson;
    }

    public static function save($rqst) {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $tbl_municipio_id = $rqst['tbl_municipio_id'] ?? '';
        $date = $rqst['date'] ?? '';
        $provincia = $rqst['provincia'] ?? '';
        $tbl_departamento_id = $rqst['tbl_departamento_id'] ?? '';
        $secretaria = $rqst['secretaria'] ?? '';
        $objeto = $rqst['objeto'] ?? '';
        $accion = $rqst['accion'] ?? '';
        $cantidad = $rqst['cantidad'] ?? '';
        $incautacion_licores = $rqst['incautacion_licores'] ?? '';
        $incautacion_cigarrillos = $rqst['incautacion_cigarrillos'] ?? '';
        $capacitacion_programada = $rqst['capacitacion_programada'] ?? '';
        $observaciones = $rqst['observaciones'] ?? '';

        $tbl_usuario_id = $_SESSION['session_user']['id'];

        $db = new DbConection();
        $pdo = $db->openConect();

        if ($id > 0) {
            // Actualizar
            $q = "SELECT id FROM " . $db->getTable('tbl_hacienda') . " WHERE id = " . $id;
            $result = $pdo->query($q);

            if ($result) {
                $table = $db->getTable('tbl_hacienda');
                $arrfieldscomma = [
                    'tbl_municipio_id' => $tbl_municipio_id,
                    'date' => $date,
                    'provincia' => $provincia,
                    'tbl_departamento_id' => $tbl_departamento_id,
                    'secretaria' => $secretaria,
                    'objeto' => $objeto,
                    'accion' => $accion,
                    'cantidad' => $cantidad,
                    'incautacion_licores' => $incautacion_licores,
                    'incautacion_cigarrillos' => $incautacion_cigarrillos,
                    'capacitacion_programada' => $capacitacion_programada,
                    'observaciones' => $observaciones,
                    'tbl_usuario_id' => $tbl_usuario_id
                ];
                $arrfieldsnocomma = ['dtcreate_at' => Util::date_now_server()];
                $q = Util::make_query_update($table, "id = '$id'", $arrfieldscomma, $arrfieldsnocomma);
                $result = $pdo->query($q);

                $arrjson = $result
                    ? ['output' => ['valid' => true, 'id' => $id]]
                    : Util::error_general('Error actualizando los datos de Hacienda');
            } else {
                $arrjson = Util::error_general();
            }

        } else {
            // Insertar nuevo
            if (!empty($tbl_municipio_id)) {
                $q = "INSERT INTO " . $db->getTable('tbl_hacienda') . " (
                    dtcreate_at, accion, cantidad, incautacion_licores, incautacion_cigarrillos, 
                    capacitacion_programada, observaciones, tbl_municipio_id, date, secretaria, 
                    objeto, provincia, tbl_departamento_id, tbl_usuario_id
                ) VALUES (
                    " . Util::date_now_server() . ", :accion, :cantidad, :incautacion_licores, 
                    :incautacion_cigarrillos, :capacitacion_programada, :observaciones, 
                    :tbl_municipio_id, :date, :secretaria, :objeto, :provincia, 
                    :tbl_departamento_id, :tbl_usuario_id
                )";

                $stmt = $pdo->prepare($q);
                $params = [
                    'accion' => $accion,
                    'cantidad' => $cantidad,
                    'incautacion_licores' => $incautacion_licores,
                    'incautacion_cigarrillos' => $incautacion_cigarrillos,
                    'capacitacion_programada' => $capacitacion_programada,
                    'observaciones' => $observaciones,
                    'tbl_municipio_id' => $tbl_municipio_id,
                    'date' => $date,
                    'secretaria' => $secretaria,
                    'objeto' => $objeto,
                    'provincia' => $provincia,
                    'tbl_departamento_id' => $tbl_departamento_id,
                    'tbl_usuario_id' => $tbl_usuario_id
                ];

                if ($stmt->execute($params)) {
                    $arrjson = ['output' => ['valid' => true, 'response' => $pdo->lastInsertId()]];
                } else {
                    $arrjson = Util::error_general('Error al guardar los datos en Hacienda');
                }
            } else {
                $arrjson = Util::error_missing_data();
            }
        }

        $db->closeConect();
        return $arrjson;
    }
}
