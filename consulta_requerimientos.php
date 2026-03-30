<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view = SessionData::getPermission(73);
if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

$modulo = 'Consulta Requerimientos';
?>
<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
    <meta charset="UTF-8">
    <title>Consulta Requerimientos</title>

    <style>
        :root{
            --rq-primary:#2563eb;
            --rq-primary-2:#4f46e5;
            --rq-success:#10b981;
            --rq-danger:#dc2626;
            --rq-warning:#f59e0b;
            --rq-dark:#0f172a;
            --rq-text:#334155;
            --rq-muted:#64748b;
            --rq-border:#dbe4f0;
            --rq-shadow:0 20px 55px rgba(15,23,42,.09);
            --rq-shadow-strong:0 30px 80px rgba(15,23,42,.18);
            --rq-radius-xl:30px;
        }

        body{
            background:
                radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 20%),
                radial-gradient(circle at bottom right, rgba(16,185,129,.05), transparent 22%),
                linear-gradient(180deg, #f7fbff 0%, #f4f8ff 100%);
        }

        .rq-page-wrap{ padding-bottom:30px; }

        .rq-hero{
            position:relative;
            overflow:hidden;
            border-radius:32px;
            padding:34px;
            background:
                radial-gradient(circle at top right, rgba(96,165,250,.22), transparent 26%),
                radial-gradient(circle at bottom left, rgba(16,185,129,.16), transparent 26%),
                linear-gradient(135deg, #0b1220 0%, #162033 48%, #1d2b46 100%);
            color:#fff;
            box-shadow:var(--rq-shadow-strong);
            border:1px solid rgba(255,255,255,.08);
            margin-bottom:24px;
        }

        .rq-badge{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:10px 15px;
            border-radius:999px;
            background:rgba(255,255,255,.10);
            border:1px solid rgba(255,255,255,.12);
            font-size:.84rem;
            font-weight:800;
            margin-bottom:14px;
        }

        .rq-hero-title{
            font-size:clamp(1.8rem, 3vw, 2.7rem);
            color:rgba(255,255,255,.78);
            line-height:1.05;
            font-weight:900;
            letter-spacing:-.04em;
            margin-bottom:12px;
        }

        .rq-hero-text{
            color:rgba(255,255,255,.78);
            max-width:760px;
            margin:0;
            font-size:1rem;
        }

        .rq-card{
            position:relative;
            border-radius:var(--rq-radius-xl);
            background:rgba(255,255,255,.95);
            border:1px solid rgba(219,228,240,.95);
            box-shadow:var(--rq-shadow);
            overflow:hidden;
            margin-bottom:24px;
        }

        .rq-card::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:5px;
            background:linear-gradient(90deg, var(--rq-primary), var(--rq-primary-2), var(--rq-success));
        }

        .rq-card-header{ padding:26px 28px 10px; }

        .rq-card-title{
            margin:0 0 6px 0;
            color:var(--rq-dark);
            font-weight:900;
            font-size:1.35rem;
            letter-spacing:-.03em;
        }

        .rq-card-subtitle{
            color:var(--rq-muted);
            margin:0;
            font-size:.95rem;
        }

        .rq-card-body{ padding:18px 28px 28px; }

        .btn-rq-primary,
        .btn-rq-secondary,
        .btn-rq-success,
        .btn-rq-danger{
            border:none;
            border-radius:12px;
            padding:10px 14px;
            font-weight:800;
            cursor:pointer;
            transition:all .2s ease;
        }

        .btn-rq-primary{
            color:#fff;
            background:linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
            box-shadow:0 16px 34px rgba(37,99,235,.26);
        }

        .btn-rq-secondary{
            background:#eef4ff;
            color:#1e3a8a;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:8px;
        }

        .btn-rq-success{
            background:#e8fff2;
            color:#047857;
            border:1px solid #b7f0cf;
        }

        .btn-rq-danger{
            background:#fff0f0;
            color:#b91c1c;
            border:1px solid #fecaca;
        }

        .rq-table-wrap{
            border-radius:22px;
            overflow:auto;
            border:1px solid #edf2f8;
            background:#fff;
        }

        .rq-table{
            width:100%;
            border-collapse:collapse;
            min-width:1450px;
        }

        .rq-table thead th{
            background:linear-gradient(135deg, #0f172a, #162033);
            color:#fff;
            border:none;
            font-size:.83rem;
            font-weight:800;
            text-transform:uppercase;
            padding:15px 14px;
            white-space:nowrap;
            text-align:left;
        }

   .rq-table tbody td{
    padding:14px;
    vertical-align:top;
    font-size:14px;
    border-bottom:1px solid #edf2f8;
    color:var(--rq-text);
}

.rq-col-requerimiento,
.rq-col-observaciones{
    width: 260px;
    min-width: 260px;
    max-width: 260px;
}

.rq-text-preview{
    display:block;
    max-width:260px;
    min-width:260px;
    white-space:normal;
    word-break:break-word;
    overflow-wrap:anywhere;
    line-height:1.45;
}

.rq-text-preview .btn-ver-mas{
    display:inline-block;
    margin-top:6px;
    margin-left:0;
}
        .rq-table tbody tr:hover{
            background:#f8fbff;
        }

        .rq-doc-btn{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:8px 12px;
            border-radius:999px;
            background:#f5f9ff;
            color:var(--rq-primary);
            font-size:.82rem;
            font-weight:800;
            text-decoration:none;
            border:1px solid rgba(37,99,235,.18);
        }

        .rq-badge-status{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:7px 12px;
            border-radius:999px;
            font-size:.78rem;
            font-weight:800;
        }

        .rq-pendiente{
            background:#fff7e6;
            color:#b45309;
            border:1px solid #fcd34d;
        }

        .rq-aprobado{
            background:#e8fff2;
            color:#047857;
            border:1px solid #86efac;
        }

        .rq-rechazado{
            background:#fff0f0;
            color:#b91c1c;
            border:1px solid #fca5a5;
        }

        .rq-empty{
            text-align:center;
            padding:34px 18px !important;
            color:var(--rq-muted) !important;
            font-weight:600;
        }

        .rq-error{
            color:#b91c1c !important;
            background:#fff5f5;
        }

        .rq-loading{
            color:#475569 !important;
        }

        .rq-top-actions{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            align-items:center;
        }

        .rq-action-group{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .rq-user-process{
            font-size:.82rem;
            line-height:1.4;
            color:#475569;
        }

        .btn-ver-mas{
            border:none;
            background:transparent;
            color:#2563eb;
            font-weight:700;
            font-size:.8rem;
            margin-left:6px;
            cursor:pointer;
            padding:0;
        }

        .btn-ver-mas:hover{
            text-decoration:underline;
        }

        .rq-text-preview{
            max-width:280px;
            white-space:normal;
            line-height:1.45;
        }

        @media (max-width: 991.98px){
            .rq-hero{padding:24px;}
            .rq-card-header,.rq-card-body{padding-left:18px;padding-right:18px;}
        }
    </style>
</head>

<body>
<main class="main" id="top">
    <?php include './admin/include/navbar.php'; ?>
    <?php include './admin/include/header.php'; ?>

    <div class="content">
        <?php include 'admin/include/submenu_candidatos.php'; ?>

        <div class="rq-page-wrap">
            <div class="col-12 col-xxl-11 mx-auto">

                <div class="rq-hero">
                    <div class="rq-badge">
                        <i class="uil uil-list-ul"></i>
                        Panel de consulta
                    </div>
                    <h1 class="rq-hero-title">Consulta de requerimientos</h1>
                    <p class="rq-hero-text">
                        Visualiza los requerimientos registrados, revisa sus documentos soporte y gestiona su aprobación o rechazo desde una interfaz mucho más clara y profesional.
                    </p>
                </div>

                <div class="rq-card">
                    <div class="rq-card-header">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h3 class="rq-card-title">Listado general</h3>
                                <p class="rq-card-subtitle">Consulta y procesa los registros guardados en el sistema.</p>
                            </div>

                            <div class="rq-top-actions">
                                <a href="candidatos.php" class="btn-rq-secondary">
                                    <i class="uil uil-plus"></i>
                                    Nuevo requerimiento
                                </a>

                                <button type="button" class="btn-rq-primary" id="btnActualizarRequerimientos">
                                    <i class="uil uil-sync"></i>
                                    Actualizar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="rq-card-body pt-0">
                        <div class="rq-table-wrap">
                            <table class="rq-table" id="tableRequerimiento">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Secretaría</th>
                                        <th>Departamento</th>
                                        <th>Municipio</th>
                                        <th class="rq-col-requerimiento">Requerimiento</th>
                                        <th>Cantidad</th>
                                        <th>Beneficiados</th>
                                        <th class="rq-col-observaciones">Observaciones</th>
                                        <th>Documento</th>
                                        <th>Estado</th>
                                        <th>Procesado por</th>
                                        <th>Fecha proceso</th>
                                        <th>Acciones</th>
                                        <th>Fecha registro</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyRequerimiento">
                                    <tr>
                                        <td colspan="14" class="rq-empty rq-loading">Cargando información...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <?php include './admin/include/footer.php'; ?>
    </div>
</main>

<?php include 'admin/include/gerenic_script.php'; ?>
<?php include 'admin/include/scriptsgober360.php'; ?>

<script>
(function () {
    'use strict';

    const tbody = document.getElementById('tbodyRequerimiento');
    const btnActualizar = document.getElementById('btnActualizarRequerimientos');

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

function truncateText(text, length = 60) {
    if (!text) return '';

    const cleanText = text.toString().trim();

    if (cleanText.length <= length) {
        return `<span>${escapeHtml(cleanText)}</span>`;
    }

    const shortText = cleanText.substring(0, length);

    return `
        <span>${escapeHtml(shortText)}...</span><br>
        <button type="button" class="btn-ver-mas" data-text="${escapeHtml(cleanText)}">
            Ver más
        </button>
    `;
}

    function showLoadingAlert(title = 'Procesando...', text = 'Por favor espera un momento.') {
        if (typeof Swal === 'undefined') return;
        Swal.fire({
            title: title,
            text: text,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    }

    function closeAlert() {
        if (typeof Swal === 'undefined') return;
        Swal.close();
    }

    function showSuccessAlert(message = 'Proceso realizado correctamente.') {
        if (typeof Swal === 'undefined') return;
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: message,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#2563eb'
        });
    }

    function showErrorAlert(message = 'Ocurrió un error inesperado.') {
        if (typeof Swal === 'undefined') return;
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#dc2626'
        });
    }

    function showWarningAlert(message = 'Verifica la información.') {
        if (typeof Swal === 'undefined') return;
        Swal.fire({
            icon: 'warning',
            title: 'Atención',
            text: message,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#f59e0b'
        });
    }

    async function showConfirmAlert({ title, text, confirmText, confirmColor }) {
        if (typeof Swal === 'undefined') {
            return confirm(text || '¿Deseas continuar?');
        }

        const result = await Swal.fire({
            icon: 'question',
            title: title || 'Confirmar acción',
            text: text || '¿Deseas continuar?',
            showCancelButton: true,
            confirmButtonText: confirmText || 'Sí, continuar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: confirmColor || '#2563eb',
            cancelButtonColor: '#64748b',
            reverseButtons: true
        });

        return result.isConfirmed;
    }

    function setLoadingTable(message) {
        tbody.innerHTML = `
            <tr>
                <td colspan="14" class="rq-empty rq-loading">${escapeHtml(message)}</td>
            </tr>
        `;
    }

    function setErrorTable(message) {
        tbody.innerHTML = `
            <tr>
                <td colspan="14" class="rq-empty rq-error">${escapeHtml(message)}</td>
            </tr>
        `;
    }

    function getEstadoBadge(estado) {
        const current = (estado || 'pendiente').toLowerCase();

        if (current === 'aprobado') {
            return `<span class="rq-badge-status rq-aprobado">Aprobado</span>`;
        }

        if (current === 'rechazado') {
            return `<span class="rq-badge-status rq-rechazado">Rechazado</span>`;
        }

        return `<span class="rq-badge-status rq-pendiente">Pendiente</span>`;
    }

    function getAcciones(row) {
        const estado = (row.estado_proceso || 'pendiente').toLowerCase();

        if (estado === 'aprobado' || estado === 'rechazado') {
            return `<span class="text-muted fw-bold">Proceso finalizado</span>`;
        }

        return `
            <div class="rq-action-group">
                <button type="button" class="btn-rq-success" data-id="${escapeHtml(row.id)}" data-estado="aprobado">
                    Aprobar
                </button>
                <button type="button" class="btn-rq-danger" data-id="${escapeHtml(row.id)}" data-estado="rechazado">
                    Rechazar
                </button>
            </div>
        `;
    }

    function renderRows(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="14" class="rq-empty">No hay registros guardados actualmente.</td>
                </tr>
            `;
            return;
        }

        let html = '';

        rows.forEach(function (row) {
            let documento = '<span class="text-muted">Sin adjunto</span>';

            if (row.documento_ruta && row.documento_ruta !== '') {
                documento = `
                    <a href="${escapeHtml(row.documento_ruta)}" target="_blank" class="rq-doc-btn">
                        Ver documento
                    </a>
                `;
            }

            html += `
                <tr>
                    <td><strong>${escapeHtml(row.id)}</strong></td>
                    <td>${escapeHtml(row.secretaria || '')}</td>
                    <td>${escapeHtml(row.departamento || row.tbl_departamento_id || '')}</td>
                    <td>${escapeHtml(row.municipio || '')}</td>
                    <td class="rq-col-requerimiento">
                        <div class="rq-text-preview">${truncateText(row.requerimiento, 70)}</div>
                    </td>
                    <td>${escapeHtml(row.cantidad || 0)}</td>
                    <td>${escapeHtml(row.beneficiados || '')}</td>
                    <td class="rq-col-observaciones">
                        <div class="rq-text-preview">${truncateText(row.observaciones, 70)}</div>
                    </td>
                    <td>${documento}</td>
                    <td>${getEstadoBadge(row.estado_proceso)}</td>
                    <td>${escapeHtml(row.usuario_proceso || 'Sin procesar')}</td>
                    <td>${escapeHtml(row.fecha_proceso || '')}</td>
                    <td>${getAcciones(row)}</td>
                    <td>${escapeHtml(row.dtcreate || '')}</td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    }

    async function cargarRequerimientos(showLoader = false) {
        try {
            if (showLoader) {
                showLoadingAlert('Actualizando listado', 'Consultando la información más reciente...');
            } else {
                setLoadingTable('Cargando información...');
            }

            const response = await fetch('admin/ajax/requerimiento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: 'op=getAll'
            });

            const rawText = await response.text();
            let data;

            try {
                data = JSON.parse(rawText);
            } catch (jsonError) {
                console.error('Error parseando JSON:', jsonError, rawText);
                closeAlert();
                setErrorTable('La respuesta del servidor no es válida.');
                showErrorAlert('La respuesta del servidor no es válida. Revisa admin/ajax/requerimiento.php y Requerimiento::getAll().');
                return;
            }

            closeAlert();

            if (!data || !data.output) {
                setErrorTable('La respuesta del servidor no tiene la estructura esperada.');
                showErrorAlert('La respuesta del servidor no tiene la estructura esperada.');
                return;
            }

            if (data.output.valid !== true) {
                setErrorTable(data.output.message || 'No fue posible consultar la información.');
                showErrorAlert(data.output.message || 'No fue posible consultar la información.');
                return;
            }

            renderRows(data.output.response || []);
        } catch (error) {
            console.error('Error cargando requerimientos:', error);
            closeAlert();
            setErrorTable('Ocurrió un error al cargar los requerimientos.');
            showErrorAlert('Ocurrió un error al cargar los requerimientos.');
        }
    }

    async function procesarEstado(id, estado) {
        try {
            const isAprobado = estado === 'aprobado';

            const confirmado = await showConfirmAlert({
                title: isAprobado ? 'Aprobar requerimiento' : 'Rechazar requerimiento',
                text: isAprobado
                    ? 'Esta acción marcará el requerimiento como aprobado.'
                    : 'Esta acción marcará el requerimiento como rechazado.',
                confirmText: isAprobado ? 'Sí, aprobar' : 'Sí, rechazar',
                confirmColor: isAprobado ? '#10b981' : '#dc2626'
            });

            if (!confirmado) {
                return;
            }

            showLoadingAlert(
                isAprobado ? 'Aprobando requerimiento' : 'Rechazando requerimiento',
                'Guardando el cambio en el sistema...'
            );

            const body = new URLSearchParams();
            body.append('op', 'processEstado');
            body.append('id', id);
            body.append('estado_proceso', estado);

            const response = await fetch('admin/ajax/requerimiento.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: body.toString()
            });

            const rawText = await response.text();
            let data;

            try {
                data = JSON.parse(rawText);
            } catch (jsonError) {
                console.error('Error parseando JSON al procesar estado:', jsonError, rawText);
                closeAlert();
                showErrorAlert('La respuesta del servidor no es válida.');
                return;
            }

            closeAlert();

            if (!data || !data.output || data.output.valid !== true) {
                showErrorAlert(
                    (data && data.output && data.output.message)
                        ? data.output.message
                        : 'No fue posible actualizar el estado.'
                );
                return;
            }

            showSuccessAlert(data.output.message || 'Estado actualizado correctamente.');
            await cargarRequerimientos(false);
        } catch (error) {
            console.error('Error procesando estado:', error);
            closeAlert();
            showErrorAlert('Ocurrió un error al procesar el estado.');
        }
    }

    if (btnActualizar) {
        btnActualizar.addEventListener('click', function () {
            cargarRequerimientos(true);
        });
    }

    tbody.addEventListener('click', function (event) {
        const verMasBtn = event.target.closest('.btn-ver-mas');
        if (verMasBtn) {
            const texto = verMasBtn.getAttribute('data-text') || '';

            Swal.fire({
                title: 'Detalle completo',
                html: `
                    <div style="
                        text-align:left;
                        font-size:14px;
                        line-height:1.7;
                        color:#334155;
                        max-height:320px;
                        overflow:auto;
                        word-break:break-word;
                    ">
                        ${texto}
                    </div>
                `,
                width: 700,
                confirmButtonText: 'Cerrar',
                confirmButtonColor: '#2563eb'
            });
            return;
        }

        const btn = event.target.closest('button[data-id][data-estado]');
        if (!btn) return;

        const id = btn.getAttribute('data-id');
        const estado = btn.getAttribute('data-estado');

        if (!id || !estado) {
            showWarningAlert('No se encontró la información necesaria para procesar el registro.');
            return;
        }

        procesarEstado(id, estado);
    });

    document.addEventListener('DOMContentLoaded', function () {
        cargarRequerimientos(false);
    });
})();
</script>

</body>
</html>