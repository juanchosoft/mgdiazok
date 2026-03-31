<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view = SessionData::getPermission(73);
$create = SessionData::getPermission(74);

if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

$modulo = 'Entregas';
?>
<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
    <meta charset="UTF-8">
    <title>Entregas</title>

    <style>
        :root{
            --en-primary:#2563eb;
            --en-primary-2:#4f46e5;
            --en-success:#10b981;
            --en-dark:#0f172a;
            --en-text:#334155;
            --en-muted:#64748b;
            --en-border:#dbe4f0;
            --en-shadow:0 20px 55px rgba(15,23,42,.09);
            --en-shadow-strong:0 30px 80px rgba(15,23,42,.18);
            --en-radius-xl:30px;
        }

        body{
            background:
                radial-gradient(circle at top left, rgba(37,99,235,.06), transparent 20%),
                radial-gradient(circle at bottom right, rgba(16,185,129,.05), transparent 22%),
                linear-gradient(180deg, #f7fbff 0%, #f4f8ff 100%);
        }

        .en-page-wrap{ padding-bottom:30px; }

        .en-hero{
            position:relative;
            overflow:hidden;
            border-radius:32px;
            padding:34px;
            background:
                radial-gradient(circle at top right, rgba(96,165,250,.22), transparent 26%),
                radial-gradient(circle at bottom left, rgba(16,185,129,.16), transparent 26%),
                linear-gradient(135deg, #0b1220 0%, #162033 48%, #1d2b46 100%);
            color:#fff;
            box-shadow:var(--en-shadow-strong);
            border:1px solid rgba(255,255,255,.08);
            margin-bottom:24px;
        }

        .en-badge{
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

        .en-hero-title{
            font-size:clamp(1.8rem, 3vw, 2.7rem);
            line-height:1.05;
            font-weight:900;
            letter-spacing:-.04em;
            margin-bottom:12px;
            color:rgba(255,255,255,.78);
        }

        .en-hero-text{
            color:rgba(255,255,255,.78);
            max-width:760px;
            margin:0;
            font-size:1rem;
        }

        .en-card{
            position:relative;
            border-radius:var(--en-radius-xl);
            background:rgba(255,255,255,.95);
            border:1px solid rgba(219,228,240,.95);
            box-shadow:var(--en-shadow);
            overflow:hidden;
            margin-bottom:24px;
        }

        .en-card::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            width:100%;
            height:5px;
            background:linear-gradient(90deg, var(--en-primary), var(--en-primary-2), var(--en-success));
        }

        .en-card-header{ padding:26px 28px 10px; }

        .en-card-title{
            margin:0 0 6px 0;
            color:var(--en-dark);
            font-weight:900;
            font-size:1.35rem;
        }

        .en-card-subtitle{
            color:var(--en-muted);
            margin:0;
            font-size:.95rem;
        }

        .en-card-body{ padding:18px 28px 28px; }

        .en-btn-primary,
        .en-btn-secondary{
            border:none;
            border-radius:10px;
            padding:7px 11px;
            font-weight:800;
            cursor:pointer;
            transition:all .2s ease;
            font-size:.78rem;
            line-height:1.2;
        }

        .en-btn-primary{
            color:#fff;
            background:linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
            box-shadow:0 12px 24px rgba(37,99,235,.22);
        }

        .en-btn-secondary{
            background:#eef4ff;
            color:#1e3a8a;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            gap:6px;
            border:1px solid #dbe7ff;
        }

        .en-table-wrap{
            border-radius:22px;
            overflow:auto;
            border:1px solid #edf2f8;
            background:#fff;
        }

        .en-table{
            width:100%;
            border-collapse:collapse;
            min-width:1200px;
        }

        .en-table thead th{
            background:linear-gradient(135deg, #0f172a, #162033);
            color:#fff;
            border:none;
            font-size:.76rem;
            font-weight:800;
            text-transform:uppercase;
            padding:11px 12px;
            white-space:nowrap;
            text-align:left;
            line-height:1.15;
        }

        .en-table tbody td{
            padding:9px 12px;
            vertical-align:top;
            border-bottom:1px solid #edf2f8;
            color:var(--en-text);
            font-size:12px;
            line-height:1.35;
        }

        .en-table tbody tr:hover{
            background:#f8fbff;
        }

        .en-table tbody td strong{
            font-size:12px;
        }

        .en-col-secretaria{
            min-width:110px;
            width:110px;
        }

        .en-col-departamento{
            min-width:110px;
            width:110px;
        }

        .en-col-municipio{
            min-width:340px;
            width:340px;
            max-width:340px;
        }

        .en-col-requerimiento{
            min-width:220px;
            width:220px;
            max-width:220px;
        }

        .en-col-documento{
            min-width:120px;
            width:120px;
        }

        .en-col-fecha{
            min-width:150px;
            width:150px;
        }

        .en-col-acciones{
            min-width:145px;
            width:145px;
        }

        .en-doc-btn{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:5px 9px;
            border-radius:999px;
            background:#f5f9ff;
            color:var(--en-primary);
            font-size:.74rem;
            font-weight:800;
            text-decoration:none;
            border:1px solid rgba(37,99,235,.18);
        }

        .en-empty{
            text-align:center;
            padding:34px 18px !important;
            color:var(--en-muted) !important;
            font-weight:600;
        }

        .en-top-actions{
            display:flex;
            gap:12px;
            flex-wrap:wrap;
            align-items:center;
        }

        .en-modal-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:16px;
            margin-top:16px;
        }

        .en-field{
            display:flex;
            flex-direction:column;
            gap:6px;
        }

      
        .en-field input,
 .en-field textarea{
    min-height:120px;
    resize:vertical;
    font-size:.90rem;
}

.en-mini-card{
    background:#f8fbff;
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:10px 12px;
    min-height:54px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.en-mini-card strong{
    display:block;
    color:#0f172a;
    margin-bottom:0;
    font-size:.95rem;
    line-height:1.35;
    text-align:center;
    word-break:break-word;
    overflow-wrap:anywhere;
    width:100%;
}

.en-mini-card-scroll{
    min-height:54px;
    max-height:240px;
    overflow:auto;
    align-items:flex-start;
    justify-content:flex-start;
    padding:12px;
}

.en-mini-card-scroll strong{
    text-align:left;
    font-size:.82rem;
    line-height:1.55;
    font-weight:700;
}

.en-modal-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
    margin-top:16px;
}

.en-field label{
    font-weight:800;
    color:#0f172a;
    font-size:.84rem;
    text-align:center;
}



.swal2-popup .en-doc-btn{
    font-size:.74rem;
    padding:6px 10px;
}
        .en-field textarea{
            min-height:140px;
            resize:vertical;
        }

        .en-field-full{
            grid-column:1 / -1;
        }

  

        .en-municipios-preview{
            display:block;
            max-width:340px;
            line-height:1.32;
            color:var(--en-text);
        }

        .en-municipios-box{
            display:-webkit-box;
            -webkit-line-clamp:3;
            -webkit-box-orient:vertical;
            overflow:hidden;
            white-space:normal;
            word-break:break-word;
            overflow-wrap:anywhere;
        }

        .en-municipios-preview.expandido .en-municipios-box{
            display:block;
            -webkit-line-clamp:unset;
            overflow:visible;
        }

        .en-requerimiento-preview{
            display:block;
            white-space:normal;
            word-break:break-word;
            overflow-wrap:anywhere;
            line-height:1.35;
        }

        .en-btn-ver-mas{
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

        .en-btn-ver-mas:hover{
            text-decoration:underline;
        }

        .en-action-group{
            display:flex;
            flex-direction:column;
            gap:5px;
            align-items:flex-start;
        }

        .en-action-group .en-btn-primary,
        .en-action-group .en-btn-secondary{
            min-width:100px;
            justify-content:center;
            text-align:center;
        }

        @media (max-width: 991.98px){
            .en-hero{padding:24px;}
            .en-card-header,.en-card-body{padding-left:18px;padding-right:18px;}
            .en-modal-grid{grid-template-columns:1fr;}
            .en-col-municipio{
                min-width:260px;
                width:260px;
                max-width:260px;
            }
            .en-municipios-preview{
                max-width:260px;
            }
        }
    </style>
</head>

<body>
<main class="main" id="top">
    <?php include './admin/include/navbar.php'; ?>
    <?php include './admin/include/header.php'; ?>

    <div class="content">
        <div class="en-page-wrap">
            <div class="col-12 col-xxl-11 mx-auto">

                <div class="en-hero">
                    <div class="en-badge">
                        <i class="uil uil-truck"></i>
                        Gestión de entregas
                    </div>
                    <h1 class="en-hero-title">Entregas de requerimientos aprobados</h1>
                    <p class="en-hero-text">
                        Consulta los requerimientos aprobados, registra la entrega con fotografías, descripción detallada y genera la carta oficial de entrega.
                    </p>
                </div>

                <div class="en-card">
                    <div class="en-card-header">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <h3 class="en-card-title">Requerimientos aprobados</h3>
                                <p class="en-card-subtitle">Selecciona un registro y genera su entrega formal.</p>
                            </div>

                            <div class="en-top-actions">
                                <button type="button" class="en-btn-primary" id="btnActualizarEntregas">
                                    <i class="uil uil-sync"></i> Actualizar
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="en-card-body pt-0">
                        <div class="en-table-wrap">
                            <table class="en-table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th class="en-col-secretaria">Secretaría</th>
                                        <th class="en-col-departamento">Departamento</th>
                                        <th class="en-col-municipio">Municipio</th>
                                        <th class="en-col-requerimiento">Requerimiento</th>
                                        <th class="en-col-documento">Documento</th>
                                        <th class="en-col-fecha">Fecha aprobación</th>
                                        <th class="en-col-acciones">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyEntregas">
                                    <tr>
                                        <td colspan="8" class="en-empty">Cargando información...</td>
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

    const tbody = document.getElementById('tbodyEntregas');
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

    function setLoading(message) {
        tbody.innerHTML = `<tr><td colspan="8" class="en-empty">${escapeHtml(message)}</td></tr>`;
    }

    function renderMunicipios(text, previewLength = 160) {
        if (!text) return '<span class="text-muted">Sin municipio</span>';

        const cleanText = text.toString().trim();
        const needsButton = cleanText.length > previewLength;

        return `
            <div class="en-municipios-preview ${needsButton ? '' : 'expandido'}">
                <div class="en-municipios-box">${escapeHtml(cleanText)}</div>
                ${needsButton ? '<button type="button" class="en-btn-ver-mas btn-toggle-municipios">Ver más</button>' : ''}
            </div>
        `;
    }

    function renderRows(rows) {
        if (!Array.isArray(rows) || rows.length === 0) {
            tbody.innerHTML = `<tr><td colspan="8" class="en-empty">No hay requerimientos aprobados disponibles.</td></tr>`;
            return;
        }

        let html = '';

        rows.forEach(function (row) {
            let documento = '<span class="text-muted">Sin documento</span>';

            if (row.documento_ruta) {
                documento = `<a href="${escapeHtml(row.documento_ruta)}" target="_blank" class="en-doc-btn">Ver documento</a>`;
            }

            html += `
                <tr>
                    <td><strong>${escapeHtml(row.id)}</strong></td>
                    <td class="en-col-secretaria">${escapeHtml(row.secretaria || '')}</td>
                    <td class="en-col-departamento">${escapeHtml(row.departamento || '')}</td>
                    <td class="en-col-municipio">
                        ${renderMunicipios(row.municipios || '')}
                    </td>
                    <td class="en-col-requerimiento">
                        <div class="en-requerimiento-preview">${escapeHtml(row.requerimiento || '')}</div>
                    </td>
                    <td class="en-col-documento">${documento}</td>
                    <td class="en-col-fecha">${escapeHtml(row.fecha_proceso || '')}</td>
                    <td class="en-col-acciones">
                        <div class="en-action-group">
                            <button type="button" class="en-btn-primary btn-registrar-entrega"
                                data-id="${escapeHtml(row.id)}"
                                data-secretaria-id="${escapeHtml(row.tbl_secretaria_id)}"
                                data-secretaria="${escapeHtml(row.secretaria || '')}"
                                data-departamento-id="${escapeHtml(row.tbl_departamento_id || '')}"
                                data-departamento="${escapeHtml(row.departamento || '')}"
                                data-municipios-ids="${escapeHtml(row.municipios_ids || '')}"
                                data-municipios="${escapeHtml(row.municipios || '')}"
                                data-requerimiento="${escapeHtml(row.requerimiento || '')}"
                                data-documento="${escapeHtml(row.documento_ruta || '')}">
                                Registrar entrega
                            </button>

                            <a href="admin/pdf/entrega_carta.php?id=${escapeHtml(row.id)}" target="_blank" class="en-btn-secondary">
                                Exportar carta
                            </a>
                        </div>
                    </td>
                </tr>
            `;
        });

        tbody.innerHTML = html;
    }

    async function cargarRequerimientosAprobados() {
        try {
            setLoading('Cargando información...');

            const response = await fetch('admin/ajax/entregas.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: 'op=getRequerimientosAprobados'
            });

            const raw = await response.text();
            const data = JSON.parse(raw);

            if (!data || !data.output || data.output.valid !== true) {
                tbody.innerHTML = `<tr><td colspan="8" class="en-empty">No fue posible consultar la información.</td></tr>`;
                return;
            }

            renderRows(data.output.response || []);
        } catch (error) {
            console.error(error);
            tbody.innerHTML = `<tr><td colspan="8" class="en-empty">Ocurrió un error al consultar los requerimientos aprobados.</td></tr>`;
        }
    }

    async function abrirModalEntrega(dataset) {
        const html = `
            <div class="en-modal-grid">
                <div class="en-field">
                    <label>Secretaría</label>
                    <div class="en-mini-card"><strong>${dataset.secretaria || ''}</strong></div>
                </div>

                <div class="en-field">
                    <label>Municipios</label>
                    <div class="en-mini-card"><strong>${dataset.municipios || ''}</strong></div>
                </div>

                <div class="en-field en-field-full">
                    <label>Requerimiento</label>
                    <div class="en-mini-card"><strong>${dataset.requerimiento || ''}</strong></div>
                </div>

                <div class="en-field en-field-full">
                    <label>Documento</label>
                    <div class="en-mini-card">
                        ${dataset.documento ? `<a href="${dataset.documento}" target="_blank" class="en-doc-btn">Ver documento</a>` : 'Sin documento'}
                    </div>
                </div>

                <div class="en-field en-field-full">
                    <label for="swal-entrega-detallada">Entrega detallada</label>
                    <textarea id="swal-entrega-detallada" placeholder="Describe detalladamente la entrega realizada..."></textarea>
                </div>

                <div class="en-field en-field-full">
                    <label for="swal-fotos">Fotos de entrega (máximo 6)</label>
                    <input type="file" id="swal-fotos" accept=".jpg,.jpeg,.png,.webp" multiple>
                </div>
            </div>
        `;

        const result = await Swal.fire({
            title: 'Registrar entrega',
            html: html,
            width: 900,
            showCancelButton: true,
            confirmButtonText: 'Guardar entrega',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#2563eb',
            preConfirm: () => {
                const entregaDetallada = document.getElementById('swal-entrega-detallada').value.trim();
                const fotosInput = document.getElementById('swal-fotos');
                const fotos = fotosInput.files;

                if (entregaDetallada === '') {
                    Swal.showValidationMessage('La entrega detallada es obligatoria.');
                    return false;
                }

                if (fotos.length > 6) {
                    Swal.showValidationMessage('Solo se permiten máximo 6 fotos.');
                    return false;
                }

                return {
                    entrega_detallada: entregaDetallada,
                    fotos: fotos
                };
            }
        });

        if (!result.isConfirmed) {
            return;
        }

        try {
            Swal.fire({
                title: 'Guardando entrega',
                text: 'Por favor espera...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const formData = new FormData();
            formData.append('op', 'save');
            formData.append('tbl_requerimiento_id', dataset.id || '');
            formData.append('tbl_secretaria_id', dataset.secretariaId || '');
            formData.append('tbl_departamento_id', dataset.departamentoId || '');
            formData.append('tbl_municipio_id', dataset.municipiosIds || '');
            formData.append('requerimiento', dataset.requerimiento || '');
            formData.append('documento_ruta', dataset.documento || '');
            formData.append('entrega_detallada', result.value.entrega_detallada);

            for (let i = 0; i < result.value.fotos.length; i++) {
                formData.append('fotos[]', result.value.fotos[i]);
            }

            const response = await fetch('admin/ajax/entregas.php', {
                method: 'POST',
                body: formData
            });

            const raw = await response.text();
            const data = JSON.parse(raw);

            Swal.close();

            if (!data || !data.output || data.output.valid !== true) {
                Swal.fire('Error', (data && data.output && data.output.message) ? data.output.message : 'No fue posible guardar la entrega.', 'error');
                return;
            }

            Swal.fire('Éxito', data.output.message || 'Entrega guardada correctamente.', 'success');
            cargarRequerimientosAprobados();
        } catch (error) {
            console.error(error);
            Swal.close();
            Swal.fire('Error', 'Ocurrió un error al guardar la entrega.', 'error');
        }
    }

    if (btnActualizar) {
        btnActualizar.addEventListener('click', cargarRequerimientosAprobados);
    }

    tbody.addEventListener('click', function (event) {
        const toggleBtn = event.target.closest('.btn-toggle-municipios');
        if (toggleBtn) {
            const container = toggleBtn.closest('.en-municipios-preview');
            if (container) {
                container.classList.toggle('expandido');
                toggleBtn.textContent = container.classList.contains('expandido') ? 'Ver menos' : 'Ver más';
            }
            return;
        }

        const btn = event.target.closest('.btn-registrar-entrega');
        if (!btn) return;

        abrirModalEntrega({
            id: btn.dataset.id,
            secretariaId: btn.dataset.secretariaId,
            secretaria: btn.dataset.secretaria,
            departamentoId: btn.dataset.departamentoId,
            departamento: btn.dataset.departamento,
            municipiosIds: btn.dataset.municipiosIds,
            municipios: btn.dataset.municipios,
            requerimiento: btn.dataset.requerimiento,
            documento: btn.dataset.documento
        });
    });

    document.addEventListener('DOMContentLoaded', cargarRequerimientosAprobados);
})();
</script>

</body>
</html>