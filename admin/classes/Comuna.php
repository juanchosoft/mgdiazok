<?php
class Comuna
{
    public static function getByMunicipio($rqst)
    {
        $municipio = isset($rqst['municipio']) ? (int)$rqst['municipio'] : 0;

        if ($municipio <= 0) {
            return Util::error_missing_data();
        }

        $db = new DbConection();
        $pdo = $db->openConect();

        try {
            $tabla = $db->getTable('tbl_comunas');

            $sql = "SELECT id, comuna 
                    FROM {$tabla}
                    WHERE tbl_ciudad_id = :mun
                    ORDER BY comuna ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':mun' => $municipio]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $db->closeConect();

            if (!$rows) {
                return Util::error_no_result();
            }

            return ['output' => ['valid' => true, 'response' => $rows]];
        } catch (Throwable $e) {
            $db->closeConect();
            return Util::error_general($e->getMessage());
        }
    }
}
