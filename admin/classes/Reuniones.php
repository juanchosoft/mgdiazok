<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Reuniones
{

  public function __construct() {}

  public static function getAll($rqst)
  {

    $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
    $tipo = isset($rqst['tipo']) ? ($rqst['tipo']) : '';

    $db = new DbConection();
    $pdo = $db->openConect();

    $q = "SELECT tbl_reuniones.*, tbl_ciudades_accion_unificada.municipio, candidatos.nombre, candidatos.apellido, candidatos.aspirante
      FROM " . $db->getTable('tbl_reuniones') . "
      INNER JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . " 
      ON tbl_reuniones.tbl_municipio_id = tbl_ciudades_accion_unificada.codigo_muncipio
      INNER JOIN " . $db->getTable('candidatos') . " 
      ON tbl_reuniones.tbl_candidato_id = candidatos.id
      ORDER BY tbl_reuniones.id ASC";

    if ($id > 0) {
      $q = "SELECT * FROM " . $db->getTable('tbl_reuniones') . " WHERE id = " . $id;
    }

    if ($tipo != "") {
      $q = "SELECT * FROM " . $db->getTable('tbl_reuniones') . " WHERE tipo = '$tipo' AND habilitado = 'si'";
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

  /**
   * Funcion para validar si la cedula ingresa ya existe
   * [available description]
   * @param  [type] $rqst [description]
   * @return [type]       [description]
   */



  public static function save($rqst)
  {
    $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
    $tbl_departamento_id = isset($rqst['tbl_departamento_id']) ? intval($rqst['tbl_departamento_id']) : 0;
    $tbl_municipio_id = isset($rqst['tbl_municipio_id']) ? intval($rqst['tbl_municipio_id']) : 0;
    $date = isset($rqst['date']) ? ($rqst['date']) : '';
    $cantidad = isset($rqst['cantidad']) ? ($rqst['cantidad']) : '';
    $temas = isset($rqst['temas']) ? ($rqst['temas']) : '';
    $tbl_candidato_id = isset($rqst['tbl_candidato_id']) ? ($rqst['tbl_candidato_id']) : '';
    $observaciones = isset($rqst['observaciones']) ? ($rqst['observaciones']) : '';
    $tipo = isset($rqst['tipo']) ? ($rqst['tipo']) : '';
    $tbl_usuario_id =  intval($_SESSION['session_user']['id']);
    $img = isset($_SESSION['file']['cantidadarchivo']) ? ($_SESSION['file']['cantidadarchivo']) : '';

    if($date == "") {
      return Util::error_general('Debe ingresar una fecha');
    }
    if($temas == ""){
      return Util::error_general('Debe ingresar los temas tratados');
    }


    // Convertir fecha de formato DD/MM/YYYY a timestamp para base de datos
    $dateObject = DateTime::createFromFormat('d/m/Y', $date);
    if ($dateObject) {
      // Para campo timestamp, usar formato Y-m-d H:i:s
      $date = $dateObject->format('Y-m-d H:i:s');
      // Si solo necesitas la fecha sin hora, puedes usar:
      // $date = $dateObject->format('Y-m-d') . ' 00:00:00';
    } else {
      return Util::error_general('Formato de fecha inválido. Se esperaba DD/MM/YYYY (ej: 01/08/2025).');
    }

    $db = new DbConection();
    $pdo = $db->openConect();

    if ($id > 0) {
      $q0 = "SELECT * FROM " . $db->getTable('tbl_reuniones') . " WHERE id = " . $id;
      $result0 = $pdo->query($q0);
      if ($result0) {
        $table = $db->getTable('tbl_reuniones');
        $arrfieldscomma = array(
          'cantidad' => $cantidad,
          'date' => $date,
          'temas' => $temas,
          'tbl_candidato_id' => $tbl_candidato_id,
          'tipo' => $tipo,
          'observaciones' => $observaciones,
          'img' => $img,
          'tbl_departamento_id' => $tbl_departamento_id,
          'tbl_municipio_id' => $tbl_municipio_id,
        );
        $arrfieldsnocomma = array('created_at' => Util::date_now_server());
        $q = Util::make_query_update($table, "id = '$id'", $arrfieldscomma, $arrfieldsnocomma);
        $result = $pdo->query($q);

        // Obtemos el valor de la imagen del producto
        $file = "";
        foreach ($result0 as $valor0) {
          $file = $valor0['img'];
        }

        if (!$result) {
          $arrjson = Util::error_general('Actualizando los datos del Lider');
        } else {
          $arrjson = array('output' => array('valid' => true, 'id' => $id, 'img' => $file));
        }
      } else {
        $arrjson = Util::error_general();
      }
    } else {
      if ($cantidad != "" || $temas != "") {
        $q = "INSERT INTO " . $db->getTable('tbl_reuniones') . " (created_at, cantidad, temas, date, tbl_candidato_id, tipo, observaciones,  img, tbl_departamento_id, tbl_municipio_id,  tbl_usuario_id) VALUES
                                              ( " . Util::date_now_server() . ", :cantidad, :temas, :date, :tbl_candidato_id, :tipo, :observaciones,  :img, :tbl_departamento_id, :tbl_municipio_id, :tbl_usuario_id)";
        $result = $pdo->prepare($q);
        $arrparam = array(
          'cantidad' => $cantidad,
          'date' => $date,
          'temas' => $temas,
          'tbl_candidato_id' => $tbl_candidato_id,
          'tipo' => $tipo,
          'observaciones' => $observaciones,
          'img' => $img,
          'tbl_departamento_id' => $tbl_departamento_id,
          'tbl_municipio_id' => $tbl_municipio_id,
          ':tbl_usuario_id' => $tbl_usuario_id

        );



        if ($result->execute($arrparam)) {
          $arrjson = array('output' => array('valid' => true, 'response' => $pdo->lastInsertId()));
        } else {
          $arrjson = Util::error_general('Ingresando los datos del lider');
        }
      } else {
        $arrjson = Util::error_missing_data();
      }
    }
    $db->closeConect();
    return $arrjson;
  }
}
