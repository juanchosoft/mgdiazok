<?php

require_once __DIR__ . '/DbConection.php';

class Entregas
{
    public function __construct() {}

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

    public static function getRequerimientosAprobados($rqst = null)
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
                        r.id,
                        r.tbl_secretaria_id,
                        s.secretaria,
                        r.tbl_departamento_id,
                        d.departamento,
                        r.tbl_municipio_id,
                        c.municipio,
                        r.requerimiento,
                        r.documento_ruta,
                        r.estado_proceso,
                        r.fecha_proceso
                    FROM tbl_requerimiento r
                    LEFT JOIN tbl_secretarias s ON r.tbl_secretaria_id = s.id
                    LEFT JOIN tbl_departamentos d ON r.tbl_departamento_id = d.codigo_departamento
                    LEFT JOIN tbl_ciudades_accion_unificada c ON r.tbl_municipio_id = c.codigo_muncipio
                    WHERE r.estado_proceso = 'aprobado'
                    ORDER BY r.id DESC";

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

    public static function save($rqst, $files = [])
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo guardar la entrega',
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

            $tbl_usuario_id      = self::getSessionUserId();
            $tbl_requerimiento_id = isset($rqst['tbl_requerimiento_id']) ? (int)$rqst['tbl_requerimiento_id'] : 0;
            $tbl_secretaria_id   = isset($rqst['tbl_secretaria_id']) ? (int)$rqst['tbl_secretaria_id'] : 0;
            $tbl_departamento_id = isset($rqst['tbl_departamento_id']) ? trim($rqst['tbl_departamento_id']) : '';
            $tbl_municipio_id    = isset($rqst['tbl_municipio_id']) ? trim($rqst['tbl_municipio_id']) : '';
            $requerimiento       = isset($rqst['requerimiento']) ? trim($rqst['requerimiento']) : '';
            $documento_ruta      = isset($rqst['documento_ruta']) ? trim($rqst['documento_ruta']) : '';
            $entrega_detallada   = isset($rqst['entrega_detallada']) ? trim($rqst['entrega_detallada']) : '';

            if ($tbl_usuario_id <= 0) {
                throw new Exception('No se encontró usuario de sesión.');
            }

            if ($tbl_requerimiento_id <= 0) {
                throw new Exception('Debe seleccionar un requerimiento.');
            }

            if ($tbl_secretaria_id <= 0) {
                throw new Exception('No se encontró la secretaría.');
            }

            if ($tbl_departamento_id === '') {
                throw new Exception('No se encontró el departamento.');
            }

            if ($tbl_municipio_id === '') {
                throw new Exception('No se encontró el municipio.');
            }

            if ($requerimiento === '') {
                throw new Exception('No se encontró el requerimiento.');
            }

            if ($entrega_detallada === '') {
                throw new Exception('La entrega detallada es obligatoria.');
            }

            $totalFotos = 0;
            if (isset($files['fotos']) && isset($files['fotos']['name']) && is_array($files['fotos']['name'])) {
                foreach ($files['fotos']['name'] as $name) {
                    if (!empty($name)) {
                        $totalFotos++;
                    }
                }
            }

            if ($totalFotos > 6) {
                throw new Exception('Solo se permiten máximo 6 fotos.');
            }

            $pdo->beginTransaction();

