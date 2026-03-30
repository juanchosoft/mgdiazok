<?php
class Barrio
{
    public static function getByComuna($rqst)
    {
        $comuna = isset($rqst['comuna']) ? (int)$rqst['comuna'] : 0;

        if ($comuna <= 0) {
            return Util::error_missing_data();
        }

        $db = new DbConection();
        $pdo = $db->openConect();

        try {
            $tabla = $db->getTable('tbl_barrios');

            $sql = "SELECT id, barrio 
                    FROM {$tabla}
                    WHERE tbl_comuna_id = :com
                    ORDER BY barrio ASC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([':com' => $comuna]);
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
