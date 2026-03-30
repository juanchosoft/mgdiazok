<?php
class PartidoPolitico
{

    public function __construct()
    {

    }

    public static function getAll($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_partidos_politicos');
        $params = [];

        if ($id > 0) {
            $q .= " WHERE id = :id";
            $params[':id'] = $id;
        }

        try {
            $stmt = $pdo->prepare($q);
            $stmt->execute($params);
            $arr = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($arr) {
                $arrjson = array('output' => array('valid' => true, 'response' => $arr));
            } else {
                $arrjson = array('output' => array('valid' => true, 'response' => []));
            }
        } catch (PDOException $e) {
            $arrjson = Util::error_general('Al obtener los datos de partidos políticos.');
        } finally {
            $db->closeConect();
        }
        return $arrjson;
    }
}
