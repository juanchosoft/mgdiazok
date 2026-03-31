<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view = SessionData::getPermission(73);
if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

$modulo = 'Subir Beneficiarios';
?>
<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
    <meta charset="UTF-8">
    <title>Subir Beneficiarios</title>

    <style>
        :root{
            --sb-primary:#2563eb;
            --sb-primary-2:#4f46e5;
            --sb-success:#10b981;
            --sb-danger:#dc2626;
            --sb-dark:#0f172a;
            --sb-text:#334155;
            --sb-muted:#64748b;
            --sb-border:#dbe4f0;
            --sb-shadow:0 20px 55px rgba(15,23,42,.09);
            --sb-shadow-strong:0 30px 80px rgba(15,23,42,.18);
            --sb-radius-xl:30px;
        }

        body{
            background:
                radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 20%),
                radial-gradient(circle at bottom right, rgba(16,185,129,.05), transparent 22%),
                linear-gradient(180deg, #f7fbff 0%, #f4f8ff 100%);
        }

        .sb-page-wrap{ padding-bottom:30px; }

        .sb-hero{
            position:relative;
            overflow:hidden;
            border-radius:32px;
            padding:34px;
            background:
                radial-gradient(circle at top right, rgba(96,165,250,.22), transparent 26%),
                radial-gradient(circle at bottom left, rgba(16,185,129,.16), transparent 26%),
                linear-gradient(135deg, #0b1220 0%, #162033 48%, #1d2b46 100%);
            color:#fff;
            box-shadow:var(--sb-shadow-strong);
            border:1px solid rgba(255,255,255,.08);
            margin-bottom:24px;
        }

        .sb-badge{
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

        .sb-hero-title{
            font-size:clamp(1.8rem, 3vw, 2.7rem);
            line-height:1.05;
            font-weight:900;
            letter-spacing:-.04em;
            margin-bottom:12px;
            color:rgba(255,255,255,.78);
        }

        .sb-hero-text{
            color:rgba(255,255,255,.78);
            max-width:760px;
            margin:0;
            font-size:1rem;
        }

        .sb-card{
            position:relative;
            border-radius:var(--sb-radius-xl);
            background:rgba(255,255,255,.95);
            border:1px solid rgba(219,228,240,.95);
            box-shadow:var(--sb-shadow);
            overflow:hidden;
            margin-bottom:24px;
        }

        .sb-card::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:5px;
            background:linear-gradient(90deg, var(--sb-primary), var(--sb-primary-2), var(--sb-success));
        }

        .sb-card-header{ padding:26px 28px 10px; }

        .sb-card-title{
            margin:0 0 6px 0;
            color:var(--sb-dark);
            font-weight:900;
            font-size:1.35rem;
        }

        .sb-card-subtitle{
            color:var(--sb-muted);
            margin:0;
            font-size:.95rem;
        }

        .sb-card-body{ padding:18px 28px 28px; }

        .sb-table-wrap{
            border-radius:22px;
            overflow:auto;
            border:1px solid #edf2f8;
            background:#fff;
        }

        .sb-table{
            width:100%;
            border-collapse:collapse;
            min-width:1300px;
        }

        .sb-table thead th{
            background:linear-gradient(135deg, #0f172a, #162033);
            color:#fff;
            border:none;
            font-size:.75rem;
            font-weight:800;
            text-transform:uppercase;
            padding:11px 12px;
            white-space:nowrap;
            text-align:left;
            line-height:1.15;
        }

        .sb-table tbody td{
            padding:9px 12px;
            vertical-align:top;
            border-bottom:1px solid #edf2f8;
            color:var(--sb-text);
            font-size:12px;
            line-height:1.35;
        }

        .sb-table tbody tr:hover{
            background:#f8fbff;
        }

        .sb-table tbody td strong{
            font-size:12px;
        }

        .sb-btn-primary,
        .sb-btn-secondary,
        .sb-btn-success{
            border:none;
            border-radius:10px;
            padding:7px 11px;
            font-weight:800;
            cursor:pointer;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:6px;
            transition:all .2s ease;
            font-size:.76rem;
            line-height:1.2;
        }

        .sb-btn-primary{
            color:#fff;
            background:linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
            box-shadow:0 12px 24px rgba(37,99,235,.22);
        }

        .sb-btn-secondary{
            background:#eef4ff;
            color:#1e3a8a;
        }

        .sb-btn-success{
            background:#e8fff2;
            color:#047857;
            border:1px solid #b7f0cf;
        }

        .sb-doc-btn{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:5px 9px;
            border-radius:999px;
            background:#f5f9ff;
            color:#2563eb;
            font-size:.73rem;
            font-weight:800;
            text-decoration:none;
            border:1px solid rgba(37,99,235,.18);
        }

        .sb-empty{
            text-align:center;
            padding:34px 18px !important;
            color:var(--sb-muted) !important;
            font-weight:600;
        }

        .sb-loading{
            color:#475569 !important;
        }

        .sb-actions{
            display:flex;
            flex-direction:column;
            gap:6px;
            align-items:flex-start;
        }

        .sb-actions .sb-btn-primary,
        .sb-actions .sb-btn-success{
            min-width:120px;
            justify-content:center;
            text-align:center;
        }

        .sb-mini{
            display:block;
            max-width:190px;
            white-space:normal;
            word-break:break-word;
            overflow-wrap:anywhere;
            line-height:1.35;
            font-size:12px;
        }

        .sb-col-id{
            min-width:90px;
            width:90px;
        }

        .sb-col-req-id{
            min-width:110px;
            width:110px;
        }

        .sb-col-secretaria{
            min-width:110px;
            width:110px;
        }

        .sb-col-departamento{
            min-width:120px;
            width:120px;
        }

        .sb-col-municipio{
            min-width:220px;
            width:220px;
            max-width:220px;
        }

        .sb-col-requerimiento{
            min-width:140px;
            width:140px;
            max-width:140px;
        }

        .sb-col-documento{
            min-width:120px;
            width:120px;
        }

        .sb-col-detalle{
            min-width:140px;
            width:140px;
            max-width:140px;
        }

        .sb-col-fecha{
            min-width:120px;
            width:120px;
        }

        .sb-col-acciones{
            min-width:150px;
            width:150px;
        }

        .sb-municipios-preview{
            display:block;
            max-width:220px;
            line-height:1.32;
            color:var(--sb-text);
        }

        .sb-municipios-box{
            display:-webkit-box;
            -webkit-line-clamp:3;
            -webkit-box-orient:vertical;
            overflow:hidden;
            white-space:normal;
            word-break:break-word;
            overflow-wrap:anywhere;
        }

        .sb-municipios-preview.expandido .sb-municipios-box{
            display:block;
            -webkit-line-clamp:unset;
            overflow:visible;
        }

        .sb-btn-ver-mas{
            border:none;
            background:transparent;
            color:#2563eb;
            font-weight:700;
            font-size:.72rem;
            cursor:pointer;
            padding:0;
            margin-top:4px;
            line-height:1.2;
        }

        .sb-btn-ver-mas:hover{
            text-decoration:underline;
        }

        .swal2-html-container .sb-modal-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:16px;
            margin-top:8px;
            text-align:left;
        }

        .swal2-html-container .sb-modal-full{
            grid-column:1 / -1;
        }

        .swal2-html-container .sb-modal-box{
            border:1px solid #dbe4f0;
            border-radius:12px;
            background:#f8fbff;
            padding:12px;
        }

        .swal2-html-container .sb-modal-label{
            font-weight:800;
            color:#0f172a;
            margin-bottom:6px;
            display:block;
            font-size:.9rem;
        }

        .swal2-html-container textarea,
        .swal2-html-container input[type="file"]{
            width:100%;
            border:1px solid #dbe4f0;
            border-radius:12px;
            padding:12px;
            font-size:.94rem;
            box-sizing:border-box;
        }

        @media (max-width: 991.98px){
            .sb-hero{padding:24px;}
            .sb-card-header,.sb-card-body{padding-left:18px;padding-right:18px;}
            .sb-col-municipio{
                min-width:200px;
                width:200px;
                max-width:200px;
            }
            .sb-municipios-preview{
                max-width:200px;
            }
        }
    </style>
</head>

<body>
<main class="main" id="top">
    <?php include './admin/include/navbar.php'; ?>
    <?php include './admin/include/header.php'; ?>

    <div class="content">
        <?php include 'admin/include/submenu_candidatos.php'; ?>

        <div class="sb-page-wrap">
            <div class="col-12 col-xxl-11 mx-auto">

                <div class="sb-hero">
                    <div class="sb-badge">
                        <i class="uil uil-users-alt"></i>
                        Carga de beneficiarios por entrega
                    </div>
                    <h1 class="sb-hero-title">Subir beneficiarios</h1>
                    <p class="sb-hero-text">
                        Consulta las entregas registradas y, según la secretaría, el municipio y el requerimiento, descarga la plantilla y carga el archivo de beneficiarios.
                    </p>
                </div>

                <div class="sb-card">
                    <div class="sb-card-header">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h3 class="sb-card-title">Entregas registradas</h3>
                                <p class="sb-card-subtitle">Cada fila permite descargar la plantilla y subir el archivo de beneficiarios correspondiente a esa entrega.</p>
                            </div>

                            <div class="d-flex gap-2 flex-wrap">
                                <a href="admin/ajax/beneficiarios_plantilla.php" class="sb-btn-secondary">
                                    <i class="uil uil-download-alt"></i>
                                    Descargar plantilla
                                </a>

                                <button type="button" class="sb-btn-primary" id="btnActualizarEntregas">
                                    <i class="uil uil-sync"></i>
                                    Actualizar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sb-card-body pt-0">
                        <div class="sb-table-wrap">
                            <table class="sb-table">
                                <thead>
                                    <tr>
                                        <th class="sb-col-id"># Entrega</th>
                                        <th class="sb-col-req-id"># Requerimiento</th>
                                        <th class="sb-col-secretaria">Secretaría</th>
                                        <th class="sb-col-departamento">Departamento</th>
                                        <th class="sb-col-municipio">Municipio</th>
                                        <th class="sb-col-requerimiento">Requerimiento</th>
                                        <th class="sb-col-documento">Documento</th>
                                        <th class="sb-col-detalle">Detalle entrega</th>
                                        <th class="sb-col-fecha">Fecha entrega</th>
                                        <th class="sb-col-acciones">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodySubirBeneficiarios">
                                    <tr>
                                        <td colspan="10" class="sb-empty sb-loading">Cargando información...</td>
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

    const tbody = document.getElementById('tbodySubirBeneficiarios');
    const btnActualizar = document.getElementById('btnActualizarEntregas');

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function truncateText(text, length = 70) {
        if (!text) return '';
        const clean = text.toString().trim();
        if (clean.length <= length) {
            return escapeHtml(clean);
        }
        return escapeHtml(clean.substring(0, length)) + '...';
    }

    function renderMunicipios(text, previewLength = 140) {
        if (!text) return '<span class="text-muted">Sin municipio</span>';

        const cleanText = text.toString().trim();
        const needsButton = cleanText.length > previewLength;

        return `
            <div class="sb-municipios-preview ${needsButton ? '' : 'expandido'}">
                <div class="sb-municipios-box">${escapeHtml(cleanText)}</div>
                ${needsButton ? '<button type="button" class="sb-btn-ver-mas btn-toggle-municipios">Ver más</button>' : ''}
            </div>
        `;
    }

    function showLoadingAlert(title = 'Procesando...', text = 'Por favor espera un momento.') {
        Swal.fire({
            title,
            text,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showConfirmButton: false,
            didOpen: () => Swal.showLoading()
        });
    }

    function closeAlert() {
        Swal.close();
    }

    function showSuccessAlert(message) {
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: message,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#2563eb'
        });
    }

    function showErrorAlert(message) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message,
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#dc2626'
        });
    }

    function setLoadingTable(message) {
        tbody.innerHTML = `
            <tr>
                <td colspan="10" class="sb-empty sb-loading">${escapeHtml(message)}</td>
            </tr>
        `;
    }

    function renderRows(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" class="sb-empty">No hay entregas registradas actualmente.</td>
                </tr>
            `;
            return;
        }

        let html = '';

        rows.forEach(function (row) {
            let documento = '<span class="text-muted">Sin documento</span>';

            if (row.documento_ruta && row.documento_ruta !== '') {
                documento = `
                    <a href="${escapeHtml(row.documento_ruta)}" target="_blank" class="sb-doc-btn">
                        Ver documento
                    </a>
                `;
            }

            html += `
                <tr>
                    <td class="sb-col-id"><strong>${escapeHtml(row.id)}</strong></td>
                    <td class="sb-col-req-id">${escapeHtml(row.tbl_requerimiento_id || row.id || '')}</td>
                    <td class="sb-col-secretaria">${escapeHtml(row.secretaria || '')}</td>
                    <td class="sb-col-departamento">${escapeHtml(row.departamento || row.tbl_departamento_id || '')}</td>
                    <td class="sb-col-municipio">${renderMunicipios(row.municipios || row.municipio || '')}</td>
                    <td class="sb-col-requerimiento"><div class="sb-mini">${truncateText(row.requerimiento, 90)}</div></td>
                    <td class="sb-col-documento">${documento}</td>
                    <td class="sb-col-detalle"><div class="sb-mini">${truncateText(row.entrega_detallada || 'Entrega registrada', 90)}</div></td>
                    <td class="sb-col-fecha">${escapeHtml(row.fecha_proceso || row.dtcreate || '')}</td>
                    <td class="sb-col-acciones">
                        <div class="sb-actions">
                            <a href="admin/ajax/beneficiarios_export.php?entrega_id=${encodeURIComponent(row.id)}" class="sb-btn-success">
                                <i class="uil uil-file-download-alt"></i>
                                Descargar beneficiarios
                            </a>

                            <button type="button"
                                class="sb-btn-primary btn-subir-beneficiarios"
                                data-entrega-id="${escapeHtml(row.id)}"
                                data-requerimiento-id="${escapeHtml(row.tbl_requerimiento_id || row.id || '')}"
                                data-secretaria-id="${escapeHtml(row.tbl_secretaria_id || '')}"
                                data-secretaria="${escapeHtml(row.secretaria || '')}"
                                data-departamento-id="${escapeHtml(row.tbl_departamento_id || '')}"
                                data-departamento="${escapeHtml(row.departamento || '')}"
                                data-municipio-id="${escapeHtml(row.municipios_ids || row.tbl_municipio_id || '')}"
                                data-municipio="${escapeHtml(row.municipios || row.municipio || '')}"
                                data-requerimiento="${escapeHtml(row.requerimiento || '')}">
                                <i class="uil uil-upload"></i>
                                Subir beneficiarios
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    }

    async function cargarEntregas() {
        try {
            setLoadingTable('Cargando información...');

            const response = await fetch('admin/ajax/entregas.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: 'op=getRequerimientosAprobados'
            });

            const rawText = await response.text();
            console.log('Respuesta subir beneficiarios:', rawText);

            let data;

            try {
                data = JSON.parse(rawText);
            } catch (jsonError) {
                console.error('Error parseando JSON:', jsonError, rawText);
                showErrorAlert('La respuesta del servidor no es válida.');
                setLoadingTable('La respuesta del servidor no es válida.');
                return;
            }

            if (!data || !data.output || data.output.valid !== true) {
                showErrorAlert((data && data.output && data.output.message) ? data.output.message : 'No fue posible consultar las entregas.');
                setLoadingTable((data && data.output && data.output.message) ? data.output.message : 'No fue posible consultar las entregas.');
                return;
            }

            renderRows(data.output.response || []);
        } catch (error) {
            console.error('Error cargando entregas:', error);
            showErrorAlert('Ocurrió un error al cargar las entregas.');
            setLoadingTable('Ocurrió un error al cargar las entregas.');
        }
    }

    function parseCSV(text) {
        const lines = text.split(/\r?\n/).filter(line => line.trim() !== '');
        if (lines.length < 2) {
            throw new Error('El archivo no contiene filas suficientes.');
        }

        const delimiter = lines[0].includes(';') ? ';' : ',';
        const headers = lines[0].split(delimiter).map(h => h.trim().toLowerCase());

        const required = ['cc', 'nombre', 'celular'];

        required.forEach(field => {
            if (!headers.includes(field)) {
                throw new Error('La plantilla no contiene la columna obligatoria: ' + field);
            }
        });

        const rows = [];

        for (let i = 1; i < lines.length; i++) {
            const cols = lines[i].split(delimiter);
            if (cols.every(col => col.trim() === '')) continue;

            const row = {};
            headers.forEach((header, idx) => {
                row[header] = (cols[idx] || '').trim();
            });
            rows.push(row);
        }

        return rows;
    }

    async function abrirModalSubida(dataset) {
        const result = await Swal.fire({
            title: 'Subir beneficiarios',
            width: 900,
            showCancelButton: true,
            confirmButtonText: 'Procesar archivo',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#2563eb',
            html: `
                <div class="sb-modal-grid">
                    <div class="sb-modal-box">
                        <span class="sb-modal-label">Secretaría</span>
                        ${escapeHtml(dataset.secretaria || '')}
                    </div>

                    <div class="sb-modal-box">
                           <span class="sb-modal-label">Requerimiento</span>
                         ${escapeHtml(dataset.requerimiento || '')}
                    </div>

                  
                    <div class="sb-modal-box sb-modal-full">
                        <span class="sb-modal-label">Archivo de beneficiarios</span>
                        <input type="file" id="swal_archivo_beneficiarios" accept=".csv,.txt">
                    </div>
                </div>
            `,
            preConfirm: async () => {
                const fileInput = document.getElementById('swal_archivo_beneficiarios');

                if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                    Swal.showValidationMessage('Debes seleccionar un archivo.');
                    return false;
                }

                try {
                    const text = await fileInput.files[0].text();
                    const rows = parseCSV(text);

                    return {
                        rows: rows.map(function (row) {
                            row.secretaria_entrega = dataset.secretaria || '';
                            row.departamento_entrega = dataset.departamento || '';
                            row.municipio_entrega = dataset.municipio || '';
                            return row;
                        })
                    };
                } catch (error) {
                    Swal.showValidationMessage(error.message || 'No se pudo procesar el archivo.');
                    return false;
                }
            }
        });

        if (!result.isConfirmed) {
            return;
        }

        try {
            showLoadingAlert('Guardando beneficiarios', 'Validando y registrando la información...');

            const body = new URLSearchParams();
            body.append('op', 'saveRows');
            body.append('tbl_entrega_id', dataset.entregaId || '');
            body.append('tbl_requerimiento_id', dataset.requerimientoId || '');
            body.append('tbl_secretaria_id', dataset.secretariaId || '');
            body.append('tbl_departamento_id', dataset.departamentoId || '');
            body.append('tbl_municipio_id', dataset.municipioId || '');
            body.append('rows_json', JSON.stringify(result.value.rows || []));

            const response = await fetch('admin/ajax/beneficiarios.php', {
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
                console.error('Error parseando JSON:', jsonError, rawText);
                closeAlert();
                showErrorAlert('La respuesta del servidor no es válida.');
                return;
            }

            closeAlert();

            if (!data || !data.output || data.output.valid !== true) {
                showErrorAlert((data && data.output && data.output.message) ? data.output.message : 'No fue posible guardar los beneficiarios.');
                return;
            }

            const res = data.output.response || {};
            const insertados = res.insertados || 0;
            const omitidos = res.omitidos || [];

            let html = `<div style="text-align:left">
                <p style="margin-bottom:10px">
                    <strong>✅ Insertados:</strong> ${insertados}
                </p>`;

            if (omitidos.length > 0) {
                html += `<p style="margin-bottom:8px"><strong>⚠️ Omitidos (${omitidos.length}):</strong></p>
                <div style="max-height:220px;overflow-y:auto;border:1px solid #dbe4f0;border-radius:10px;padding:8px">
                <table style="width:100%;font-size:.85rem;border-collapse:collapse">
                    <thead>
                        <tr style="background:#f1f5f9">
                            <th style="padding:6px 8px;text-align:left">Fila</th>
                            <th style="padding:6px 8px;text-align:left">Cédula</th>
                            <th style="padding:6px 8px;text-align:left">Nombre</th>
                            <th style="padding:6px 8px;text-align:left">Motivo</th>
                        </tr>
                    </thead>
                    <tbody>`;

                omitidos.forEach(o => {
                    html += `<tr style="border-top:1px solid #f1f5f9">
                        <td style="padding:5px 8px">${escapeHtml(String(o.fila))}</td>
                        <td style="padding:5px 8px">${escapeHtml(String(o.cc))}</td>
                        <td style="padding:5px 8px">${escapeHtml(String(o.nombre))}</td>
                        <td style="padding:5px 8px;color:#b45309">${escapeHtml(String(o.motivo))}</td>
                    </tr>`;
                });

                html += `</tbody></table></div>`;
            }

            html += `</div>`;

            Swal.fire({
                icon: insertados > 0 ? 'success' : 'warning',
                title: 'Resultado del proceso',
                html,
                width: 700,
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#2563eb'
            });
        } catch (error) {
            console.error('Error guardando beneficiarios:', error);
            closeAlert();
            showErrorAlert('Ocurrió un error al guardar los beneficiarios.');
        }
    }

    if (btnActualizar) {
        btnActualizar.addEventListener('click', cargarEntregas);
    }

    tbody.addEventListener('click', function (event) {
        const toggleBtn = event.target.closest('.btn-toggle-municipios');
        if (toggleBtn) {
            const container = toggleBtn.closest('.sb-municipios-preview');
            if (container) {
                container.classList.toggle('expandido');
                toggleBtn.textContent = container.classList.contains('expandido') ? 'Ver menos' : 'Ver más';
            }
            return;
        }

        const btn = event.target.closest('.btn-subir-beneficiarios');
        if (!btn) return;

        abrirModalSubida({
            entregaId: btn.dataset.entregaId,
            requerimientoId: btn.dataset.requerimientoId,
            secretariaId: btn.dataset.secretariaId,
            secretaria: btn.dataset.secretaria,
            departamentoId: btn.dataset.departamentoId,
            departamento: btn.dataset.departamento,
            municipioId: btn.dataset.municipioId,
            municipio: btn.dataset.municipio,
            requerimiento: btn.dataset.requerimiento
        });
    });

    document.addEventListener('DOMContentLoaded', cargarEntregas);
})();
</script>

</body>
</html>