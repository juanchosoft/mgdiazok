<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Acciong
{

    public function __construct() {}

    public static function getAll($rqst)
    {

        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_acciong');
        if ($id > 0) {
            $q = "SELECT * FROM " . $db->getTable('tbl_acciong') . " WHERE id = " . $id;
        }
        $result = $pdo->query($q);
        $arr = array();
        if ($result) {
            foreach ($result as $valor) {
                $arr[] = $valor;
            }
            $arrjson = array('output' => array('valid' => true, 'response' => $arr));
        } else {
            $arrjson = Util::error_no_result();
        }
        $db->closeConect();
        return $arrjson;
    }

    public static function save($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $accion = isset($rqst['accion']) ? ($rqst['accion']) : '';
        $tbl_usuario_id = $_SESSION['session_user']['id'];

        $db = new DbConection();
        $pdo = $db->openConect();

        if ($id > 0) {
            // Actualiza la información
            $q = "SELECT id FROM " . $db->getTable('tbl_acciong') . " WHERE id = " . $id;
            $result = $pdo->query($q);
            if ($result) {
                $table = $db->getTable('tbl_acciong');
                $arrfieldscomma = array(
                    'accion' => $accion,
                    'tbl_usuario_id' => $tbl_usuario_id
                );
                $arrfieldsnocomma = array('dtcreate' => Util::date_now_server());
                $q = Util::make_query_update($table, "id = '$id'", $arrfieldscomma, $arrfieldsnocomma);
                $result = $pdo->query($q);
                if (!$result) {
                    $arrjson = Util::error_general('Actualizando los datos de las Acciones');
                } else {
                    $arrjson = array('output' => array('valid' => true, 'id' => $id));
                }
            } else {
                $arrjson = Util::error_general();
            }
        } else {
            if ($accion > 0) {
                $q = "INSERT INTO " . $db->getTable('tbl_acciong') . " (dtcreate, accion, tbl_usuario_id)
                VALUES (" . Util::date_now_server() . ", :accion, :tbl_usuario_id)";
                $result = $pdo->prepare($q);
                $arrparam = array(
                    ':accion' => $accion,
                    ':tbl_usuario_id' => $tbl_usuario_id
                );
                if ($result->execute($arrparam)) {
                    $arrjson = array('output' => array('valid' => true, 'response' => $pdo->lastInsertId()));
                } else {
                    $arrjson = Util::error_general(' Al guardar los datos de la Accion');
                }
            } else {
                $arrjson = Util::error_missing_data();
            }
        }
        $db->closeConect();
        return $arrjson;
    }

    public static function delete($rqst)
    {

        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "DELETE FROM " . $db->getTable('tbl_acciong') . " WHERE id = " . $id;
        $result = $pdo->query($q);
        if ($result) {
            $arrjson = array('output' => array('valid' => true, 'error' => $pdo->errorInfo()));
        } else {
            $arrjson = Util::error_no_result();
        }
        $db->closeConect();

        return $arrjson;
    }
}
