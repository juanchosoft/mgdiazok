<?php
include './admin/include/head.php';
require './admin/include/generic_classes.php';

// Permisos
$view = SessionData::getPermission(73);
if (!$view) {
    require 'permiso_denegado.php';
    exit;
}

$modulo = 'Beneficiarios';
?>
<!DOCTYPE html>
<html lang="es" dir="ltr" data-navigation-type="default" data-navbar-horizontal-shape="default">
<head>
    <meta charset="UTF-8">
    <title>Listado de Beneficiarios</title>

    <style>
        :root{
            --sb-primary:#2563eb;
            --sb-primary-2:#4f46e5;
            --sb-success:#10b981;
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
            color:rgba(255,255,255,.90);
        }

        .sb-hero-text{
            color:rgba(255,255,255,.80);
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

        .sb-toolbar{
            display:grid;
            grid-template-columns: 1.2fr 1fr 1fr 1fr auto;
            gap:12px;
            align-items:end;
            margin-bottom:18px;
        }

        .sb-field{
            display:flex;
            flex-direction:column;
            gap:6px;
        }

        .sb-field label{
            font-size:.86rem;
            font-weight:800;
            color:var(--sb-dark);
            margin:0;
        }

        .sb-input,
        .sb-select{
            width:100%;
            min-height:46px;
            border:1px solid var(--sb-border);
            border-radius:14px;
            padding:10px 14px;
            color:var(--sb-text);
            background:#fff;
            outline:none;
            transition:.2s ease;
        }

        .sb-input:focus,
        .sb-select:focus{
            border-color:#93c5fd;
            box-shadow:0 0 0 4px rgba(37,99,235,.10);
        }

        .sb-btn-primary,
        .sb-btn-secondary{
            border:none;
            border-radius:12px;
            padding:10px 14px;
            font-weight:800;
            cursor:pointer;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:8px;
            transition:all .2s ease;
            min-height:46px;
        }

        .sb-btn-primary{
            color:#fff;
            background:linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
            box-shadow:0 16px 34px rgba(37,99,235,.26);
        }

        .sb-btn-secondary{
            background:#eef4ff;
            color:#1e3a8a;
        }

        .sb-table-wrap{
            border-radius:22px;
            overflow:auto;
            border:1px solid #edf2f8;
            background:#fff;
        }

        .sb-table{
            width:100%;
            border-collapse:collapse;
            min-width:1000px;
        }

        .sb-table thead th{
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

        .sb-table tbody td{
            padding:12px !important;
            vertical-align:top;
            border-bottom:1px solid #edf2f8;
            color:var(--sb-text);
        }

        .sb-table tbody tr:hover{
            background:#f8fbff;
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

        .sb-footer{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            margin-top:16px;
            flex-wrap:wrap;
        }

        .sb-meta{
            color:var(--sb-muted);
            font-size:.9rem;
            font-weight:700;
        }

        .sb-pagination{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
            align-items:center;
        }

        .sb-page-btn{
            border:none;
            border-radius:10px;
            padding:8px 12px;
            background:#eef4ff;
            color:#1e3a8a;
            font-weight:800;
            cursor:pointer;
        }

        .sb-page-btn.active{
            background:linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
            color:#fff;
        }

        .sb-page-btn:disabled{
            opacity:.5;
            cursor:not-allowed;
        }

        @media (max-width: 1200px){
            .sb-toolbar{
                grid-template-columns:1fr 1fr;
            }
        }

        @media (max-width: 767.98px){
            .sb-hero{padding:24px;}
            .sb-card-header,.sb-card-body{padding-left:18px;padding-right:18px;}
            .sb-toolbar{
                grid-template-columns:1fr;
            }
            .sb-footer{
                flex-direction:column;
                align-items:flex-start;
            }
        }
    </style>
</head>

<body>
<main class="main" id="top">
    <?php include './admin/include/navbar.php'; ?>
    <?php include './admin/include/header.php'; ?>

    <div class="content">
        <div class="sb-page-wrap">
            <div class="col-12 col-xxl-11 mx-auto">

                <div class="sb-hero">
                    <div class="sb-badge">
                        <i class="uil uil-users-alt"></i>
                        Consulta de beneficiarios
                    </div>
                    <h1 class="sb-hero-title">Listado de beneficiarios</h1>
                    <p class="sb-hero-text">
                        Consulta general con filtros por nombre, cédula, secretaría y programa.
                    </p>
                </div>

                <div class="sb-card">
                    <div class="sb-card-header">
                        <h3 class="sb-card-title">Beneficiarios registrados</h3>
                        <p class="sb-card-subtitle">Tabla paginada con filtros rápidos.</p>
                    </div>

                    <div class="sb-card-body pt-0">
                        <div class="sb-toolbar">
                            <div class="sb-field">
                                <label for="filtroNombre">Buscar por nombre o CC</label>
                                <input type="text" id="filtroNombre" class="sb-input" placeholder="Escribe nombre o cédula">
                            </div>

                            <div class="sb-field">
                                <label for="filtroSecretaria">Filtrar por secretaría</label>
                                <select id="filtroSecretaria" class="sb-select">
                                    <option value="">Todas</option>
                                </select>
                            </div>

                            <div class="sb-field">
                                <label for="filtroPrograma">Filtrar por programa</label>
                                <select id="filtroPrograma" class="sb-select">
                                    <option value="">Todos</option>
                                </select>
                            </div>

                            <div class="sb-field">
                                <label for="registrosPorPagina">Registros por página</label>
                                <select id="registrosPorPagina" class="sb-select">
                                    <option value="10">10</option>
                                    <option value="20" selected>20</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                            </div>

                            <div class="sb-field">
                                <label>&nbsp;</label>
                                <button type="button" class="sb-btn-secondary" id="btnLimpiarFiltros">
                                    <i class="uil uil-refresh"></i>
                                    Limpiar
                                </button>
                            </div>
                        </div>

                        <div class="sb-table-wrap">
                            <table class="sb-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Tipo documento</th>
                                        <th>CC</th>
                                        <th>Secretaría</th>
                                        <th>Municipio</th>
                                        <th>Programa</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyBeneficiarios">
                                    <tr>
                                        <td colspan="7" class="sb-empty sb-loading">Cargando información...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="sb-footer">
                            <div class="sb-meta" id="sbMetaTabla">Mostrando información...</div>
                            <div class="sb-pagination" id="sbPaginacion"></div>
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

    const tbody = document.getElementById('tbodyBeneficiarios');
    const metaTabla = document.getElementById('sbMetaTabla');
    const paginacion = document.getElementById('sbPaginacion');

    const filtroNombre = document.getElementById('filtroNombre');
    const filtroSecretaria = document.getElementById('filtroSecretaria');
    const filtroPrograma = document.getElementById('filtroPrograma');
    const registrosPorPagina = document.getElementById('registrosPorPagina');
    const btnLimpiarFiltros = document.getElementById('btnLimpiarFiltros');

    let beneficiariosData = [];
    let beneficiariosFiltrados = [];
    let paginaActual = 1;

    function escapeHtml(value) {
        if (value === null || value === undefined) return '';
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function setLoadingTable(message) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="sb-empty sb-loading">${escapeHtml(message)}</td>
            </tr>
        `;
        metaTabla.textContent = message;
        paginacion.innerHTML = '';
    }

    function fillSelectOptions(select, values, placeholder) {
        const actual = select.value;
        select.innerHTML = `<option value="">${placeholder}</option>`;

        values.forEach(function (item) {
            const option = document.createElement('option');
            option.value = item;
            option.textContent = item;
            select.appendChild(option);
        });

        if ([...select.options].some(opt => opt.value === actual)) {
            select.value = actual;
        }
    }

    function hydrateFilterOptions(rows) {
        const secretarias = [...new Set(
            rows.map(r => (r.secretaria || r.secretaria_entrega || '').trim()).filter(Boolean)
        )].sort((a, b) => a.localeCompare(b, 'es'));

        const programas = [...new Set(
            rows.map(r => (r.programa || '').trim()).filter(Boolean)
        )].sort((a, b) => a.localeCompare(b, 'es'));

        fillSelectOptions(filtroSecretaria, secretarias, 'Todas');
        fillSelectOptions(filtroPrograma, programas, 'Todos');
    }

    function aplicarFiltros() {
        const texto = (filtroNombre.value || '').trim().toLowerCase();
        const secretaria = (filtroSecretaria.value || '').trim().toLowerCase();
        const programa = (filtroPrograma.value || '').trim().toLowerCase();

        beneficiariosFiltrados = beneficiariosData.filter(function (row) {
            const nombre = String(row.nombre || '').toLowerCase();
            const cc = String(row.cc || '').toLowerCase();
            const sec = String(row.secretaria || row.secretaria_entrega || '').toLowerCase();
            const prog = String(row.programa || '').toLowerCase();

            const cumpleTexto = texto === '' || nombre.includes(texto) || cc.includes(texto);
            const cumpleSecretaria = secretaria === '' || sec === secretaria;
            const cumplePrograma = programa === '' || prog === programa;

            return cumpleTexto && cumpleSecretaria && cumplePrograma;
        });

        paginaActual = 1;
        renderTabla();
    }

    function renderTabla() {
        const porPagina = parseInt(registrosPorPagina.value || '20', 10);
        const total = beneficiariosFiltrados.length;
        const totalPaginas = Math.max(1, Math.ceil(total / porPagina));

        if (paginaActual > totalPaginas) {
            paginaActual = totalPaginas;
        }

        const inicio = (paginaActual - 1) * porPagina;
        const fin = inicio + porPagina;
        const rows = beneficiariosFiltrados.slice(inicio, fin);

        if (!rows.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="sb-empty">No se encontraron beneficiarios con los filtros aplicados.</td>
                </tr>
            `;
            metaTabla.textContent = `Mostrando 0 de ${total} registros`;
            renderPaginacion(totalPaginas);
            return;
        }

        let html = '';
        rows.forEach(function (row) {
            html += `
                <tr>
                    <td><strong>${escapeHtml(row.id || '')}</strong></td>
                    <td>${escapeHtml(row.nombre || '')}</td>
                    <td>${escapeHtml(row.tipo_documento || '')}</td>
                    <td>${escapeHtml(row.cc || '')}</td>
                    <td>${escapeHtml(row.secretaria || row.secretaria_entrega || '')}</td>
                    <td>${escapeHtml(row.municipio || row.municipio_entrega || '')}</td>
                    <td>${escapeHtml(row.programa || '')}</td>
                </tr>
            `;
        });

        tbody.innerHTML = html;

        const desde = total === 0 ? 0 : inicio + 1;
        const hasta = Math.min(fin, total);
        metaTabla.textContent = `Mostrando ${desde} a ${hasta} de ${total} registros`;

        renderPaginacion(totalPaginas);
    }

    function createPageButton(text, disabled, active, onClick) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'sb-page-btn' + (active ? ' active' : '');
        btn.textContent = text;
        btn.disabled = disabled;
        btn.addEventListener('click', onClick);
        return btn;
    }

    function renderPaginacion(totalPaginas) {
        paginacion.innerHTML = '';

        if (totalPaginas <= 1) {
            return;
        }

        paginacion.appendChild(
            createPageButton('«', paginaActual === 1, false, function () {
                if (paginaActual > 1) {
                    paginaActual--;
                    renderTabla();
                }
            })
        );

        const inicio = Math.max(1, paginaActual - 2);
        const fin = Math.min(totalPaginas, paginaActual + 2);

        for (let i = inicio; i <= fin; i++) {
            paginacion.appendChild(
                createPageButton(String(i), false, i === paginaActual, function () {
                    paginaActual = i;
                    renderTabla();
                })
            );
        }

        paginacion.appendChild(
            createPageButton('»', paginaActual === totalPaginas, false, function () {
                if (paginaActual < totalPaginas) {
                    paginaActual++;
                    renderTabla();
                }
            })
        );
    }

    async function cargarBeneficiarios() {
        try {
            setLoadingTable('Cargando información...');

            const response = await fetch('admin/ajax/beneficiarios.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                },
                body: 'op=getAllSimple'
            });

            const rawText = await response.text();
            let data;

            try {
                data = JSON.parse(rawText);
            } catch (jsonError) {
                console.error('Error parseando JSON:', jsonError, rawText);
                setLoadingTable('La respuesta del servidor no es válida.');
                return;
            }

            if (!data || !data.output || data.output.valid !== true) {
                setLoadingTable((data && data.output && data.output.message) ? data.output.message : 'No fue posible consultar la información.');
                return;
            }

            beneficiariosData = Array.isArray(data.output.response) ? data.output.response : [];
            hydrateFilterOptions(beneficiariosData);
            aplicarFiltros();
        } catch (error) {
            console.error('Error cargando beneficiarios:', error);
            setLoadingTable('Ocurrió un error al cargar los beneficiarios.');
        }
    }

    filtroNombre.addEventListener('input', aplicarFiltros);
    filtroSecretaria.addEventListener('change', aplicarFiltros);
    filtroPrograma.addEventListener('change', aplicarFiltros);
    registrosPorPagina.addEventListener('change', function () {
        paginaActual = 1;
        renderTabla();
    });

    btnLimpiarFiltros.addEventListener('click', function () {
        filtroNombre.value = '';
        filtroSecretaria.value = '';
        filtroPrograma.value = '';
        registrosPorPagina.value = '20';
        paginaActual = 1;
        aplicarFiltros();
    });

    document.addEventListener('DOMContentLoaded', cargarBeneficiarios);
})();
</script>

</body>
</html>