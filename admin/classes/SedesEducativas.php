<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class SedesEducativas
{

    public function __construct() {}

    /**
     * Obtiene el total de sedes educativas con estado 'Antiguo_Activo' agrupadas por provincia.
     * @param array $rqst
     * @return array
     */
    public static function getSedesEducativasConProblemas($rqst)
    {
        $db = new DbConection();
        $pdo = $db->openConect();

        $table = $db->getTable('tbl_pae');
        $query = "SELECT provincia, COUNT(*) AS total
                FROM $table
                WHERE estado_sede = :estado
                GROUP BY provincia
                ORDER BY provincia";
        $stmt = $pdo->prepare($query);
        $estado = 'Antiguo_Activo';
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $response = $data ? ['output' => ['valid' => true, 'response' => $data]] : Util::error_no_result();

        $db->closeConect();
        return $response;
    }

    public static function getAll($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $query = "SELECT * FROM " . $db->getTable('tbl_sede_educativa');
        $stmt = $pdo->prepare($query);
        if ($id > 0) {
            $query = "SELECT * FROM " . $db->getTable('tbl_sede_educativa') . " WHERE id = :id";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        }
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $response = $data ? ['output' => ['valid' => true, 'response' => $data]] : Util::error_no_result();

        $db->closeConect();
        return $response;
    }

    /**
     * Obtiene los datos de la sede educativa
     * @param array $rqst
     * @return array
     */
    public static function getSedeEducativaDatos($rqst)
    {
        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

        if ($id > 0) {

            $db = new DbConection();
            $pdo = $db->openConect();

            $query = "SELECT tbl_pae.*, tbl_sede_educativa.nombre, 
            tbl_instituciones_educativas.id as institucion_id, 
            tbl_instituciones_educativas.nombre_institucion, 
            tbl_sede_educativa.nombre, 
            tbl_sede_educativa.id as sede_educativa_id, 
            tbl_ciudades_accion_unificada.municipio, 
            tbl_vereda.nombre_vereda, tbl_usuarios.nombre AS Usuario, tbl_usuarios.apellido, tbl_usuarios.identificacion_tipo AS usuario_cc, 
            tbl_usuarios.identificacion_num AS usuario_cc_num, tbl_usuarios.email AS usuario_email
           FROM " . $db->getTable('tbl_pae') . "
           INNER JOIN " . $db->getTable('tbl_sede_educativa') . "  ON tbl_pae.tbl_sede_educativa_id = tbl_sede_educativa.id
           INNER JOIN " . $db->getTable('tbl_instituciones_educativas') . "   ON tbl_sede_educativa.tbl_instituciones_educativas_id = tbl_instituciones_educativas.id 
           INNER JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . "  ON tbl_sede_educativa.tbl_ciudad_id = tbl_ciudades_accion_unificada.codigo_muncipio 
           INNER JOIN " . $db->getTable('tbl_vereda') . "  ON tbl_sede_educativa.tbl_vereda_id = tbl_vereda.id 
           LEFT JOIN " . $db->getTable('tbl_usuarios') . " ON tbl_pae.tbl_user_id = tbl_usuarios.id
           WHERE tbl_sede_educativa.id = :id GROUP BY tbl_sede_educativa.id";

            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            $stmt->execute();

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $response = $data ? ['output' => ['valid' => true, 'response' => $data]] : Util::error_no_result();

            $db->closeConect();
            return $response;
        } else {
            return  Util::error_no_result();
        }
    }

    /**
     * Obtiene las sedes educativas por municipio
     * @param array $rqst
     * @return array
     */
    public static function getSedeEducaticasByCodMunicipio($rqst)
    {
        $codigo_muncipio = isset($rqst['codigo_muncipio']) ? intval($rqst['codigo_muncipio']) : 0;

        if ($codigo_muncipio > 0) {

            $db = new DbConection();
            $pdo = $db->openConect();

            $query = "SELECT 
                    tbl_pae.rector, 
                    tbl_pae.cc, 
                    tbl_pae.tel, 
                    tbl_pae.sector, 
                    tbl_instituciones_educativas.id as institucion_id, 
                    tbl_instituciones_educativas.nombre_institucion, 
                    tbl_sede_educativa.nombre, 
                    tbl_sede_educativa.id as sede_educativa_id, 
                    tbl_ciudades.id municipio_id,
                    tbl_ciudades.codigo_muncipio, 
                    tbl_ciudades.municipio, 
                    tbl_vereda.nombre_vereda
                FROM " . $db->getTable('tbl_pae') . " 
                INNER JOIN " . $db->getTable('tbl_instituciones_educativas') . " 
                    ON tbl_pae.tbl_instituciones_educativas_id = tbl_instituciones_educativas.id 
                INNER JOIN " . $db->getTable('tbl_sede_educativa') . " 
                    ON tbl_instituciones_educativas.id = tbl_sede_educativa.tbl_instituciones_educativas_id
                LEFT JOIN " . $db->getTable('tbl_ciudades') . " 
                    ON tbl_sede_educativa.tbl_ciudad_id = tbl_ciudades.codigo_muncipio
                LEFT JOIN " . $db->getTable('tbl_vereda') . " 
                    ON tbl_sede_educativa.tbl_vereda_id = tbl_vereda.id
                WHERE tbl_sede_educativa.tbl_ciudad_id = :codigo_muncipio
                GROUP BY tbl_sede_educativa.id";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':codigo_muncipio', $codigo_muncipio, PDO::PARAM_INT);

            $stmt->execute();

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $response = $data ? ['output' => ['valid' => true, 'response' => $data]] : Util::error_no_result();

            $db->closeConect();
            return $response;
        } else {
            return  Util::error_no_result();
        }
    }
}
