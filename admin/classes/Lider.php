<?php
/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Lideres
{
    public function __construct() {}

    /**
     * Listado de líderes con filtros opcionales:
     *  - id (int)
     *  - tipo (string)
     *  - tbl_municipio_id (int|string)
     *  - habilitado ('si'|'no')
     *  - q (string búsqueda en nombre, apellido, email, teléfono)
     *  - verificado ('si'|'no'|''=todos)
     *  - order ('L.created_at DESC, L.id DESC' por defecto)
     *  - limit, offset
     */
    public static function getAll($rqst)
    {
        // ✅ Normaliza: si llega null o no-array, no revienta
        if (!is_array($rqst)) { $rqst = []; }

        $id         = isset($rqst['id']) ? (int)$rqst['id'] : 0;
        $tipo       = isset($rqst['tipo']) ? trim((string)$rqst['tipo']) : '';
        $mun        = isset($rqst['tbl_municipio_id']) ? trim((string)$rqst['tbl_municipio_id']) : '';
        $habilitado = isset($rqst['habilitado']) ? trim((string)$rqst['habilitado']) : '';
        $q          = isset($rqst['q']) ? trim((string)$rqst['q']) : '';

        // ✅ Filtro verificados (si | no | ''=todos)
        $verificado = isset($rqst['verificado']) ? trim((string)$rqst['verificado']) : ''; // 'si', 'no', ''

        // ✅ Orden seguro (whitelist) para evitar inyección por ORDER BY
        $orderReq = isset($rqst['order']) ? trim((string)$rqst['order']) : '';
        $allowedOrder = [
            'L.created_at DESC, L.id DESC',
            'L.created_at ASC, L.id ASC',
            'L.id DESC',
            'L.id ASC',
            'L.nombre ASC',
            'L.nombre DESC',
            'L.apellido ASC',
            'L.apellido DESC',
        ];
        $order = in_array($orderReq, $allowedOrder, true) ? $orderReq : 'L.created_at DESC, L.id DESC';

        $limit  = isset($rqst['limit']) ? max(0, (int)$rqst['limit']) : 0;
        $offset = isset($rqst['offset']) ? max(0, (int)$rqst['offset']) : 0;

        try {
            $db  = new DbConection();
            $pdo = $db->openConect();

            $table       = $db->getTable('tbl_lideres');
            $tblUsuarios = $db->getTable('tbl_usuarios');
            $tblCiudades = $db->getTable('tbl_ciudades_accion_unificada');

            $where  = ["1=1"];
            $params = [];

            if ($id > 0) {
                $where[] = "L.id = :id";
                $params[':id'] = $id;
            }
            if ($tipo !== '') {
                $where[] = "L.tipo = :tipo";
                $params[':tipo'] = $tipo;
            }
            if ($mun !== '') {
                $where[] = "L.tbl_municipio_id = :mun";
                $params[':mun'] = $mun;
            }
            if ($habilitado !== '') {
                $where[] = "L.habilitado = :habilitado";
                $params[':habilitado'] = $habilitado;
            }
            if ($q !== '') {
                $where[] = "(L.nombre LIKE :q OR L.apellido LIKE :q OR L.email LIKE :q OR L.telefono LIKE :q)";
                $params[':q'] = "%{$q}%";
            }

            // ✅ Filtro verificado (solo si viene 'si' o 'no')
            if ($verificado === 'si' || $verificado === 'no') {
                $where[] = "L.verificado = :verificado";
                $params[':verificado'] = $verificado;
            }

            $sql = "
                SELECT
                    L.*,
                    UC.nombre AS usuario_creador,
                    UV.nombre AS usuario_verificador,
                    C.subregion,
                    C.municipio
                FROM {$table} L
                LEFT JOIN {$tblUsuarios} UC
                    ON L.tbl_usuario_id = UC.id
                LEFT JOIN {$tblUsuarios} UV
                    ON L.tbl_usuario_id_verificado = UV.id
                LEFT JOIN {$tblCiudades} C
                    ON L.tbl_municipio_id = C.codigo_muncipio
                WHERE " . implode(' AND ', $where) . "
                ORDER BY {$order}
            ";

            if ($limit > 0) {
                $sql .= " LIMIT :_limit";
                $params[':_limit'] = $limit;

                if ($offset > 0) {
                    $sql .= " OFFSET :_offset";
                    $params[':_offset'] = $offset;
                }
            }

            $stmt = $pdo->prepare($sql);

            foreach ($params as $k => $v) {
                if ($k === ':_limit' || $k === ':_offset' || $k === ':id') {
                    $stmt->bindValue($k, (int)$v, PDO::PARAM_INT);
                } else {
                    $stmt->bindValue($k, $v);
                }
            }

            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $data
                ? ['output' => ['valid' => true, 'response' => $data]]
                : Util::error_no_result();

        } catch (Throwable $e) {
            return Util::error_general('Error al obtener líderes: ' . $e->getMessage());
        } finally {
            if (isset($db)) {
                $db->closeConect();
            }
        }
    }

    /**
     * Atajo para traer líderes por municipio
     *  - requiere tbl_municipio_id
     */
    public static function getByMunicipio($rqst)
    {
        if (!is_array($rqst)) { $rqst = []; }

        if (empty($rqst['tbl_municipio_id'])) {
            return Util::error_missing_data();
        }
        return self::getAll($rqst);
    }

    /**
     * Valida si ya existe una identificación
     */
    public static function available($rqst)
    {
        if (!is_array($rqst)) { $rqst = []; }

        $identificacion_num = isset($rqst['identificacion_num']) ? trim((string)$rqst['identificacion_num']) : '';
        if ($identificacion_num === '') {
            return Util::error_missing_data();
        }

        try {
            $db  = new DbConection();
            $pdo = $db->openConect();

            $q = "SELECT 1
                  FROM " . $db->getTable('tbl_lideres') . "
                  WHERE identificacion_num = :identificacion_num
                  LIMIT 1";
            $stmt = $pdo->prepare($q);
            $stmt->bindValue(':identificacion_num', $identificacion_num);
            $stmt->execute();

            $exists = $stmt->fetchColumn() ? true : false;

            $response = $exists
                ? Util::error_general('El Líder ingresado ya existe en nuestro sistema')
                : ['output' => ['valid' => true, 'response' => 'available']];

        } catch (Throwable $e) {
            $response = Util::error_general('Error en validación: ' . $e->getMessage());
        } finally {
            if (isset($db)) $db->closeConect();
        }

        return $response;
    }

    /**
     * Inserta/actualiza un líder
     */
    public static function save($rqst)
    {
        if (!is_array($rqst)) { $rqst = []; }

        $id                  = isset($rqst['id']) ? (int)$rqst['id'] : 0;
        $tbl_departamento_id = isset($rqst['tbl_departamento_id']) ? (int)$rqst['tbl_departamento_id'] : 0;
        $tbl_municipio_id    = isset($rqst['tbl_municipio_id']) ? trim((string)$rqst['tbl_municipio_id']) : '';
        $tbl_comuna_id       = !empty($rqst['tbl_comuna_id']) ? (int)$rqst['tbl_comuna_id'] : 0;
        $tbl_barrio_id       = !empty($rqst['tbl_barrio_id']) ? (int)$rqst['tbl_barrio_id'] : 0;
        $tbl_secretarias_id  = isset($rqst['tbl_secretarias_id']) ? (int)$rqst['tbl_secretarias_id'] : 0;

        $nombre              = isset($rqst['nombre']) ? trim((string)$rqst['nombre']) : '';
        $apellido            = ''; // (se mantiene tal como lo tienes)
        $fecha_nacimiento    = (isset($rqst['fecha_nacimiento']) && $rqst['fecha_nacimiento'] !== '') ? $rqst['fecha_nacimiento'] : null;
        $identificacion_tipo = isset($rqst['identificacion_tipo']) ? trim((string)$rqst['identificacion_tipo']) : '';
        $identificacion_num  = isset($rqst['identificacion_num']) ? trim((string)$rqst['identificacion_num']) : '';

        $tipo_persona        = isset($rqst['tipo_persona']) ? trim((string)$rqst['tipo_persona']) : 'Civil';
        $tipo                = isset($rqst['tipo']) ? trim((string)$rqst['tipo']) : 'Líder';
        $profesion           = isset($rqst['profesion']) ? trim((string)$rqst['profesion']) : '';
        $telefono            = isset($rqst['telefono']) ? trim((string)$rqst['telefono']) : '';
        $email               = isset($rqst['email']) ? trim((string)$rqst['email']) : '';
        $habilitado          = isset($rqst['habilitado']) ? trim((string)$rqst['habilitado']) : '';
        $observaciones       = isset($rqst['observaciones']) ? trim((string)$rqst['observaciones']) : '';
        $contratista         = isset($rqst['contratista']) ? trim((string)$rqst['contratista']) : '';
        $senado              = isset($rqst['senado']) ? trim((string)$rqst['senado']) : 'no';
        $camara              = isset($rqst['camara']) ? trim((string)$rqst['camara']) : 'no';

        $tbl_usuario_id      = (int)($_SESSION['session_user']['id'] ?? 0);
        $img                 = isset($_SESSION['file']['nombrearchivo']) ? (string)$_SESSION['file']['nombrearchivo'] : '';

        if ($nombre === '' || $identificacion_num === '') {
            return Util::error_missing_data();
        }

        try {
            $db  = new DbConection();
            $pdo = $db->openConect();

            if ($id > 0) {
                $qCheck = "SELECT id FROM " . $db->getTable('tbl_lideres') . " WHERE id = :id";
                $st0 = $pdo->prepare($qCheck);
                $st0->bindValue(':id', $id, PDO::PARAM_INT);
                $st0->execute();

                if (!$st0->fetch(PDO::FETCH_ASSOC)) {
                    return Util::error_general('El registro no existe');
                }

                $table = $db->getTable('tbl_lideres');

                $arrfieldscomma = [
                    'nombre'              => $nombre,
                    'apellido'            => $apellido,
                    'fecha_nacimiento'    => $fecha_nacimiento,
                    'identificacion_tipo' => $identificacion_tipo,
                    'identificacion_num'  => $identificacion_num,
                    'tipo_persona'        => $tipo_persona,
                    'tipo'                => $tipo,
                    'profesion'           => $profesion,
                    'telefono'            => $telefono,
                    'email'               => $email,
                    'observaciones'       => $observaciones,
                    'contratista'         => $contratista,
                    'senado'              => $senado,
                    'camara'              => $camara,
                    'tbl_departamento_id' => $tbl_departamento_id,
                    'tbl_municipio_id'    => $tbl_municipio_id,
                    'tbl_comuna_id'       => $tbl_comuna_id,
                    'tbl_barrio_id'       => $tbl_barrio_id,
                    'tbl_secretarias_id'  => $tbl_secretarias_id,
                    'habilitado'          => $habilitado
                ];

                if ($img !== '') {
                    $arrfieldscomma['img'] = $img;
                }

                $arrfieldsnocomma = [
                    'update_at' => Util::date_now_server()
                ];

                $qUpdate = Util::make_query_update($table, "id = '{$id}'", $arrfieldscomma, $arrfieldsnocomma);

                if (!$pdo->query($qUpdate)) {
                    return Util::error_general('Error actualizando los datos');
                }

                $arrjson = [
                    'output' => [
                        'valid' => true,
                        'id'    => $id
                    ]
                ];

            } else {
                $q = "INSERT INTO " . $db->getTable('tbl_lideres') . "
                (
                    created_at,
                    nombre,
                    apellido,
                    fecha_nacimiento,
                    identificacion_tipo,
                    identificacion_num,
                    profesion,
                    tipo_persona,
                    tipo,
                    email,
                    observaciones,
                    contratista,
                    senado,
                    camara,
                    telefono,
                    img,
                    tbl_departamento_id,
                    tbl_municipio_id,
                    tbl_comuna_id,
                    tbl_barrio_id,
                    tbl_secretarias_id,
                    habilitado,
                    tbl_usuario_id
                )
                VALUES
                (
                    :created_at,
                    :nombre,
                    :apellido,
                    :fecha_nacimiento,
                    :identificacion_tipo,
                    :identificacion_num,
                    :profesion,
                    :tipo_persona,
                    :tipo,
                    :email,
                    :observaciones,
                    :contratista,
                    :senado,
                    :camara,
                    :telefono,
                    :img,
                    :tbl_departamento_id,
                    :tbl_municipio_id,
                    :tbl_comuna_id,
                    :tbl_barrio_id,
                    :tbl_secretarias_id,
                    :habilitado,
                    :tbl_usuario_id
                )";

                $stmt = $pdo->prepare($q);
                $ok = $stmt->execute([
                    ':created_at'          => Util::date_now_server(),
                    ':nombre'              => $nombre,
                    ':apellido'            => $apellido,
                    ':fecha_nacimiento'    => $fecha_nacimiento,
                    ':identificacion_tipo' => $identificacion_tipo,
                    ':identificacion_num'  => $identificacion_num,
                    ':profesion'           => $profesion,
                    ':tipo_persona'        => $tipo_persona,
                    ':tipo'                => $tipo,
                    ':email'               => $email,
                    ':observaciones'       => $observaciones,
                    ':contratista'         => $contratista,
                    ':senado'              => $senado,
                    ':camara'              => $camara,
                    ':telefono'            => $telefono,
                    ':img'                 => $img,
                    ':tbl_departamento_id' => $tbl_departamento_id,
                    ':tbl_municipio_id'    => $tbl_municipio_id,
                    ':tbl_comuna_id'       => $tbl_comuna_id,
                    ':tbl_barrio_id'       => $tbl_barrio_id,
                    ':tbl_secretarias_id'  => $tbl_secretarias_id,
                    ':habilitado'          => $habilitado,
                    ':tbl_usuario_id'      => $tbl_usuario_id
                ]);

                if (!$ok) {
                    return Util::error_general('Error insertando los datos');
                }

                $arrjson = [
                    'output' => [
                        'valid'    => true,
                        'response' => $pdo->lastInsertId()
                    ]
                ];
            }

        } catch (Throwable $e) {
            $arrjson = Util::error_general($e->getMessage());
        } finally {
            if (isset($db)) {
                $db->closeConect();
            }
        }

        return $arrjson;
    }

    /**
     * Valida o rechaza un líder
     */
    public static function validar($rqst)
    {
        if (!is_array($rqst)) { $rqst = []; }

        $id      = isset($rqst['id']) ? (int)$rqst['id'] : 0;
        $estado  = isset($rqst['estado']) ? (string)$rqst['estado'] : '';
        $usuario = SessionData::getUserId();

        if (!$id || !in_array($estado, ['aprobado', 'rechazado'], true)) {
            return Util::error_general('Datos de validación inválidos');
        }

        $db  = new DbConection();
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

    /**
     * Importar líderes desde Excel
     */
    public static function importarDesdeExcel($rqst)
    {
        include_once __DIR__ . '/Lideres.php';
        return Lideres::importarDesdeExcel($rqst);
    }

    public static function updatePuestoVotacion($rqst)
    {
        if (!is_array($rqst)) { $rqst = []; }

        $id = isset($rqst['id']) ? (int)$rqst['id'] : 0;

        if ($id <= 0) {
            return Util::error_no_result();
        }

        // ✅ Normaliza para no reventar por undefined index
        $nuip            = isset($rqst['nuip']) ? (string)$rqst['nuip'] : '';
        $departamento    = isset($rqst['departamento']) ? (string)$rqst['departamento'] : '';
        $municipioPuesto = isset($rqst['municipio_puesto']) ? (string)$rqst['municipio_puesto'] : '';
        $puestoVotacion  = isset($rqst['puesto_votacion']) ? (string)$rqst['puesto_votacion'] : '';
        $direccionPuesto = isset($rqst['direccion_puesto']) ? (string)$rqst['direccion_puesto'] : '';
        $mesa            = isset($rqst['mesa']) ? (string)$rqst['mesa'] : '';

        $db  = new DbConection();
        $pdo = $db->openConect();

        try {
            $table = $db->getTable('tbl_lideres');

            $sql = "UPDATE {$table}
                    SET nuip = :nuip,
                        departamento = :departamento,
                        municipio_puesto = :municipio_puesto,
                        puesto_votacion = :puesto_votacion,
                        direccion_puesto = :direccion_puesto,
                        mesa = :mesa,
                        puesto_updated_at = NOW()
                    WHERE id = :id
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':nuip', $nuip, PDO::PARAM_STR);
            $stmt->bindValue(':departamento', $departamento, PDO::PARAM_STR);
            $stmt->bindValue(':municipio_puesto', $municipioPuesto, PDO::PARAM_STR);
            $stmt->bindValue(':puesto_votacion', $puestoVotacion, PDO::PARAM_STR);
            $stmt->bindValue(':direccion_puesto', $direccionPuesto, PDO::PARAM_STR);
            $stmt->bindValue(':mesa', $mesa, PDO::PARAM_STR);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);

            $ok = $stmt->execute();

            $db->closeConect();

            return [
                'output' => [
                    'valid' => (bool)$ok,
                    'response' => ['id' => $id]
                ]
            ];

        } catch (PDOException $e) {
            $db->closeConect();
            error_log('Lideres::updatePuestoVotacion ERROR: ' . $e->getMessage());
            return [
                'output' => [
                    'valid' => false,
                    'message' => 'Error al actualizar puesto de votación'
                ]
            ];
        }
    }
}
