<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class MunicipioSecretaria
{



  public static function getProyectosPorSecretariaByMunicipioId($rqst)
  {
    $municipioId = isset($rqst['municipioId']) ? intval($rqst['municipioId']) : 0;
    $secretariaId = isset($rqst['secretariaId']) ? intval($rqst['secretariaId']) : 0;

    $db = new DbConection();
    $pdo = $db->openConect();

    // Consulta principal
    $queryProyectos = "
    SELECT 
        tbl_proyectos.id AS tbl_proyecto_id,
        tbl_secretarias.secretaria, 
        tbl_proyectos.tbl_secretarias_id, 
        tbl_proyectos.valor_proyecto, 
        tbl_proyectos.proyecto, 
        tbl_proyectos.porcentaje_ejecucion, 
        tbl_proyectos.fecha_entrega, 
        tbl_proyectos.estado 
    FROM 
        " . $db->getTable('tbl_proyectos') . " AS tbl_proyectos
    INNER JOIN 
        " . $db->getTable('tbl_secretarias') . " AS tbl_secretarias 
    ON 
        tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id 
    WHERE 
        tbl_proyectos.tbl_municipio_id = $municipioId AND tbl_secretarias.id = $secretariaId
    GROUP BY 
        tbl_secretarias.secretaria, 
        tbl_proyectos.valor_proyecto, 
        tbl_proyectos.proyecto, 
        tbl_proyectos.porcentaje_ejecucion, 
        tbl_proyectos.fecha_entrega
    ";

    // Consulta para obtener las secretarías con sus IDs
    $querySecretarias = "
    SELECT DISTINCT 
        tbl_secretarias.id AS tbl_secretarias_id, 
        tbl_secretarias.secretaria 
    FROM 
        " . $db->getTable('tbl_secretarias') . " AS tbl_secretarias
    INNER JOIN 
        " . $db->getTable('tbl_proyectos') . " AS tbl_proyectos
    ON 
        tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id
    WHERE 
        tbl_secretarias.id = $secretariaId
    ";

    // Ejecutar consulta principal
    $resultProyectos = $pdo->query($queryProyectos);
    $proyectos = [];
    if ($resultProyectos) {
      foreach ($resultProyectos as $valor) {
        $proyectos[] = $valor;
      }
    }

    // Ejecutar consulta de secretarías
    $resultSecretarias = $pdo->query($querySecretarias);
    $secretarias = [];
    if ($resultSecretarias) {
      foreach ($resultSecretarias as $valor) {
        $secretarias[] = [
          'id' => $valor['tbl_secretarias_id'],
          'nombre' => $valor['secretaria']
        ];
      }
    }

    // Construir la respuesta
    if (!empty($proyectos)) {
      $arrjson = [
        'output' => [
          'valid' => true,
          'response' => [
            'proyectos' => $proyectos,
            'secretarias' => $secretarias,
          ]
        ]
      ];
    } else {
      $arrjson = Util::error_no_result();
    }
    $db->closeConect();
    return $arrjson;
  }

  /**
   * Metodo para mostrar la informción de los proyectos por secretaria en municipios_secretarias_tic
   */
  public static function getProyectosPorSecretariaByMunicipioIdBySecretariaId($rqst)
  {
    $municipioId = isset($rqst['municipioId']) ? intval($rqst['municipioId']) : 0;
    $secretariaId = isset($rqst['secretariaId']) ? intval($rqst['secretariaId']) : 0;

    $db = new DbConection();
    $pdo = $db->openConect();

    // Consulta principal
    $queryProyectos = "
    SELECT 
        tbl_proyectos.id AS tbl_proyecto_id,
        tbl_secretarias.secretaria, 
        tbl_proyectos.tbl_secretarias_id, 
        tbl_proyectos.valor_proyecto, 
        tbl_proyectos.proyecto, 
        tbl_proyectos.porcentaje_ejecucion, 
        tbl_proyectos.fecha_entrega, 
        tbl_proyectos.estado 
    FROM 
        " . $db->getTable('tbl_proyectos') . " AS tbl_proyectos
    INNER JOIN 
        " . $db->getTable('tbl_secretarias') . " AS tbl_secretarias 
    ON 
        tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id 
    WHERE 
        tbl_proyectos.tbl_municipio_id = $municipioId AND tbl_secretarias.id = $secretariaId
    GROUP BY 
        tbl_secretarias.secretaria, 
        tbl_proyectos.valor_proyecto, 
        tbl_proyectos.proyecto, 
        tbl_proyectos.porcentaje_ejecucion, 
        tbl_proyectos.fecha_entrega
    ";

   
    // Consulta para obtener las secretarías con sus IDs
    $querySecretarias = "
    SELECT DISTINCT 
        tbl_secretarias.id AS tbl_secretarias_id, 
        tbl_secretarias.secretaria 
    FROM 
        " . $db->getTable('tbl_secretarias') . " AS tbl_secretarias
    INNER JOIN 
        " . $db->getTable('tbl_proyectos') . " AS tbl_proyectos
    ON 
        tbl_proyectos.tbl_secretarias_id = tbl_secretarias.id
    WHERE 
        tbl_proyectos.tbl_municipio_id = $municipioId AND tbl_secretarias.id = $secretariaId
    ";

    // Ejecutar consulta principal
    $resultProyectos = $pdo->query($queryProyectos);
    $proyectos = [];
    if ($resultProyectos) {
      foreach ($resultProyectos as $valor) {
        $proyectos[] = $valor;
      }
    }

    // Ejecutar consulta de secretarías
    $resultSecretarias = $pdo->query($querySecretarias);
    $secretarias = [];
    if ($resultSecretarias) {
      foreach ($resultSecretarias as $valor) {
        $secretarias[] = [
          'id' => $valor['tbl_secretarias_id'],
          'nombre' => $valor['secretaria']
        ];
      }
    }

    // Construir la respuesta
    if (!empty($proyectos)) {
      $arrjson = [
        'output' => [
          'valid' => true,
          'response' => [
            'proyectos' => $proyectos,
            'secretarias' => $secretarias,
          ]
        ]
      ];
    } else {
      $arrjson = Util::error_no_result();
    }
    $db->closeConect();
    return $arrjson;
  }
}
