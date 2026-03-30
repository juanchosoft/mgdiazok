<?php

require_once __DIR__ . '/DbConection.php';

class Beneficiarios
{
    public function __construct() {}

    /**
     * Obtener el usuario autenticado
     */
    private static function getSessionUserId()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (isset($_SESSION['session_user']['id'])) {
            return (int) $_SESSION['session_user']['id'];
        }

        if (isset($_SESSION['id'])) {
            return (int) $_SESSION['id'];
        }

        if (isset($_SESSION['tbl_usuario_id'])) {
            return (int) $_SESSION['tbl_usuario_id'];
        }

        return 0;
    }

    /**
     * Consultar entregas registradas para usarlas en subir_beneficiarios.php
     */
    public static function getEntregas()
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo consultar la información',
            'response' => []
        ];

        try {
            $db = new DbConection();
            $pdo = $db->openConect();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT 
                        e.id,
                        e.tbl_requerimiento_id,
                        e.tbl_secretaria_id,
                        s.secretaria,
                        e.tbl_departamento_id,
                        d.departamento,
                        e.tbl_municipio_id,
                        c.municipio,
                        e.requerimiento,
                        e.documento_ruta,
                        e.entrega_detallada,
                        e.tbl_usuario_id,
                        u.nombre AS usuario_registro,
                        e.dtcreate
                    FROM tbl_entregas e
                    LEFT JOIN tbl_secretarias s 
                        ON e.tbl_secretaria_id = s.id
                    LEFT JOIN tbl_departamentos d 
                        ON e.tbl_departamento_id = d.codigo_departamento
                    LEFT JOIN tbl_ciudades_accion_unificada c 
                        ON e.tbl_municipio_id = c.codigo_muncipio
                    LEFT JOIN tbl_usuarios u 
                        ON e.tbl_usuario_id = u.id
                    ORDER BY e.id DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $response['valid'] = true;
            $response['message'] = 'Consulta exitosa';
            $response['response'] = $data;

        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        return ['output' => $response];
    }

    /**
     * Guardar beneficiarios por entrega
     */
    public static function saveRows($rqst, $rows)
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo guardar la información',
            'response' => null
        ];

        try {
            date_default_timezone_set('America/Bogota');

            $tbl_usuario_id       = self::getSessionUserId();
            $tbl_entrega_id       = isset($rqst['tbl_entrega_id']) ? (int)$rqst['tbl_entrega_id'] : 0;
            $tbl_requerimiento_id = isset($rqst['tbl_requerimiento_id']) ? (int)$rqst['tbl_requerimiento_id'] : 0;
            $tbl_secretaria_id    = isset($rqst['tbl_secretaria_id']) ? (int)$rqst['tbl_secretaria_id'] : 0;
            $tbl_departamento_id  = isset($rqst['tbl_departamento_id']) ? trim($rqst['tbl_departamento_id']) : '';
            $tbl_municipio_id     = isset($rqst['tbl_municipio_id']) ? trim($rqst['tbl_municipio_id']) : '';

            if ($tbl_usuario_id <= 0) {
                throw new Exception('No se encontró el usuario de sesión.');
            }

            if ($tbl_entrega_id <= 0) {
                throw new Exception('Debe seleccionar una entrega válida.');
            }

            if ($tbl_requerimiento_id <= 0) {
                throw new Exception('Debe existir un requerimiento asociado.');
            }

            if ($tbl_secretaria_id <= 0) {
                throw new Exception('Debe existir una secretaría asociada.');
            }

            if ($tbl_departamento_id === '') {
                throw new Exception('Debe existir un departamento asociado.');
            }

            if ($tbl_municipio_id === '') {
                throw new Exception('Debe existir un municipio asociado.');
            }

            if (!is_array($rows) || count($rows) === 0) {
                throw new Exception('No hay filas válidas para guardar.');
            }

            $db = new DbConection();
            $pdo = $db->openConect();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $ccVistas   = [];
            $insertados = 0;
            $omitidos   = [];

            $pdo->beginTransaction();

            $sqlCheck = "SELECT id
                         FROM tbl_beneficiarios_requerimiento
                         WHERE tbl_entrega_id = :tbl_entrega_id
                           AND cc = :cc
                         LIMIT 1";
            $stmtCheck = $pdo->prepare($sqlCheck);

            $sqlCheckSecretariaById   = "SELECT id FROM tbl_secretarias WHERE id = :id LIMIT 1";
            $stmtCheckSecretariaById  = $pdo->prepare($sqlCheckSecretariaById);

            $sqlCheckSecretariaByName = "SELECT id FROM tbl_secretarias WHERE LOWER(secretaria) = LOWER(:nombre) LIMIT 1";
            $stmtCheckSecretariaByName = $pdo->prepare($sqlCheckSecretariaByName);

            $sqlCheckMunicipio = "SELECT municipio FROM tbl_ciudades_accion_unificada WHERE LOWER(municipio) = LOWER(:municipio) LIMIT 1";
            $stmtCheckMunicipio = $pdo->prepare($sqlCheckMunicipio);

            $tiposDocumentoValidos = ['CC', 'CE', 'TI'];

            $sqlInsert = "INSERT INTO tbl_beneficiarios_requerimiento (
                            tbl_entrega_id,
                            tbl_requerimiento_id,
                            tbl_secretaria_id,
                            tbl_departamento_id,
                            tbl_municipio_id,
                            cc,
                            nombre,
                            celular,
                            fecha_nacimiento,
                            fecha_recibido,
                            secretaria_beneficiario_id,
                            tipo_documento,
                            programa,
                            tipo_beneficio,
                            correo,
                            municipio,
                            tbl_usuario_id,
                            dtcreate
                          ) VALUES (
                            :tbl_entrega_id,
                            :tbl_requerimiento_id,
                            :tbl_secretaria_id,
                            :tbl_departamento_id,
                            :tbl_municipio_id,
                            :cc,
                            :nombre,
                            :celular,
                            :fecha_nacimiento,
                            :fecha_recibido,
                            :secretaria_beneficiario_id,
                            :tipo_documento,
                            :programa,
                            :tipo_beneficio,
                            :correo,
                            :municipio,
                            :tbl_usuario_id,
                            :dtcreate
                          )";

            $stmtInsert = $pdo->prepare($sqlInsert);

            foreach ($rows as $index => $row) {
                $fila = $index + 2;

                $cc                        = preg_replace('/[^0-9]/', '', (string)($row['cc'] ?? ''));
                $nombre                    = trim((string)($row['nombre'] ?? ''));
                $celular                   = preg_replace('/[^0-9]/', '', (string)($row['celular'] ?? ''));
                $fecha_nacimiento          = trim((string)($row['fecha_nacimiento'] ?? ''));
                $fecha_recibido            = trim((string)($row['fecha_recibido'] ?? ''));
                $secretaria_beneficiario_id = 0;
                $tipo_documento            = strtoupper(trim((string)($row['tipo_documento'] ?? '')));
                $programa                  = trim((string)($row['programa'] ?? ''));
                $tipo_beneficio            = trim((string)($row['tipo_beneficio'] ?? ''));
                $correo                    = trim((string)($row['correo'] ?? ''));
                $municipio                 = trim((string)($row['municipio'] ?? ''));

                if ($cc === '') {
                    throw new Exception('La fila ' . $fila . ' no tiene cédula.');
                }

                if ($nombre === '') {
                    throw new Exception('La fila ' . $fila . ' no tiene nombre.');
                }

                $secretariaRaw = trim((string)($row['secretaria'] ?? ''));
                if ($secretariaRaw === '') {
                    throw new Exception('La fila ' . $fila . ' no tiene secretaria.');
                }

                if (is_numeric($secretariaRaw)) {
                    $stmtCheckSecretariaById->execute([':id' => (int)$secretariaRaw]);
                    $secRow = $stmtCheckSecretariaById->fetch(PDO::FETCH_ASSOC);
                    if (!$secRow) {
                        throw new Exception('La fila ' . $fila . ': el ID de secretaria ' . $secretariaRaw . ' no existe en la base de datos.');
                    }
                    $secretaria_beneficiario_id = (int)$secretariaRaw;
                } else {
                    $stmtCheckSecretariaByName->execute([':nombre' => $secretariaRaw]);
                    $secRow = $stmtCheckSecretariaByName->fetch(PDO::FETCH_ASSOC);
                    if (!$secRow) {
                        throw new Exception('La fila ' . $fila . ': la secretaria "' . $secretariaRaw . '" no existe en la base de datos.');
                    }
                    $secretaria_beneficiario_id = (int)$secRow['id'];
                }

                if ($tipo_documento === '') {
                    throw new Exception('La fila ' . $fila . ' no tiene tipo de documento.');
                }

                if (!in_array($tipo_documento, $tiposDocumentoValidos, true)) {
                    throw new Exception('La fila ' . $fila . ': el tipo de documento "' . $tipo_documento . '" no es válido. Use CC, CE o TI.');
                }

                if ($municipio !== '') {
                    $stmtCheckMunicipio->execute([':municipio' => $municipio]);
                    $municipioRow = $stmtCheckMunicipio->fetch(PDO::FETCH_ASSOC);
                    if (!$municipioRow) {
                        throw new Exception('La fila ' . $fila . ': el municipio "' . $municipio . '" no existe en la base de datos.');
                    }
                    $municipio = $municipioRow['municipio'];
                }

                if (isset($ccVistas[$cc])) {
                    $omitidos[] = ['fila' => $fila, 'cc' => $cc, 'nombre' => $nombre, 'motivo' => 'Cédula repetida en el archivo'];
                    continue;
                }
                $ccVistas[$cc] = true;

                $stmtCheck->execute([
                    ':tbl_entrega_id' => $tbl_entrega_id,
                    ':cc'             => $cc
                ]);

                if ($stmtCheck->fetch(PDO::FETCH_ASSOC)) {
                    $omitidos[] = ['fila' => $fila, 'cc' => $cc, 'nombre' => $nombre, 'motivo' => 'Ya existe en esta entrega'];
                    continue;
                }

                $stmtInsert->execute([
                    ':tbl_entrega_id'            => $tbl_entrega_id,
                    ':tbl_requerimiento_id'      => $tbl_requerimiento_id,
                    ':tbl_secretaria_id'         => $tbl_secretaria_id,
                    ':tbl_departamento_id'       => $tbl_departamento_id,
                    ':tbl_municipio_id'          => $tbl_municipio_id,
                    ':cc'                        => $cc,
                    ':nombre'                    => $nombre,
                    ':celular'                   => ($celular !== '') ? $celular : null,
                    ':fecha_nacimiento'          => self::normalizeDate($fecha_nacimiento),
                    ':fecha_recibido'            => self::normalizeDate($fecha_recibido),
                    ':secretaria_beneficiario_id' => $secretaria_beneficiario_id,
                    ':tipo_documento'            => $tipo_documento,
                    ':programa'                  => ($programa !== '') ? $programa : null,
                    ':tipo_beneficio'            => ($tipo_beneficio !== '') ? $tipo_beneficio : null,
                    ':correo'                    => ($correo !== '') ? $correo : null,
                    ':municipio'                 => ($municipio !== '') ? $municipio : null,
                    ':tbl_usuario_id'            => $tbl_usuario_id,
                    ':dtcreate'                  => date('Y-m-d H:i:s')
                ]);

                $insertados++;
            }

            $pdo->commit();

            $response['valid']   = true;
            $response['message'] = 'Proceso completado.';
            $response['response'] = [
                'insertados' => $insertados,
                'omitidos'   => $omitidos
            ];

        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $response['message'] = $e->getMessage();
        }

        return ['output' => $response];
    }

    /**
     * Consultar beneficiarios por entrega
     */
    public static function getAllByEntrega($rqst)
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo consultar la información',
            'response' => []
        ];

        try {
            $tbl_entrega_id = isset($rqst['tbl_entrega_id']) ? (int)$rqst['tbl_entrega_id'] : 0;

            if ($tbl_entrega_id <= 0) {
                throw new Exception('Debe seleccionar una entrega.');
            }

            $db = new DbConection();
            $pdo = $db->openConect();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "SELECT 
                        b.id,
                        b.tbl_entrega_id,
                        b.tbl_requerimiento_id,
                        b.cc,
                        b.nombre,
                        b.celular,
                        b.fecha_nacimiento,
                        b.lugar_recibido,
                        b.fecha_recibido,
                        b.dtcreate
                    FROM tbl_beneficiarios_requerimiento b
                    WHERE b.tbl_entrega_id = :tbl_entrega_id
                    ORDER BY b.id DESC";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tbl_entrega_id' => $tbl_entrega_id
            ]);

            $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $response['valid'] = true;
            $response['message'] = 'Consulta exitosa';
            $response['response'] = $data;

        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        return ['output' => $response];
    }

    /**
     * Normalizar fechas
     */
    private static function normalizeDate($date)
    {
        if ($date === null || trim((string)$date) === '') {
            return null;
        }

        $date = trim((string)$date);

        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $date;
        }

        if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $date)) {
            $parts = explode('/', $date);
            return $parts[2] . '-' . $parts[1] . '-' . $parts[0];
        }

        $timestamp = strtotime($date);
        if ($timestamp !== false) {
            return date('Y-m-d', $timestamp);
        }

        return null;
    }
}