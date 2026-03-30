<?php

require_once __DIR__ . '/DbConection.php';

class Requerimiento
{
    public function __construct() {}

    /**
     * Obtiene el ID del usuario autenticado desde la sesión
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
     * Guardar o actualizar requerimiento
     */
    public static function save($rqst, $files = [])
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo guardar la información',
            'response' => null
        ];

        try {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            date_default_timezone_set('America/Bogota');

            $db  = new DbConection();
            $pdo = $db->openConect();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $id                  = isset($rqst['id']) ? (int)$rqst['id'] : 0;
            $tbl_secretaria_id   = isset($rqst['partido']) ? (int)$rqst['partido'] : 0;
            $tbl_departamento_id = isset($rqst['tbl_departamento_id']) ? trim($rqst['tbl_departamento_id']) : '';
            $tbl_municipio_id    = isset($rqst['tbl_municipio_id']) ? trim($rqst['tbl_municipio_id']) : '';
            $requerimiento       = isset($rqst['requerimiento']) ? trim($rqst['requerimiento']) : '';
            $cantidad            = isset($rqst['cantidad']) ? (int)preg_replace('/[^0-9]/', '', $rqst['cantidad']) : 0;
            $beneficiados        = isset($rqst['beneficiados']) ? trim($rqst['beneficiados']) : '';
            $observaciones       = isset($rqst['observaciones']) ? trim($rqst['observaciones']) : '';
            $tbl_usuario_id      = self::getSessionUserId();

            if ($tbl_secretaria_id <= 0) {
                throw new Exception('Debe seleccionar la secretaría.');
            }

            if ($tbl_departamento_id === '') {
                throw new Exception('Debe seleccionar el departamento.');
            }

            if ($tbl_municipio_id === '') {
                throw new Exception('Debe seleccionar el municipio.');
            }

            if ($requerimiento === '') {
                throw new Exception('El requerimiento es obligatorio.');
            }

            if ($cantidad <= 0) {
                throw new Exception('La cantidad debe ser mayor a cero.');
            }

            if ($tbl_usuario_id <= 0) {
                throw new Exception('No se encontró el usuario de sesión.');
            }

            $documentoData = [
                'documento_nombre_original' => null,
                'documento_ruta'            => null,
                'documento_extension'       => null,
                'documento_peso'            => null
            ];

            if (isset($files['documento']) && !empty($files['documento']['name'])) {
                $documentoData = self::uploadDocumento($files['documento']);
            }

            if ($id > 0) {
                $sqlOld = "SELECT 
                                documento_ruta,
                                documento_nombre_original,
                                documento_extension,
                                documento_peso
                           FROM tbl_requerimiento
                           WHERE id = :id
                           LIMIT 1";

                $stOld = $pdo->prepare($sqlOld);
                $stOld->execute([':id' => $id]);
                $old = $stOld->fetch(PDO::FETCH_ASSOC);

                if (empty($documentoData['documento_ruta']) && $old) {
                    $documentoData = [
                        'documento_nombre_original' => $old['documento_nombre_original'],
                        'documento_ruta'            => $old['documento_ruta'],
                        'documento_extension'       => $old['documento_extension'],
                        'documento_peso'            => $old['documento_peso']
                    ];
                }

                $sql = "UPDATE tbl_requerimiento SET
                            tbl_secretaria_id         = :tbl_secretaria_id,
                            tbl_departamento_id       = :tbl_departamento_id,
                            tbl_municipio_id          = :tbl_municipio_id,
                            requerimiento             = :requerimiento,
                            cantidad                  = :cantidad,
                            beneficiados              = :beneficiados,
                            observaciones             = :observaciones,
                            documento_nombre_original = :documento_nombre_original,
                            documento_ruta            = :documento_ruta,
                            documento_extension       = :documento_extension,
                            documento_peso            = :documento_peso,
                            dtupdate                  = :dtupdate
                        WHERE id = :id";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':tbl_secretaria_id'         => $tbl_secretaria_id,
                    ':tbl_departamento_id'       => $tbl_departamento_id,
                    ':tbl_municipio_id'          => $tbl_municipio_id,
                    ':requerimiento'             => $requerimiento,
                    ':cantidad'                  => $cantidad,
                    ':beneficiados'              => $beneficiados,
                    ':observaciones'             => $observaciones,
                    ':documento_nombre_original' => $documentoData['documento_nombre_original'],
                    ':documento_ruta'            => $documentoData['documento_ruta'],
                    ':documento_extension'       => $documentoData['documento_extension'],
                    ':documento_peso'            => $documentoData['documento_peso'],
                    ':dtupdate'                  => date('Y-m-d H:i:s'),
                    ':id'                        => $id
                ]);

                $response['valid'] = true;
                $response['message'] = 'Requerimiento actualizado correctamente';
                $response['response'] = ['id' => $id];
            } else {
                $sql = "INSERT INTO tbl_requerimiento (
                            tbl_secretaria_id,
                            tbl_departamento_id,
                            tbl_municipio_id,
                            requerimiento,
                            cantidad,
                            beneficiados,
                            observaciones,
                            documento_nombre_original,
                            documento_ruta,
                            documento_extension,
                            documento_peso,
                            tbl_usuario_id,
                            estado,
                            estado_proceso,
                            tbl_usuario_proceso_id,
                            fecha_proceso,
                            dtcreate
                        ) VALUES (
                            :tbl_secretaria_id,
                            :tbl_departamento_id,
                            :tbl_municipio_id,
                            :requerimiento,
                            :cantidad,
                            :beneficiados,
                            :observaciones,
                            :documento_nombre_original,
                            :documento_ruta,
                            :documento_extension,
                            :documento_peso,
                            :tbl_usuario_id,
                            1,
                            :estado_proceso,
                            :tbl_usuario_proceso_id,
                            :fecha_proceso,
                            :dtcreate
                        )";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':tbl_secretaria_id'         => $tbl_secretaria_id,
                    ':tbl_departamento_id'       => $tbl_departamento_id,
                    ':tbl_municipio_id'          => $tbl_municipio_id,
                    ':requerimiento'             => $requerimiento,
                    ':cantidad'                  => $cantidad,
                    ':beneficiados'              => $beneficiados,
                    ':observaciones'             => $observaciones,
                    ':documento_nombre_original' => $documentoData['documento_nombre_original'],
                    ':documento_ruta'            => $documentoData['documento_ruta'],
                    ':documento_extension'       => $documentoData['documento_extension'],
                    ':documento_peso'            => $documentoData['documento_peso'],
                    ':tbl_usuario_id'            => $tbl_usuario_id,
                    ':estado_proceso'            => 'pendiente',
                    ':tbl_usuario_proceso_id'    => null,
                    ':fecha_proceso'             => null,
                    ':dtcreate'                  => date('Y-m-d H:i:s')
                ]);

                $newId = $pdo->lastInsertId();

                $response['valid'] = true;
                $response['message'] = 'Requerimiento guardado correctamente';
                $response['response'] = ['id' => $newId];
            }
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        return ['output' => $response];
    }

    /**
     * Consultar todos los requerimientos o uno por ID
     */
    public static function getAll($rqst = null)
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo consultar la información',
            'response' => []
        ];

        try {
            $db  = new DbConection();
            $pdo = $db->openConect();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $id = isset($rqst['id']) ? (int)$rqst['id'] : 0;

            $sql = "SELECT 
                        r.id,
                        r.tbl_secretaria_id,
                        s.secretaria,
                        r.tbl_departamento_id,
                        d.departamento,
                        r.tbl_municipio_id,
                        m.municipio,
                        r.requerimiento,
                        r.cantidad,
                        r.beneficiados,
                        r.observaciones,
                        r.documento_nombre_original,
                        r.documento_ruta,
                        r.documento_extension,
                        r.documento_peso,
                        r.tbl_usuario_id,
                        r.estado,
                        r.estado_proceso,
                        r.tbl_usuario_proceso_id,
                        r.fecha_proceso,
                        r.dtcreate,
                        r.dtupdate,
                        u.nombre AS usuario_proceso
                    FROM tbl_requerimiento r
                    LEFT JOIN tbl_secretarias s 
                        ON r.tbl_secretaria_id = s.id
                    LEFT JOIN tbl_departamentos d 
                        ON r.tbl_departamento_id = d.codigo_departamento
                    LEFT JOIN tbl_ciudades_accion_unificada m 
                        ON r.tbl_municipio_id = m.codigo_muncipio
                    LEFT JOIN tbl_usuarios u
                        ON r.tbl_usuario_proceso_id = u.id
                    WHERE 1 = 1";

            if ($id > 0) {
                $sql .= " AND r.id = :id";
            }

            $sql .= " ORDER BY r.id DESC";

            $stmt = $pdo->prepare($sql);

            if ($id > 0) {
                $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            }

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
     * Procesar estado del requerimiento: aprobado o rechazado
     */
    public static function processEstado($rqst)
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo actualizar el estado',
            'response' => null
        ];

        try {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }

            date_default_timezone_set('America/Bogota');

            $id = isset($rqst['id']) ? (int)$rqst['id'] : 0;
            $estadoProceso = isset($rqst['estado_proceso']) ? trim($rqst['estado_proceso']) : '';
            $usuarioProcesoId = self::getSessionUserId();

            if ($id <= 0) {
                throw new Exception('ID de requerimiento no válido.');
            }

            if (!in_array($estadoProceso, ['aprobado', 'rechazado'], true)) {
                throw new Exception('Estado de proceso no válido.');
            }

            if ($usuarioProcesoId <= 0) {
                throw new Exception('No se encontró el usuario de sesión para registrar el proceso.');
            }

            $db  = new DbConection();
            $pdo = $db->openConect();
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE tbl_requerimiento
                    SET estado_proceso          = :estado_proceso,
                        tbl_usuario_proceso_id = :tbl_usuario_proceso_id,
                        fecha_proceso          = :fecha_proceso,
                        dtupdate               = :dtupdate
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':estado_proceso'          => $estadoProceso,
                ':tbl_usuario_proceso_id'  => $usuarioProcesoId,
                ':fecha_proceso'           => date('Y-m-d H:i:s'),
                ':dtupdate'                => date('Y-m-d H:i:s'),
                ':id'                      => $id
            ]);

            $response['valid'] = true;
            $response['message'] = 'Estado actualizado correctamente.';
            $response['response'] = [
                'id' => $id,
                'estado_proceso' => $estadoProceso,
                'tbl_usuario_proceso_id' => $usuarioProcesoId
            ];
        } catch (Exception $e) {
            $response['message'] = $e->getMessage();
        }

        return ['output' => $response];
    }

    /**
     * Subir documento adjunto
     */
    private static function uploadDocumento($file)
    {
        $maxSize = 10 * 1024 * 1024; // 10MB
        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png'];

        if (!isset($file['tmp_name']) || $file['error'] !== 0) {
            throw new Exception('Error al cargar el documento.');
        }

        if ($file['size'] > $maxSize) {
            throw new Exception('El documento supera el tamaño máximo permitido de 10MB.');
        }

        $originalName = $file['name'];
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedExtensions, true)) {
            throw new Exception('Formato de documento no permitido.');
        }

        $basePath = __DIR__ . '/../../uploads/requerimiento/';
        if (!is_dir($basePath)) {
            mkdir($basePath, 0777, true);
        }

        $safeName = uniqid('requerimiento_', true) . '.' . $extension;
        $fullPath = $basePath . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            throw new Exception('No se pudo guardar el documento en el servidor.');
        }

        return [
            'documento_nombre_original' => $originalName,
            'documento_ruta'            => 'uploads/requerimiento/' . $safeName,
            'documento_extension'       => $extension,
            'documento_peso'            => $file['size']
        ];
    }
}