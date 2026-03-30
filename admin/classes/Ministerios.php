<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Ministerios
{

    public function __construct() {}

    public static function getAll($rqst)
    {

        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_ministerios');
        if ($id > 0) {
            $q = "SELECT * FROM " . $db->getTable('tbl_ministerios') . " WHERE id = " . $id;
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


    public static function getAllproyectos($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $tableProyectos = $db->getTable('tbl_ministerios_proyectos');
        $tableMinisterios = $db->getTable('tbl_ministerios');

        $params = [];
        $q = "SELECT m.id AS tbl_ministerios_id, m.ministerio, SUM(p.valor_proyecto) AS sumaproyectos
              FROM $tableProyectos p
              INNER JOIN $tableMinisterios m ON p.tbl_ministerios_id = m.id";

        if ($id > 0) {
            $q .= " WHERE m.id = :id";
            $params[':id'] = $id;
        }

        $q .= " GROUP BY m.id, m.ministerio";

        $stmt = $pdo->prepare($q);
        $result = $stmt->execute($params) ? $stmt : false;

        $arrpro = [];
        if ($result) {
            $arrpro = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $arrjson = ['output' => ['valid' => true, 'response' => $arrpro]];
        } else {
            $arrjson = Util::error_no_result();
        }

        $db->closeConect();
        return $arrjson;
    }



    public static function save($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $ministerio = isset($rqst['ministerio']) ? ($rqst['ministerio']) : '';
        $ministro = isset($rqst['ministro']) ? ($rqst['ministro']) : '';
        $correo = isset($rqst['correo']) ? ($rqst['correo']) : '';
        $tbl_usuario_id = $_SESSION['session_user']['id'];

        // Por defecto, usar default.png
        $image = 'default.png';

        // Solo usar la imagen si hay una NUEVA cargada en esta sesión
        if (isset($_SESSION['file']['nombrearchivo']) && !empty($_SESSION['file']['nombrearchivo'])) {
            $image = $_SESSION['file']['nombrearchivo'];
        }

        if (!Util::validate_email($correo)) {
            return Util::error_general('El email no es correcto');
        }

        $db = new DbConection();
        $pdo = $db->openConect();

        if ($id > 0) {
            $q = "SELECT id FROM " . $db->getTable('tbl_ministerios') . " WHERE id = " . $id;
            $result = $pdo->query($q);
            if ($result) {
                $table = $db->getTable('tbl_ministerios');
                $arrfieldscomma = array(
                    'ministerio' => $ministerio,
                    'ministro' => $ministro,
                    'correo' => $correo,
                    'tbl_usuario_id' => $tbl_usuario_id
                );
                if (isset($_SESSION['file']['nombrearchivo']) && !empty($_SESSION['file']['nombrearchivo'])) {
                    $arrfieldscomma['image'] = $_SESSION['file']['nombrearchivo'];
                }

                $arrfieldsnocomma = array('update_at' => Util::date_now_server());
                $q = Util::make_query_update($table, "id = '$id'", $arrfieldscomma, $arrfieldsnocomma);
                $result = $pdo->query($q);

                if (!$result) {
                    $arrjson = Util::error_general('Actualizando los datos del ministerio');
                } else {
                    $arrjson = array('output' => array('valid' => true, 'id' => $id));
                }
            } else {
                $arrjson = Util::error_general();
            }
        } else {
            if (!empty($ministerio)) {
                $q = "INSERT INTO " . $db->getTable('tbl_ministerios') . " 
                (created_at, ministerio, ministro, correo, tbl_usuario_id, image)
                VALUES (" . Util::date_now_server() . ", :ministerio, :ministro, :correo, :tbl_usuario_id, :image)";
                
                $result = $pdo->prepare($q);
                $arrparam = array(
                    ':ministerio' => $ministerio,
                    ':ministro' => $ministro,
                    ':correo' => $correo,
                    ':tbl_usuario_id' => $tbl_usuario_id,
                    ':image' => $image
                );

                if ($result->execute($arrparam)) {
                    $arrjson = array('output' => array('valid' => true, 'response' => $pdo->lastInsertId()));
                } else {
                    $arrjson = Util::error_general('Al guardar los datos del ministerio');
                }
            } else {
                $arrjson = Util::error_missing_data();
            }
        }

        // Limpiar la imagen de sesión para evitar arrastre
        unset($_SESSION['file']);

        $db->closeConect();
        return $arrjson;
    }

}
