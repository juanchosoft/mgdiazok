<?php

/**
 * Clase que contiene todas las operaciones utilizadas sobre la base de datos
 * @author SPIDERSOFTWARE
 */
class Usuario
{

    public function __construct() {}

    public static function getAllInicioSesion($array)
{
    $db  = new DbConection();
    $pdo = $db->openConect();

    // Parámetros opcionales
    $limit  = isset($rqst['limit'])  ? max(1, (int)$rqst['limit'])  : null;
    $offset = isset($rqst['offset']) ? max(0, (int)$rqst['offset']) : 0;

    // Query base
    $sql = "
        SELECT 
            hs.*,
            u.nickname,
            u.nombre
        FROM {$db->getTable('tbl_historial_session')} AS hs
        INNER JOIN {$db->getTable('tbl_usuarios')} AS u 
            ON hs.tec_usuario_id = u.id
        ORDER BY hs.id DESC
    ";

    // Paginación opcional (muy recomendado si hay muchos registros)
    if ($limit !== null) {
        $sql .= " LIMIT :limit OFFSET :offset";
    }

    $stmt = $pdo->prepare($sql);

    if ($limit !== null) {
        $stmt->bindValue(':limit',  $limit,  PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    }

    $stmt->execute();
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $db->closeConect();

    if (!empty($data)) {
        return [
            'output' => [
                'valid'    => true,
                'response' => $data
            ]
        ];
    }

    return Util::error_no_result();
}

    
    
    public static function getAll($rqst)
    {

        $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
        $tipo = isset($rqst['tipo']) ? trim($rqst['tipo']) : ''; // 

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_usuarios');
        $params = [];

        if ($id > 0) {
             
            $q .= " WHERE id = :id";
            $params[':id'] = $id;
        } elseif ($tipo != "") {
             
            $q .= " WHERE tipo = :tipo AND habilitado = 'si'";
            $params[':tipo'] = $tipo;
        } else {
            // Cuando no hay filtros, ordenamos por ID de forma descendente
            // Esto asegura que los usuarios más nuevos (con IDs más altos)
            // aparezcan en la parte superior de la tabla.
            $q .= " ORDER BY id DESC";
        }
        
        $result = $pdo->prepare($q);

        // Se ejecuta la consulta con los parámetros
        if ($result->execute($params)) {
            $arr = $result->fetchAll(PDO::FETCH_ASSOC);
            $arrjson = array('output' => array('valid' => true, 'response' => $arr));
        } else {
            
            $arrjson = Util::error_no_result();
        }
        
        $db->closeConect();
        
        return $arrjson;
    }


    public static function getPaginated($limit, $offset)
    {
        $db = Database::getConnection(); // Conexión a la base de datos (PDO)
        $query = "SELECT SQL_CALC_FOUND_ROWS * FROM tbl_usuarios LIMIT :offset, :limit";
        $stmt = $db->prepare($query);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $total = $db->query("SELECT FOUND_ROWS()")->fetchColumn();

        return [
            'data' => $data,
            'total' => $total,
        ];
    }

    public static function available($rqst)
    {
        $nickname = isset($rqst['nickname']) ? ($rqst['nickname']) : '';
        $id = isset($rqst['id']) ? ($rqst['id']) : 0;

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_usuarios') . " WHERE nickname = :nickname";

        if ($id > 0) {
            $q = "SELECT * FROM " . $db->getTable('tbl_usuarios') . " WHERE nickname = :nickname AND id != :id";
            $result = $pdo->prepare($q);
            $arr = array();
            $arrparam = array(":nickname" => $nickname, ":id" => $id);
        } else {
            $q = "SELECT * FROM " . $db->getTable('tbl_usuarios') . " WHERE nickname = :nickname";
            $result = $pdo->prepare($q);
            $arr = array();
            $arrparam = array(":nickname" => $nickname);
        }

        if ($result->execute($arrparam)) {
            foreach ($result as $valor) {
                $arr[] = $valor;
            }
            if (count($arr) > 0) {
                $arrjson = Util::error_general('El email de usuario ya existe');
            } else {
                $arrjson = array('output' => array('valid' => true, 'response' => 'available'));
            }
        } else {
            $arrjson = Util::error_general('');
        }
        $db->closeConect();
        return $arrjson;
    }

    public static function login($rqst)
    {
        // Obtención de parámetros de entrada
        $nickname = isset($rqst['nickname']) ? $rqst['nickname'] : '';
        $hashpass = isset($rqst['hashpass']) ? $rqst['hashpass'] : '';

        $db = new DbConection();
        $pdo = $db->openConect();

        // Si la contraseña tiene más de 2 caracteres, se realiza el hash
        if (strlen($hashpass) > 2) {
            $hashpass = Util::make_hash_pass($hashpass);
        }

        // Consulta para verificar usuario y contraseña
        $q = "SELECT * FROM " . $db->getTable('tbl_usuarios') . " WHERE nickname = :nickname AND hashpass = :hashpass AND habilitado='si'";
        $arrparam = [":nickname" => $nickname, ":hashpass" => $hashpass];

        $result = $pdo->prepare($q);
        if ($result->execute($arrparam)) {
            $arr = $result->fetchAll(PDO::FETCH_ASSOC);

            if (count($arr) > 0) {
                $user = $arr[0]; // Obtener el primer usuario encontrado
                $user['application'][] = Util::get_app_id();

                // Consultar perfiles asignados
                $q1 = "SELECT tbl_permiso_id FROM " . $db->getTable('tbl_usuarios_has_tbl_permisos') . " WHERE tbl_usuarios_id = :id ORDER BY tbl_permiso_id ASC";
                $result1 = $pdo->prepare($q1);
                $result1->execute([":id" => $user['id']]);
                $arrassigned = $result1->fetchAll(PDO::FETCH_COLUMN);

                $user['permisos'] = $arrassigned;
                $arrjson = [
                    'output' => [
                        'valid' => true,
                        'response' => [$user],
                        'permisos' => $arrassigned
                    ]
                ];

                // Guardar información en la sesión
                Util::trace_session_user(['usuarioId' => $user['id']]);
            } else {
                $arrjson = Util::error_wrong_data_login();
            }
        } else {
            $arrjson = Util::error_wrong_data_login();
        }

        $db->closeConect();
        return $arrjson;
    }


public static function save($rqst)
{
    // =========================
    // 1) Captura / saneo inputs
    // =========================
    $id = isset($rqst['id']) ? (int)$rqst['id'] : 0;

    $nickname   = isset($rqst['nickname']) ? trim($rqst['nickname']) : '';
    $nombre     = isset($rqst['nombre']) ? trim($rqst['nombre']) : '';
    $tipo       = isset($rqst['tipo']) ? trim($rqst['tipo']) : '';
    $habilitado = isset($rqst['habilitado']) ? trim($rqst['habilitado']) : '1';

    $tbl_departamento_id = isset($rqst['tbl_departamento_id'])
        ? (int)$rqst['tbl_departamento_id']
        : (int)Util::getDepartamentoPrincipal();

    $tbl_municipio_id = isset($rqst['tbl_municipio_id']) ? (int)$rqst['tbl_municipio_id'] : 0;

    $hashpass  = isset($rqst['hashpass']) ? trim($rqst['hashpass']) : '';
    $hashpass1 = isset($rqst['hashpass1']) ? trim($rqst['hashpass1']) : '';

    $change_password = isset($rqst['change_password']) ? (int)$rqst['change_password'] : 0;

    $img = isset($_SESSION['file']['nombrearchivo']) ? trim($_SESSION['file']['nombrearchivo']) : '';

    // =========================
    // 2) Validaciones mínimas
    // =========================
    if ($nickname === '' || $nombre === '' || $tipo === '') {
        return Util::error_missing_data();
    }
    if ($tbl_departamento_id <= 0) {
        return Util::error_general('Identificador del departamento no está presente.');
    }

    // =========================
    // 3) Conexión DB (ANTES DE USAR $pdo o $tableCat)
    // =========================
    $db  = new DbConection();
    $pdo = $db->openConect();

    $tableUsr  = $db->getTable('tbl_usuarios');
    $tablePerm = $db->getTable('tbl_usuarios_has_tbl_permisos');
    $tableCat  = $db->getTable('tbl_permisos');

    // =========================
    // 4) Permisos por tipo (NORMALIZADO)
    // =========================
    $tipoNorm = mb_strtolower(trim($tipo), 'UTF-8');
    $arrchk = [];

    try {
        if ($tipoNorm === "call") {
            $arrchk = [8, 9, 10, 70, 71, 72];

        } elseif ($tipoNorm === "administrador" || $tipoNorm === "superadministrador") {

            // Traer SOLO los permisos existentes en el rango 1..82
            $stmtPerm = $pdo->prepare("SELECT id FROM {$tableCat} WHERE id BETWEEN :a AND :b ORDER BY id");
            $stmtPerm->execute([':a' => 1, ':b' => 82]);
            $arrchk = $stmtPerm->fetchAll(PDO::FETCH_COLUMN);

        } elseif ($tipoNorm === "verificador") {
            $arrchk = [70, 71, 72, 26, 27, 28];

        } elseif ($tipoNorm === "inscripcion") {
            $arrchk = []; // define si aplica

        } else {
            $db->closeConect();
            return Util::error_general("Tipo de usuario no reconocido para asignación de permisos: {$tipo}");
        }

        // =========================
        // 5) Validación y hash de contraseña
        // =========================
        $willSavePassword = false;

        if ($id === 0) {
            if ($hashpass === '' || $hashpass1 === '') {
                throw new Exception("Debe ingresar y confirmar la contraseña.");
            }
            if ($hashpass !== $hashpass1) {
                throw new Exception("Las contraseñas no coinciden.");
            }
            $hashpass = Util::make_hash_pass($hashpass);
            $willSavePassword = true;

        } else {
            if ($change_password === 1 || ($hashpass !== '' || $hashpass1 !== '')) {
                if ($hashpass === '' || $hashpass1 === '') {
                    throw new Exception("Si va a cambiar la contraseña, debe ingresar y confirmar.");
                }
                if ($hashpass !== $hashpass1) {
                    throw new Exception("Las contraseñas no coinciden.");
                }
                $hashpass = Util::make_hash_pass($hashpass);
                $willSavePassword = true;
            }
        }

        // =========================
        // 6) Transacción
        // =========================
        $pdo->beginTransaction();

        // =========================
        // 7) UPDATE
        // =========================
        if ($id > 0) {

            $stmt0 = $pdo->prepare("SELECT img FROM {$tableUsr} WHERE id = :id LIMIT 1");
            $stmt0->execute([':id' => $id]);
            $old = $stmt0->fetch(PDO::FETCH_ASSOC);
            if (!$old) {
                throw new Exception("Usuario no encontrado.");
            }
            $oldImg = $old['img'] ?? '';

            // Armado UPDATE dinámico
            $fields = [
                "nickname"            => $nickname,
                "nombre"              => $nombre,
                "tipo"                => $tipo,
                "habilitado"          => $habilitado,
                "tbl_departamento_id" => $tbl_departamento_id,
                "tbl_municipio_id"    => $tbl_municipio_id
            ];

            if ($img !== '') $fields["img"] = $img;
            if ($willSavePassword) $fields["hashpass"] = $hashpass;

            $setParts = [];
            $params = [':id' => $id];

            foreach ($fields as $k => $v) {
                $setParts[] = "{$k} = :{$k}";
                $params[":{$k}"] = $v;
            }

            // si realmente tienes dtcreate como "fecha de creación" esto NO se debería tocar.
            // Si quieres dtupdate crea esa columna. Por ahora lo quito para no dañar datos.
            // $setParts[] = "dtcreate = NOW()";

            $sqlUpdate = "UPDATE {$tableUsr} SET " . implode(", ", $setParts) . " WHERE id = :id";
            $stmtU = $pdo->prepare($sqlUpdate);

            if (!$stmtU->execute($params)) {
                $err = $stmtU->errorInfo();
                throw new Exception("Actualizando usuario: " . ($err[2] ?? "Error desconocido"));
            }

            // Borrar imagen anterior solo si se reemplazó
            if ($img !== '' && $oldImg !== '' && $oldImg !== $img) {
                $path = "../../assets/img/admin/usuarios/" . $oldImg;
                if (file_exists($path)) {
                    @unlink($path);
                }
            }

            // Permisos: borra y asigna por tipo
            $pdo->prepare("DELETE FROM {$tablePerm} WHERE tbl_usuarios_id = :uid")
                ->execute([':uid' => $id]);

            if (!empty($arrchk)) {
                $stmtIns = $pdo->prepare("
                    INSERT INTO {$tablePerm} (dtcreate, tbl_usuarios_id, tbl_permiso_id)
                    VALUES (NOW(), :uid, :pid)
                ");

                foreach ($arrchk as $pid) {
                    $pid = (int)$pid;
                    if ($pid <= 0) continue;

                    if (!$stmtIns->execute([':uid' => $id, ':pid' => $pid])) {
                        $err = $stmtIns->errorInfo();
                        throw new Exception("Registrando permisos: " . ($err[2] ?? "Error desconocido"));
                    }
                }
            }

            $pdo->commit();
            $db->closeConect();

            return ['output' => ['valid' => true, 'id' => $id, 'img' => ($img !== '' ? $img : $oldImg)]];
        }

        // =========================
        // 8) INSERT
        // =========================
        $sqlIns = "
            INSERT INTO {$tableUsr}
            (dtcreate, nickname, hashpass, nombre, tipo, img, habilitado, tbl_departamento_id, tbl_municipio_id)
            VALUES (NOW(), :nickname, :hashpass, :nombre, :tipo, :img, :habilitado, :dep, :mun)
        ";

        $stmtI = $pdo->prepare($sqlIns);
        $ok = $stmtI->execute([
            ':nickname'   => $nickname,
            ':hashpass'   => $hashpass,
            ':nombre'     => $nombre,
            ':tipo'       => $tipo,
            ':img'        => $img,
            ':habilitado' => $habilitado,
            ':dep'        => $tbl_departamento_id,
            ':mun'        => $tbl_municipio_id
        ]);

        if (!$ok) {
            $err = $stmtI->errorInfo();
            throw new Exception("Creando usuario: " . ($err[2] ?? "Error desconocido"));
        }

        $lastInsertId = (int)$pdo->lastInsertId();

        // Permisos: borra y asigna por tipo
        $pdo->prepare("DELETE FROM {$tablePerm} WHERE tbl_usuarios_id = :uid")
            ->execute([':uid' => $lastInsertId]);

        if (!empty($arrchk)) {
            $stmtIns = $pdo->prepare("
                INSERT INTO {$tablePerm} (dtcreate, tbl_usuarios_id, tbl_permiso_id)
                VALUES (NOW(), :uid, :pid)
            ");

            foreach ($arrchk as $pid) {
                $pid = (int)$pid;
                if ($pid <= 0) continue;

                if (!$stmtIns->execute([':uid' => $lastInsertId, ':pid' => $pid])) {
                    $err = $stmtIns->errorInfo();
                    throw new Exception("Asignando permisos: " . ($err[2] ?? "Error desconocido"));
                }
            }
        }

        $pdo->commit();
        $db->closeConect();

        return ['output' => ['valid' => true, 'response' => $lastInsertId]];

    } catch (Exception $e) {

        if ($pdo && $pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $db->closeConect();
        return Util::error_general($e->getMessage());
    }
}

   

    
public static function actualizarPerfil($rqst)
    {
        try {
            $id = isset($rqst['id']) ? intval($rqst['id']) : 0;
            $nickname = isset($rqst['nickname']) ? trim($rqst['nickname']) : '';
            $hashpass = isset($rqst['hashpass']) ? trim($rqst['hashpass']) : '';
            $nombre = isset($rqst['nombre']) ? trim($rqst['nombre']) : '';
                    $img = isset($_SESSION['file']['nombrearchivo']) ? ($_SESSION['file']['nombrearchivo']) : null;
    
            $db = new DbConection();
            $pdo = $db->openConect();

            if ($id <= 0) {
                return Util::error_general('ID de usuario no válido');
            }
    
            $q = "UPDATE " . $db->getTable('tbl_usuarios') . " SET 
                nickname = :nickname,
                nombre = :nombre,         
                img = :img";
            
            $params = [
                ':nickname' => $nickname,
                ':nombre' => $nombre,           
                ':img' => $img
            ];
    
            if (!empty($hashpass) && strlen($hashpass) > 2) {
                $q .= ", hashpass = :hashpass";
                $params[':hashpass'] = Util::make_hash_pass($hashpass);
            }
    
            $q .= " WHERE id = :id";
            $params[':id'] = $id;
    
            $stmt = $pdo->prepare($q);

            $q0 = "SELECT img FROM " . $db->getTable('tbl_usuarios') . " WHERE id = :id";
            $stmt0 = $pdo->prepare($q0);
            $stmt0->execute([':id' => $id]);
            $oldImage = $stmt0->fetchColumn();

            if ($stmt->execute($params)) {

                if ($oldImage != "" && $img != $oldImage && file_exists("../../assets/img/admin/usuarios/" . $oldImage)) {
                    unlink("../../assets/img/admin/usuarios/" . $oldImage);
                }
    
                $arrjson = ['output' => ['valid' => true, 'response' => 'Perfil actualizado con éxito.']];
            } else {

                $arrjson = Util::error_general('Error al actualizar los datos del usuario.');
            }
    
            $db->closeConect();
            return $arrjson;
    
        } catch (PDOException $e) {

            return Util::error_general('Error de la base de datos: ' . $e->getMessage());
        }
    }
    

    public static function search($rqst){

        $search = isset($rqst['search']) ? ($rqst['search']) : '';

        $db = new DbConection();
        $pdo = $db->openConect();

        $q = "SELECT * FROM " . $db->getTable('tbl_usuarios') . " 
        WHERE nombre  LIKE '%$search%'  OR          
            tipo  LIKE '%$search%' OR
            nickname  LIKE '%$search%' LIMIT 200 ";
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
}