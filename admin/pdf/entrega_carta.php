<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../classes/DbConection.php';

date_default_timezone_set('America/Bogota');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    die('ID inválido');
}

$db  = new DbConection();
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
            r.fecha_proceso
        FROM tbl_requerimiento r
        LEFT JOIN tbl_secretarias s ON r.tbl_secretaria_id = s.id
        LEFT JOIN tbl_departamentos d ON r.tbl_departamento_id = d.codigo_departamento
        LEFT JOIN tbl_ciudades_accion_unificada c ON r.tbl_municipio_id = c.codigo_muncipio
        WHERE r.id = :id
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die('Registro no encontrado');
}

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$fechaCarta = date('d/m/Y');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carta de entrega</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f3f6fb;
            margin:0;
            padding:30px;
            color:#1f2937;
        }

        .page{
            max-width:900px;
            margin:0 auto;
            background:#fff;
            padding:40px 50px;
            box-shadow:0 10px 30px rgba(0,0,0,.08);
            border-radius:12px;
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:30px;
            border-bottom:3px solid #1d4ed8;
            padding-bottom:20px;
        }

        .header img{
            max-height:80px;
            object-fit:contain;
        }

        .title{
            text-align:center;
            font-size:24px;
            font-weight:700;
            margin:25px 0 10px;
            color:#0f172a;
        }

        .subtitle{
            text-align:center;
            font-size:14px;
            color:#64748b;
            margin-bottom:30px;
        }

        .date{
            text-align:right;
            font-size:14px;
            margin-bottom:25px;
        }

        .text{
            font-size:15px;
            line-height:1.8;
            text-align:justify;
            margin-bottom:20px;
        }

        .box{
            border:1px solid #dbe4f0;
            border-radius:10px;
            overflow:hidden;
            margin:20px 0 28px;
        }

        .row{
            display:flex;
            border-bottom:1px solid #e5edf7;
        }

        .row:last-child{
            border-bottom:none;
        }

        .label{
            width:28%;
            background:#f8fbff;
            padding:12px 14px;
            font-weight:700;
            color:#1e3a8a;
            border-right:1px solid #e5edf7;
        }

        .value{
            width:72%;
            padding:12px 14px;
            white-space:pre-wrap;
            word-break:break-word;
        }

        .signature{
            margin-top:60px;
        }

        .signature-line{
            margin-top:70px;
            width:320px;
            border-top:1px solid #111827;
            padding-top:8px;
            font-weight:700;
        }

        .actions{
            max-width:900px;
            margin:20px auto 0;
            display:flex;
            gap:12px;
            justify-content:flex-end;
        }

        .btn{
            border:none;
            border-radius:10px;
            padding:12px 18px;
            font-weight:700;
            cursor:pointer;
        }

        .btn-print{
            background:#2563eb;
            color:#fff;
        }

        .btn-back{
            background:#e8eefc;
            color:#1e3a8a;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
        }

        @media print{
            body{
                background:#fff;
                padding:0;
            }

            .page{
                box-shadow:none;
                border-radius:0;
                max-width:100%;
                margin:0;
                padding:20px 25px;
            }

            .actions{
                display:none;
            }

            @page{
                size: letter;
                margin: 15mm;
            }
        }
    </style>
</head>
<body>

<div class="page">
    <div class="header">
        <div>
            <img src="../../assets/img/logo_gobernacion_santander.png" alt="Gobernación de Santander"
                 onerror="this.style.display='none';">
        </div>
        <div>
            <img src="../../assets/img/logo3.png" alt="Logo institucional"
                 onerror="this.style.display='none';">
        </div>
    </div>

    <div class="title">Carta de entrega y aprobación</div>
    <div class="subtitle">Gobernación de Santander</div>

    <div class="date">
        Santander, <?php echo e($fechaCarta); ?>
    </div>

    <div class="text">
        Por medio de la presente, la Gobernación de Santander deja constancia de la aprobación institucional
        del requerimiento relacionado a continuación, correspondiente al proceso adelantado por la entidad.
    </div>

    <div class="box">
        <div class="row">
            <div class="label">Secretaría</div>
            <div class="value"><?php echo e($row['secretaria'] ?? ''); ?></div>
        </div>
        <div class="row">
            <div class="label">Departamento</div>
            <div class="value"><?php echo e($row['departamento'] ?? ''); ?></div>
        </div>
        <div class="row">
            <div class="label">Municipio</div>
            <div class="value"><?php echo e($row['municipio'] ?? ''); ?></div>
        </div>
        <div class="row">
            <div class="label">Requerimiento</div>
            <div class="value"><?php echo e($row['requerimiento'] ?? ''); ?></div>
        </div>
        <div class="row">
            <div class="label">Fecha de aprobación</div>
            <div class="value"><?php echo e($row['fecha_proceso'] ?? ''); ?></div>
        </div>
    </div>

    <div class="text">
        Se certifica que el requerimiento anteriormente descrito fue aprobado por parte de la Gobernación
        de Santander, conforme a los lineamientos institucionales y dentro del marco del proceso correspondiente.
    </div>

    <div class="text">
        Esta constancia se expide para los fines administrativos, de seguimiento y trazabilidad que correspondan.
    </div>

    <div class="signature">
        <div class="signature-line">
            Gobernación de Santander
        </div>
    </div>
</div>

<div class="actions">
    <a href="../../entregas.php" class="btn btn-back">Volver</a>
    <button class="btn btn-print" onclick="window.print()">Imprimir / Guardar PDF</button>
</div>

</body>
</html>