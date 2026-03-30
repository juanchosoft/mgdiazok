<?php
use PhpOffice\PhpSpreadsheet\IOFactory;
/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Lideres
{

  public function __construct()
  {
  }

  public static function getLideresByMunicipio($rqst)
{
    $municipio    = isset($rqst['municipio']) ? (int)$rqst['municipio'] : 0;
    $departamento = isset($rqst['departamento']) ? (int)$rqst['departamento'] : 0;

    if ($municipio <= 0) {
        return Util::error_missing_data();
    }

    $db  = new DbConection();
    $pdo = $db->openConect();

    try {
        $tabla = $db->getTable('tbl_lideres');

        $sql = "
            SELECT
                {$tabla}.id,
                {$tabla}.nombre,
                {$tabla}.apellido,
                {$tabla}.identificacion_tipo,
                {$tabla}.identificacion_num,
                {$tabla}.tbl_departamento_id,
                {$tabla}.tbl_municipio_id,
                {$tabla}.email,
                {$tabla}.telefono,
                {$tabla}.tipo,
                {$tabla}.tipo_persona,
                {$tabla}.profesion,
                {$tabla}.habilitado,
                {$tabla}.img,
                {$tabla}.tbl_usuario_id,
                {$tabla}.observaciones,
                {$tabla}.created_at,
                tbl_secretarias.secretaria
            FROM {$tabla}
            INNER JOIN tbl_secretarias
                ON {$tabla}.tbl_secretarias_id = tbl_secretarias.id
            WHERE {$tabla}.tbl_municipio_id = :mun
                AND LOWER(TRIM(REPLACE(REPLACE({$tabla}.tipo, '\r', ''), '\n', ''))) = 'colaborador'              
            ORDER BY {$tabla}.created_at DESC, {$tabla}.id DESC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':mun' => $municipio
        ]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($rows)) {
            return Util::error_no_result();
        }

        return [
            'output' => [
                'valid'    => true,
                'response' => $rows
            ]
        ];

    } catch (Throwable $e) {
        return Util::error_general($e->getMessage());
    } finally {
        $db->closeConect();
    }
}


  public static function getAll($rqst)
{
    $id   = isset($rqst['id']) ? intval($rqst['id']) : 0;
    $tipo = isset($rqst['tipo']) ? $rqst['tipo'] : '';

    $db  = new DbConection();
    $pdo = $db->openConect();

    try {

        // QUERY BASE
        $q = "
         SELECT
                L.*,
                U.nombre AS usuario,
                C.subregion,
                C.municipio
            FROM {$db->getTable('tbl_lideres')} L
            LEFT JOIN {$db->getTable('tbl_usuarios')} U
                ON L.tbl_usuario_id = U.id
            LEFT JOIN {$db->getTable('tbl_ciudades_accion_unificada')} C
                ON L.tbl_municipio_id = C.codigo_muncipio
            WHERE LOWER(TRIM(L.verificado)) = 'no'
            ORDER BY L.id DESC

        ";

        // FILTROS
        if ($id > 0) {
            $q .= " WHERE L.id = :id";
        } elseif ($tipo != "") {
            $q .= " WHERE L.tipo = :tipo AND L.habilitado = 'si'";
        }

        $q .= " ORDER BY L.id ASC";

        $stmt = $pdo->prepare($q);

        if ($id > 0) {
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        } elseif ($tipo != "") {
            $stmt->bindValue(':tipo', $tipo, PDO::PARAM_STR);
        }

        $stmt->execute();
        $arr = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $arrjson = [
            'output' => [
                'valid'    => true,
                'response' => $arr
            ]
        ];

    } catch (Throwable $e) {
        $arrjson = Util::error_general(
            'Error consultando líderes: ' . $e->getMessage()
        );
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
  public static function available($rqst)
  {
    $identificacion_num  = isset($rqst['identificacion_num ']) ? ($rqst['identificacion_num ']) : '';

    $db = new DbConection();
    $pdo = $db->openConect();

    $q = "SELECT * FROM " . $db->getTable('tbl_lideres') . " WHERE identificacion_num  = :identificacion_num ";
    $result = $pdo->prepare($q);
    $arr = array();
    $arrparam = array(":identificacion_num " => $identificacion_num);
    
    if ($result->execute($arrparam)) {
      foreach ($result as $valor) {
        $arr[] = $valor;
      }
      if (count($arr) > 0) {
        $arrjson = Util::error_general('El Lider ingresado ya existe en nuestro sistema');
      } else {
        $arrjson = array('output' => array('valid' => true, 'response' => 'available'));
      }
    } else {
      $arrjson = Util::error_general('');
    }
    $db->closeConect();
    return $arrjson;
  }


 public static function save($rqst)
{
    $db  = new DbConection();
    $pdo = $db->openConect();

    $id = isset($rqst['id']) && $rqst['id'] !== '' ? intval($rqst['id']) : null;
    
    // Es importante validar que la sesión exista para evitar errores
    $tbl_usuario_id = $_SESSION['session_user']['id'] ?? null;

    // 1. Definimos los datos base que comparten tanto INSERT como UPDATE
    $data = [
        ':nombre'                => $rqst['nombre'] ?? null,
        ':apellido'              => '',
        ':telefono'              => $rqst['telefono'] ?? null,
        ':email'                 => $rqst['email'] ?? null,
        ':profesion'             => $rqst['profesion'] ?? null,
        ':contratista'           => $rqst['contratista'] ?? null,
        ':identificacion_tipo'   => $rqst['identificacion_tipo'] ?? null,
        ':identificacion_num'    => $rqst['identificacion_num'] ?? null,
        ':tbl_secretarias_id'    => $rqst['tbl_secretarias_id'] ?? null,
        ':tbl_departamento_id'   => $rqst['tbl_departamento_id'] ?? null,
        ':tbl_municipio_id'      => $rqst['tbl_municipio_id'] ?? null,
        ':tbl_comuna_id'         => !empty($rqst['tbl_comuna_id']) ? intval($rqst['tbl_comuna_id']) : 0,
        ':tbl_barrio_id'         => !empty($rqst['tbl_barrio_id']) ? intval($rqst['tbl_barrio_id']) : 0,
        ':fecha_nacimiento'      => (!empty($rqst['fecha_nacimiento']) && $rqst['fecha_nacimiento'] !== '') ? $rqst['fecha_nacimiento'] : null,
        ':habilitado'            => $rqst['habilitado'] ?? null,
        ':observaciones'         => $rqst['observaciones'] ?? null,
        ':senado'                => $rqst['senado'] ?? null,
        ':camara'                => $rqst['camara'] ?? null,
        ':tipo'                  => $rqst['tipo'] ?? 'Líder',
        ':tipo_persona'          => $rqst['tipo_persona'] ?? 'Civil',
        ':img'                   => $rqst['img'] ?? null,
    ];

    try {

        if ($id) {
            // --- Lógica de ACTUALIZACIÓN ---
            $sql = "
                UPDATE " . $db->getTable('tbl_lideres') . " SET
                    nombre = :nombre,
                    apellido = :apellido,
                    telefono = :telefono,
                    email = :email,
                    profesion = :profesion,
                    contratista = :contratista,
                    identificacion_tipo = :identificacion_tipo,
                    identificacion_num = :identificacion_num,
                    tbl_secretarias_id = :tbl_secretarias_id,
                    tbl_departamento_id = :tbl_departamento_id,
                    tbl_municipio_id = :tbl_municipio_id,
                    tbl_comuna_id = :tbl_comuna_id,
                    tbl_barrio_id = :tbl_barrio_id,
                    fecha_nacimiento = :fecha_nacimiento,
                    habilitado = :habilitado,
                    observaciones = :observaciones,
                    senado = :senado,
                    camara = :camara,
                    tipo = :tipo,
                    tipo_persona = :tipo_persona,
                    img = :img
                WHERE id = :id
            ";

            // Agregamos el ID que falta para el WHERE
            $data[':id'] = $id;

        } else {
            // --- Lógica de INSERCIÓN ---
            $sql = "
                INSERT INTO " . $db->getTable('tbl_lideres') . " (
                    nombre,
                    apellido,
                    telefono,
                    email,
                    profesion,
                    contratista,
                    identificacion_tipo,
                    identificacion_num,
                    tbl_secretarias_id,
                    tbl_departamento_id,
                    tbl_municipio_id,
                    tbl_comuna_id,
                    tbl_barrio_id,
                    fecha_nacimiento,
                    habilitado,
                    observaciones,
                    senado,
                    camara,
                    tipo,
                    tipo_persona,
                    img,
                    tbl_usuario_id,
                    created_at
                ) VALUES (
                    :nombre,
                    :apellido,
                    :telefono,
                    :email,
                    :profesion,
                    :contratista,
                    :identificacion_tipo,
                    :identificacion_num,
                    :tbl_secretarias_id,
                    :tbl_departamento_id,
                    :tbl_municipio_id,
                    :tbl_comuna_id,
                    :tbl_barrio_id,
                    :fecha_nacimiento,
                    :habilitado,
                    :observaciones,
                    :senado,
                    :camara,
                    :tipo,
                    :tipo_persona,
                    :img,
                    :tbl_usuario_id,
                    NOW()
                )
            ";
            $data[':tbl_usuario_id'] = $tbl_usuario_id;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($data);

        $resp = [
            'output' => [
                'valid' => true
            ]
        ];

    } catch (Throwable $e) {
        // Es recomendable registrar el error en un log para debuggear más fácil
        $resp = Util::error_general('Error al guardar líder: ' . $e->getMessage());
    }

    $db->closeConect();
    return $resp;
}

  // En classes/Lideres.php

public static function getMunicipiosConLideres($rqst)
{
    $tbl_departamento_id = isset($rqst['tbl_departamento_id']) ? intval($rqst['tbl_departamento_id']) : 0;

    $db = new DbConection();
    $pdo = $db->openConect();

    try {
        $q = "SELECT tbl_municipio_id AS codigo, COUNT(*) AS total
              FROM " . $db->getTable('tbl_lideres') . "
              WHERE 1=1";
        $params = [];

        if ($tbl_departamento_id > 0) {
            $q .= " AND tbl_departamento_id = :dep";
            $params[':dep'] = $tbl_departamento_id;
        }

        // Si quieres solo habilitados, descomenta:
        // $q .= " AND habilitado = 'si'";

        $q .= " GROUP BY tbl_municipio_id";
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);

        $arr = [];
        foreach ($stmt as $row) {
            $arr[(string)$row['codigo']] = (int)$row['total'];
        }

        $resp = ['output' => ['valid' => true, 'response' => $arr]];
    } catch (Throwable $e) {
        $resp = Util::error_general('Error consultando líderes por municipio: ' . $e->getMessage());
    }

    $db->closeConect();
    return $resp;
}

public static function getByMunicipio($rqst)
{
    $tbl_municipio_id = isset($rqst['tbl_municipio_id']) ? intval($rqst['tbl_municipio_id']) : 0;

    $db = new DbConection();
    $pdo = $db->openConect();

    try {
        $q = "SELECT L.*, U.nombre AS usuario, C.municipio, C.subregion
              FROM " . $db->getTable('tbl_lideres') . " L
              LEFT JOIN " . $db->getTable('tbl_usuarios') . " U ON L.tbl_usuario_id = U.id
              LEFT JOIN " . $db->getTable('tbl_ciudades_accion_unificada') . " C ON L.tbl_municipio_id = C.id
              WHERE 1=1";

        $params = [];
        if ($tbl_municipio_id > 0) {
            $q .= " AND L.tbl_municipio_id = :mun";
            $params[':mun'] = $tbl_municipio_id;
        }

        // Opcional: solo habilitados
        // $q .= " AND L.habilitado = 'si'";

        $q .= " ORDER BY L.id DESC";
        $stmt = $pdo->prepare($q);
        $stmt->execute($params);

        $arr = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $resp = ['output' => ['valid' => true, 'response' => $arr]];
    } catch (Throwable $e) {
        $resp = Util::error_general('Error consultando líderes del municipio: ' . $e->getMessage());
    }

    $db->closeConect();
    return $resp;
}

private static function dividirNombreCompleto(string $nombreCompleto): array
{
    $nombreCompleto = trim(preg_replace('/\s+/', ' ', $nombreCompleto));
    $partes = explode(' ', $nombreCompleto);

    if (count($partes) === 1) {
        return [
            'nombre' => $partes[0],
            'apellido' => ''
        ];
    }

    $nombre = array_shift($partes);
    $apellido = implode(' ', $partes);

    return [
        'nombre' => $nombre,
        'apellido' => $apellido
    ];
}

public static function validar($rqst)
{
    $id      = isset($rqst['id']) ? intval($rqst['id']) : 0;
    $estado  = isset($rqst['estado']) ? $rqst['estado'] : '';
    $usuario = SessionData::getUserId();

    if (!$id || !in_array($estado, ['aprobado', 'rechazado'])) {
        return Util::error_general('Datos de validación inválidos');
    }

    $db = new DbConection();
    $pdo = $db->openConect();

    try {
        $q = "UPDATE " . $db->getTable('tbl_lideres') . "
              SET validacion_estado = :estado,
                  validado_por = :usuario,
                  validado_at = NOW()
              WHERE id = :id";

        $stmt = $pdo->prepare($q);
        $stmt->execute([
            ':estado'  => $estado,
            ':usuario' => $usuario,
            ':id'      => $id
        ]);

        if ($stmt->rowCount() === 0) {
            return Util::error_general('No se actualizó ningún registro');
        }

        $resp = ['output' => ['valid' => true]];

    } catch (Throwable $e) {
        $resp = Util::error_general('Error al validar líder: ' . $e->getMessage());
    }

    $db->closeConect();
    return $resp;
}
public static function importarDesdeExcel($rqst)
{
    $db  = new DbConection();
    $pdo = $db->openConect();

    try {

        if (!isset($_FILES['archivo_excel']) || empty($_FILES['archivo_excel']['tmp_name'])) {
            return Util::error_general('No se recibió el archivo Excel.');
        }

        $tmp  = $_FILES['archivo_excel']['tmp_name'];
        $name = $_FILES['archivo_excel']['name'] ?? '';

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xlsx', 'xls'])) {
            return Util::error_general('Formato de archivo inválido.');
        }

        if (!class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class)) {
            require_once __DIR__ . '/../../vendor/autoload.php';
        }

        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($tmp);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        $stmtDep = $pdo->prepare("
            SELECT codigo_departamento
            FROM " . $db->getTable('tbl_departamentos') . "
            WHERE LOWER(departamento) = LOWER(:dep)
            LIMIT 1
        ");

        $stmtMun = $pdo->prepare("
            SELECT codigo_muncipio
            FROM " . $db->getTable('tbl_ciudades_accion_unificada') . "
            WHERE LOWER(municipio) = LOWER(:mun)
              AND codigo_departamento = :dep
            LIMIT 1
        ");

        $stmtSec = $pdo->prepare("
            SELECT id
            FROM " . $db->getTable('tbl_secretarias') . "
            WHERE LOWER(secretaria) = LOWER(:sec)
            LIMIT 1
        ");

        $stmtDescentralizado = $pdo->prepare("
            SELECT id
            FROM " . $db->getTable('tbl_desentralizados_gob') . "
            WHERE nombre = :desentralizado
            LIMIT 1
        ");

        $stmtOficina = $pdo->prepare("
            SELECT id
            FROM " . $db->getTable('tbl_oficinas_gob') . "
            WHERE nombre = :nombre
            LIMIT 1
        ");

        // Empresa Amiga - buscar por nombre
        $stmtEmpresaAmiga = $pdo->prepare("
            SELECT id
            FROM " . $db->getTable('tbl_empesas') . "
            WHERE LOWER(nombre) = LOWER(:nombre)
            LIMIT 1
        ");

        // Empresa Amiga - insertar nueva
        $stmtEmpresaAmigaInsert = $pdo->prepare("
            INSERT INTO " . $db->getTable('tbl_empesas') . " (nombre)
            VALUES (:nombre)
        ");

        // Lideres Amigos - buscar por nombre
        $stmtLideresAmigos = $pdo->prepare("
            SELECT id
            FROM " . $db->getTable('tbl_lideres_amigos') . "
            WHERE LOWER(nombre) = LOWER(:nombre)
            LIMIT 1
        ");

        // Lideres Amigos - insertar nuevo
        $stmtLideresAmigosInsert = $pdo->prepare("
            INSERT INTO " . $db->getTable('tbl_lideres_amigos') . " (nombre)
            VALUES (:nombre)
        ");

        $stmtExiste = $pdo->prepare("
            SELECT id
            FROM " . $db->getTable('tbl_lideres') . "
            WHERE identificacion_num = :ident
            LIMIT 1
        ");

        // Nuevo INSERT con todas las columnas de entidades
        $stmtIns = $pdo->prepare("
            INSERT INTO " . $db->getTable('tbl_lideres') . " (
                nombre,
                apellido,
                identificacion_tipo,
                identificacion_num,
                tbl_departamento_id,
                tbl_municipio_id,
                tbl_comuna_id,
                tbl_barrio_id,
                email,
                telefono,
                tipo,
                tipo_ingreso,
                tipo_persona,
                profesion,
                habilitado,
                img,
                tbl_usuario_id,
                observaciones,
                created_at,
                fecha_nacimiento,
                tbl_secretarias_id,
                contratista,
                tbl_oficina_secretaria_id,
                tbl_oficina_id,
                tbl_hospitales,
                tbl_desentralizados,
                tbl_empresas_amigas,
                tbl_asesores,
                tbl_lideres_amigos,
                senado,
                camara,
                tbl_paises_id,
                lat,
                lng
            ) VALUES (
                :nombre,
                :apellido,
                :ident_tipo,
                :ident_num,
                :dep,
                :mun,
                0,
                0,
                :email,
                :telefono,
                'Colaborador',
                'excel',
                'Civil',
                :profesion,
                'si',
                NULL,
                :usuario,
                :obs,
                NOW(),
                :fecha,
                :sec,
                :contratista,
                :oficina_secretaria,
                :oficina,
                :hospital,
                :desentralizado,
                :empresa_amiga,
                :asesor,
                :lider_amigo,
                :senado,
                :camara,
                :paises_id,
                :lat,
                :lng
            )
        ");

        $usuarioId = (int)(SessionData::getUserId() ?? 0);

        $insertados = 0;
        $omitidos   = 0;
        $errores    = [];

        foreach ($rows as $i => $r) {

            // Saltar encabezado (asumiendo fila 1 como header)
            if ($i === 1) {
                continue;
            }

            $nombreCompleto = trim((string)($r['A'] ?? ''));
            if ($nombreCompleto === '') {
                continue;
            }

            $nombreData = self::dividirNombreCompleto($nombreCompleto);
            $nombre     = $nombreData['nombre'];
            $apellido   = $nombreData['apellido'];

            $identTipo  = strtoupper(trim((string)($r['B'] ?? 'CC')));
            $identNum   = trim((string)($r['C'] ?? ''));
            $profesion  = trim((string)($r['D'] ?? ''));
            $fecha      = trim((string)($r['E'] ?? ''));
            $secNom     = trim((string)($r['F'] ?? ''));  // Nombre de la secretaría
            $contrato   = trim((string)($r['G'] ?? ''));

            // EMAIL: permitir vacío pero NUNCA NULL
            $email = trim((string)($r['H'] ?? ''));
            $email = $email === '' ? '' : $email;

            // Normaliza teléfono
            $telefono = trim((string)($r['I'] ?? ''));
            $telefono = preg_replace('/\s+/', '', $telefono);

            $depNom   = trim((string)($r['J'] ?? ''));
            $munNom   = trim((string)($r['K'] ?? ''));

            // Nuevas columnas de entidades (L-R)
            $oficinaSecretaria = trim((string)($r['L'] ?? ''));  // Oficina Secretaría (tbl_oficinas_gob)
            $oficina           = trim((string)($r['M'] ?? ''));  // Oficina
            $hospital          = trim((string)($r['N'] ?? ''));  // Hospital
            $desentralizado    = trim((string)($r['O'] ?? ''));  // Descentralizado
            $empresaAmiga      = trim((string)($r['P'] ?? ''));  // Empresa Amiga
            $asesor            = trim((string)($r['Q'] ?? ''));  // Asesor
            $liderAmigo        = trim((string)($r['R'] ?? ''));  // Líder Amigo

            // Senado y Cámara ahora en columnas S y T
            $senado   = strtolower(trim((string)($r['S'] ?? 'no'))) === 'si' ? 'si' : 'no';
            $camara   = strtolower(trim((string)($r['T'] ?? 'no'))) === 'si' ? 'si' : 'no';
            $obs      = trim((string)($r['U'] ?? ''));

            // Campos obligatorios (email y secretaría NO son obligatorios)
            if ($identNum === '' || $telefono === '' || $depNom === '' || $munNom === '') {
                $omitidos++;
                $errores[] = [
                    'fila' => $i,
                    'nombre' => $nombreCompleto,
                    'motivo' => 'Faltan campos obligatorios'
                ];
                continue;
            }

            $stmtExiste->execute([':ident' => $identNum]);
            if ($stmtExiste->fetch()) {
                $omitidos++;
                $errores[] = [
                    'fila' => $i,
                    'nombre' => $nombreCompleto,
                    'motivo' => 'La identificación ya existe'
                ];
                continue;
            }

            $stmtDep->execute([':dep' => $depNom]);
            $dep = $stmtDep->fetch(PDO::FETCH_ASSOC);
            if (!$dep) {
                $omitidos++;
                $errores[] = [
                    'fila' => $i,
                    'nombre' => $nombreCompleto,
                    'motivo' => 'Departamento no válido'
                ];
                continue;
            }

            $stmtMun->execute([
                ':mun' => $munNom,
                ':dep' => $dep['codigo_departamento']
            ]);
            $mun = $stmtMun->fetch(PDO::FETCH_ASSOC);
            if (!$mun) {
                $omitidos++;
                $errores[] = [
                    'fila' => $i,
                    'nombre' => $nombreCompleto,
                    'motivo' => 'Municipio no válido para el departamento'
                ];
                continue;
            }

            // Secretaría es opcional - buscar por nombre
            $sec = null;
            if ($secNom !== '') {
                $stmtSec->execute([':sec' => $secNom]);
                $sec = $stmtSec->fetch(PDO::FETCH_ASSOC);
                // Si se proporcionó pero no existe, solo advertir pero continuar
                if (!$sec) {
                    $errores[] = [
                        'fila' => $i,
                        'nombre' => $nombreCompleto,
                        'motivo' => 'Secretaría no encontrada (se insertará sin secretaría)'
                    ];
                }
            }

            // Desentralizado
            $descentr = null;
            if ($desentralizado !== '') {
                $stmtDescentralizado->execute([':desentralizado' => trim($desentralizado)]);
                $descentr = $stmtDescentralizado->fetch(PDO::FETCH_ASSOC);
                // Si se proporcionó pero no existe, solo advertir pero continuar
                if (!$descentr) {
                    $errores[] = [
                        'fila' => $i,
                        'nombre' => $nombreCompleto,
                        'motivo' => 'Desentralizado no encontrado (se insertará sin desentralizado)'
                    ];
                }
            }

            $oficinaGob = null;
            if ($oficina !== '') {
                $stmtOficina->execute([':nombre' => trim($oficina)]);
                $oficinaGob = $stmtOficina->fetch(PDO::FETCH_ASSOC);
                // Si se proporcionó pero no existe, solo advertir pero continuar
                if (!$oficinaGob) {
                    $errores[] = [
                        'fila' => $i,
                        'nombre' => $nombreCompleto,
                        'motivo' => 'Oficina Gob no encontrada (se insertará sin oficina)'
                    ];
                }
            }

            // Empresa Amiga - buscar por nombre, si no existe crear
            $empresaAmigaId = null;
            if ($empresaAmiga !== '') {
                $stmtEmpresaAmiga->execute([':nombre' => trim($empresaAmiga)]);
                $empAmiga = $stmtEmpresaAmiga->fetch(PDO::FETCH_ASSOC);
                if ($empAmiga) {
                    $empresaAmigaId = $empAmiga['id'];
                } else {
                    // No existe, crear nueva empresa amiga
                    $stmtEmpresaAmigaInsert->execute([':nombre' => trim($empresaAmiga)]);
                    $empresaAmigaId = $pdo->lastInsertId();
                }
            }

            // Líderes Amigos - buscar por nombre, si no existe crear
            $liderAmigoId = null;
            if ($liderAmigo !== '') {
                $stmtLideresAmigos->execute([':nombre' => trim($liderAmigo)]);
                $liderAmig = $stmtLideresAmigos->fetch(PDO::FETCH_ASSOC);
                if ($liderAmig) {
                    $liderAmigoId = $liderAmig['id'];
                } else {
                    // No existe, crear nuevo líder amigo
                    $stmtLideresAmigosInsert->execute([':nombre' => trim($liderAmigo)]);
                    $liderAmigoId = $pdo->lastInsertId();
                }
            }

            // Ejecutar INSERT con todos los campos
            $stmtIns->execute([
                ':nombre'            => $nombre,
                ':apellido'          => $apellido,
                ':ident_tipo'        => $identTipo,
                ':ident_num'         => $identNum,
                ':dep'               => $dep['codigo_departamento'],
                ':mun'               => $mun['codigo_muncipio'],
                ':email'             => $email,
                ':telefono'          => $telefono,
                ':profesion'         => $profesion !== '' ? $profesion : null,
                ':usuario'           => $usuarioId,
                ':obs'               => $obs !== '' ? $obs : null,
                ':fecha'             => $fecha !== '' ? $fecha : null,
                ':sec'               => $sec ? $sec['id'] : null,
                ':contratista'       => $contrato !== '' ? $contrato : null,
                ':oficina_secretaria'=> $oficinaSecretaria !== '' ? (int)$oficinaSecretaria : null,
                ':oficina'           => $oficinaGob ? $oficinaGob['id'] : null,
                ':hospital'          => $hospital !== '' ? (int)$hospital : null,
                ':desentralizado'    => $descentr ? $descentr['id'] : null,
                ':empresa_amiga'     => $empresaAmigaId,
                ':asesor'            => $asesor !== '' ? (int)$asesor : null,
                ':lider_amigo'       => $liderAmigoId,
                ':senado'            => $senado,
                ':camara'            => $camara,
                ':paises_id'         => 52,
                ':lat'               => '7',
                ':lng'               => '-73'
            ]);

            $insertados++;
        }

        return [
            'output' => [
                'valid' => true,
                'response' => [
                    'insertados' => $insertados,
                    'omitidos'   => $omitidos,
                    'errores'    => $errores
                ]
            ]
        ];

    } catch (Throwable $e) {
        return Util::error_general($e->getMessage());
    } finally {
        $db->closeConect();
    }
}

/**
 * Verificar un líder (marcar como verificado o no verificado)
 */
public static function verificar($rqst)
{
    $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
    $verificado = isset($rqst['verificado']) ? trim($rqst['verificado']) : '';
    $usuario_id = intval($_SESSION['session_user']['id'] ?? 0);

    if ($id <= 0) {
        return Util::error_missing_data();
    }

    if (!in_array($verificado, ['si', 'no'])) {
        return Util::error_general('El valor de verificado debe ser "si" o "no"');
    }

    try {
        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "UPDATE " . $db->getTable('tbl_lideres') . "
              SET verificado = :verificado,
                  tbl_usuario_id_verificado = :usuario_id,
                  fecha_verificacion = NOW()
              WHERE id = :id";

        $stmt = $pdo->prepare($q);
        $stmt->execute([
            ':verificado' => $verificado,
            ':usuario_id' => $usuario_id,
            ':id' => $id
        ]);

        if ($stmt->rowCount() > 0) {
            // Obtener los datos actualizados del registro con el nombre del usuario
            $qGet = "SELECT L.verificado, L.tbl_usuario_id_verificado, L.fecha_verificacion, U.nombre AS usuario_verificador
                     FROM " . $db->getTable('tbl_lideres') . " L
                     LEFT JOIN " . $db->getTable('tbl_usuarios') . " U ON L.tbl_usuario_id_verificado = U.id
                     WHERE L.id = :id";
            $stmtGet = $pdo->prepare($qGet);
            $stmtGet->execute([':id' => $id]);
            $data = $stmtGet->fetch(PDO::FETCH_ASSOC);

            $response = [
                'output' => [
                    'valid' => true,
                    'message' => 'Verificación actualizada correctamente',
                    'data' => $data
                ]
            ];
        } else {
            $response = Util::error_general('No se encontró el registro o no hubo cambios');
        }

    } catch (Exception $e) {
        $response = Util::error_general('Error al verificar: ' . $e->getMessage());
    } finally {
        if (isset($db)) {
            $db->closeConect();
        }
    }

    return $response;
}


/**
 * Obtener conteo de colaboradores, líderes, senado y cámara por departamento
 */
public static function contarPorDepartamento()
{
    try {
        $db  = new DbConection();
        $pdo = $db->openConect();

        // Usar tbl_departamento_id como clave (NO codigo_departamento)
        // porque el SVG del mapa también usa tbl_departamento_id
        $q = "
            SELECT
                tbl_departamento_id,
                SUM(CASE WHEN tipo = 'Colaborador' THEN 1 ELSE 0 END) AS total,
                SUM(CASE WHEN tipo = 'lider' THEN 1 ELSE 0 END) AS lideres,
                SUM(CASE WHEN tipo = 'Colaborador' AND senado = 'si' THEN 1 ELSE 0 END) AS senado,
                SUM(CASE WHEN tipo = 'Colaborador' AND camara = 'si' THEN 1 ELSE 0 END) AS camara
            FROM " . $db->getTable('tbl_lideres') . "
            WHERE tbl_departamento_id IS NOT NULL
            GROUP BY tbl_departamento_id
        ";

        $stmt = $pdo->prepare($q);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $resultado = [];

        foreach ($data as $row) {
            $codigo_dep = $row['tbl_departamento_id'];

            $resultado[$codigo_dep] = [
                'total'   => (int)$row['total'],    // Colaboradores
                'lideres' => (int)$row['lideres'],  // Tipo = lider (minúscula)
                'senado'  => (int)$row['senado'],
                'camara'  => (int)$row['camara']
            ];
        }

        $response = [
            'output' => [
                'valid'    => true,
                'response' => $resultado
            ]
        ];

    } catch (Exception $e) {
        $response = Util::error_general(
            'Error al contar líderes: ' . $e->getMessage()
        );
    } finally {
        if (isset($db)) {
            $db->closeConect();
        }
    }

    return $response;
}


/**
 * Eliminar un líder
 */
public static function delete($rqst)
{
    $id = isset($rqst['id']) ? intval($rqst['id']) : 0;

    if ($id <= 0) {
        return Util::error_missing_data();
    }

    try {
        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "DELETE FROM " . $db->getTable('tbl_lideres') . " WHERE id = :id";
        $stmt = $pdo->prepare($q);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $response = ['output' => ['valid' => true, 'response' => 'Líder eliminado correctamente']];
        } else {
            $response = Util::error_general('No se encontró el registro a eliminar');
        }

    } catch (Exception $e) {
        $response = Util::error_general('Error al eliminar: ' . $e->getMessage());
    } finally {
        if (isset($db)) {
            $db->closeConect();
        }
    }

    return $response;
}
}