            $sql = "INSERT INTO tbl_entregas (
                        tbl_requerimiento_id,
                        tbl_secretaria_id,
                        tbl_departamento_id,
                        tbl_municipio_id,
                        requerimiento,
                        documento_ruta,
                        entrega_detallada,
                        tbl_usuario_id,
                        dtcreate
                    ) VALUES (
                        :tbl_requerimiento_id,
                        :tbl_secretaria_id,
                        :tbl_departamento_id,
                        :tbl_municipio_id,
                        :requerimiento,
                        :documento_ruta,
                        :entrega_detallada,
                        :tbl_usuario_id,
                        :dtcreate
                    )";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':tbl_requerimiento_id' => $tbl_requerimiento_id,
                ':tbl_secretaria_id'    => $tbl_secretaria_id,
                ':tbl_departamento_id'  => $tbl_departamento_id,
                ':tbl_municipio_id'     => $tbl_municipio_id,
                ':requerimiento'        => $requerimiento,
                ':documento_ruta'       => $documento_ruta,
                ':entrega_detallada'    => $entrega_detallada,
                ':tbl_usuario_id'       => $tbl_usuario_id,
                ':dtcreate'             => date('Y-m-d H:i:s')
            ]);

            $tbl_entrega_id = (int)$pdo->lastInsertId();

            if ($totalFotos > 0) {
                $fotosSubidas = self::uploadFotos($files['fotos']);

                foreach ($fotosSubidas as $foto) {
                    $sqlFoto = "INSERT INTO tbl_entrega_fotos (
                                    tbl_entrega_id,
                                    foto_ruta,
                                    foto_nombre_original,
                                    foto_extension,
                                    foto_peso,
                                    dtcreate
                                ) VALUES (
                                    :tbl_entrega_id,
                                    :foto_ruta,
                                    :foto_nombre_original,
                                    :foto_extension,
                                    :foto_peso,
                                    :dtcreate
                                )";

                    $stmtFoto = $pdo->prepare($sqlFoto);
                    $stmtFoto->execute([
                        ':tbl_entrega_id'       => $tbl_entrega_id,
                        ':foto_ruta'            => $foto['foto_ruta'],
                        ':foto_nombre_original' => $foto['foto_nombre_original'],
                        ':foto_extension'       => $foto['foto_extension'],
                        ':foto_peso'            => $foto['foto_peso'],
                        ':dtcreate'             => date('Y-m-d H:i:s')
                    ]);
                }
            }

            $pdo->commit();

            $response['valid'] = true;
            $response['message'] = 'Entrega guardada correctamente';
            $response['response'] = ['id' => $tbl_entrega_id];

        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $response['message'] = $e->getMessage();
        }

        return ['output' => $response];
    }

    public static function getAll($rqst = null)
    {
        $response = [
            'valid' => false,
            'message' => 'No se pudo consultar las entregas',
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
                    LEFT JOIN tbl_secretarias s ON e.tbl_secretaria_id = s.id
                    LEFT JOIN tbl_departamentos d ON e.tbl_departamento_id = d.codigo_departamento
                    LEFT JOIN tbl_ciudades_accion_unificada c ON e.tbl_municipio_id = c.codigo_muncipio
                    LEFT JOIN tbl_usuarios u ON e.tbl_usuario_id = u.id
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

    private static function uploadFotos($fotos)
    {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        $maxSize = 8 * 1024 * 1024; // 8MB por foto
        $basePath = __DIR__ . '/../../uploads/entregas/';

        if (!is_dir($basePath)) {
            mkdir($basePath, 0777, true);
        }

        $result = [];

        foreach ($fotos['name'] as $index => $originalName) {
            if (empty($originalName)) {
                continue;
            }

            $tmpName = $fotos['tmp_name'][$index];
            $error   = $fotos['error'][$index];
            $size    = $fotos['size'][$index];

            if ($error !== 0) {
                throw new Exception('Error al cargar una de las fotos.');
            }

            if ($size > $maxSize) {
                throw new Exception('Una de las fotos supera el tamaño máximo permitido.');
            }

            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

            if (!in_array($extension, $allowedExtensions, true)) {
                throw new Exception('Formato de foto no permitido. Solo JPG, JPEG, PNG y WEBP.');
            }

            $safeName = uniqid('entrega_', true) . '.' . $extension;
            $fullPath = $basePath . $safeName;

            if (!move_uploaded_file($tmpName, $fullPath)) {
                throw new Exception('No se pudo guardar una de las fotos en el servidor.');
            }

            $result[] = [
                'foto_ruta'            => 'uploads/entregas/' . $safeName,
                'foto_nombre_original' => $originalName,
                'foto_extension'       => $extension,
                'foto_peso'            => $size
            ];
        }

        return $result;
    }
}