<?php
$userType = SessionData::getUserType();
$isAlcaldeOAuxiliar = ($userType === Util::Alcalde() || $userType === Util::Auxiliar_Alcalde());
$isAdmin = ($userType === Util::Administrador() || $userType === Util::SuperAdministrador());
$isSecretarioDespacho = ($userType === Util::Secretario_Despacho());
$isSecretarioDespachoOAdmin = $isSecretarioDespacho || $isAdmin;

$secretariaPrincipal = SessionData::getConfiguracionAplicacionSecretaria();
$departamentoPrincipal = SessionData::getConfiguracionAplicacionDepartamento();

$currentPage = basename($_SERVER['PHP_SELF']);

function isActivePage(string $currentPage, string $page): string {
  return $currentPage === $page ? 'active' : '';
}
function isGroupActive(string $currentPage, array $pages): bool {
  return in_array($currentPage, $pages, true);
}
function groupShow(string $currentPage, array $pages): string {
  return isGroupActive($currentPage, $pages) ? 'show' : '';
}
function groupExpanded(string $currentPage, array $pages): string {
  return isGroupActive($currentPage, $pages) ? 'true' : 'false';
}
?>

<!-- =========================
     SIDEBAR (PC / TABLET)
========================= -->
<nav class="navbar navbar-vertical navbar-expand-lg app-sidebar">
  <div class="collapse navbar-collapse" id="navbarVerticalCollapse">
    <div class="navbar-vertical-content app-sidebar__content">

      <!-- Brand / módulo -->
      <div class="app-sidebar__brand">
        <div class="app-sidebar__brand-badge">
          <span class="uil uil-apps"></span>
        </div>
        <div>
          <div class="app-sidebar__brand-title">Acción Unificada</div>
          <div class="app-sidebar__brand-subtitle">Panel de gestión</div>
        </div>
      </div>

      <ul class="navbar-nav flex-column" id="navbarVerticalNav">

        <!-- DASHBOARD -->
        <?php $grpDashboard = ['dashboardnew.php']; ?>
        <li class="nav-item">
          <div class="nav-item-wrapper">
            <a class="nav-link dropdown-indicator label-1"
               href="#nv-dashboard"
               role="button"
               data-bs-toggle="collapse"
               aria-expanded="<?php echo groupExpanded($currentPage, $grpDashboard); ?>"
               aria-controls="nv-dashboard">
              <div class="d-flex align-items-center">
                <div class="dropdown-indicator-icon-wrapper">
                  <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                </div>
                <span class="nav-link-icon"><span data-feather="pie-chart"></span></span>
                <span class="nav-link-text">Dashboard</span>
              </div>
            </a>

            <div class="parent-wrapper label-1">
              <ul class="nav collapse parent <?php echo groupShow($currentPage, $grpDashboard); ?>"
                  data-bs-parent="#navbarVerticalCollapse" id="nv-dashboard">
                <li class="collapsed-nav-item-title d-none">Inicio</li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'dashboardnew.php'); ?>" href="dashboardnew.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Dashboard principal</span>
                    </div>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </li>

        <!-- MAPAS -->
        <!-- <?php $grpMapas = ['mapa_visitas_departamento.php','mapa_colombia_colaboradores.php','colombia.php','mapa_geolocalizacion.php']; ?>
        <li class="nav-item mt-3">
          <p class="navbar-vertical-label app-sidebar__label">Visualización</p>
          <hr class="navbar-vertical-line app-sidebar__line" />

          <div class="nav-item-wrapper">
            <a class="nav-link dropdown-indicator label-1"
               href="#nv-mapa"
               role="button"
               data-bs-toggle="collapse"
               aria-expanded="<?php echo groupExpanded($currentPage, $grpMapas); ?>"
               aria-controls="nv-mapa">
              <div class="d-flex align-items-center">
                <div class="dropdown-indicator-icon-wrapper">
                  <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                </div>
                <span class="nav-link-icon"><span data-feather="map"></span></span>
                <span class="nav-link-text">Mapas</span>
              </div>
            </a>

            <div class="parent-wrapper label-1">
              <ul class="nav collapse parent <?php echo groupShow($currentPage, $grpMapas); ?>"
                  data-bs-parent="#navbarVerticalCollapse" id="nv-mapa">
                <li class="collapsed-nav-item-title d-none">Mapas</li>

           

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'colombia.php'); ?>" href="colombia.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Colombia interactivo</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'mapa_colombia_colaboradores.php'); ?>"
                     href="mapa_colombia_colaboradores.php?filtro=lideres">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Colombia encuesta</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'mapa_geolocalizacion.php'); ?>"
                     href="mapa_geolocalizacion.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Geolocalización</span>
                    </div>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </li> -->

        <!-- REQUERIMIENTOS -->
        <?php $grpRequerimientos = ['candidatos.php','consulta_requerimientos.php','entregas.php','subir_beneficiarios.php']; ?>
        <li class="nav-item mt-3">
          <p class="navbar-vertical-label app-sidebar__label">Gestión operativa</p>
          <hr class="navbar-vertical-line app-sidebar__line" />

          <div class="nav-item-wrapper">
            <a class="nav-link dropdown-indicator label-1"
               href="#nv-requerimientos"
               role="button"
               data-bs-toggle="collapse"
               aria-expanded="<?php echo groupExpanded($currentPage, $grpRequerimientos); ?>"
               aria-controls="nv-requerimientos">
              <div class="d-flex align-items-center">
                <div class="dropdown-indicator-icon-wrapper">
                  <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                </div>
                <span class="nav-link-icon"><span data-feather="clipboard"></span></span>
                <span class="nav-link-text">Requerimientos</span>
              </div>
            </a>

            <div class="parent-wrapper label-1">
              <ul class="nav collapse parent <?php echo groupShow($currentPage, $grpRequerimientos); ?>"
                  data-bs-parent="#navbarVerticalCollapse" id="nv-requerimientos">
                <li class="collapsed-nav-item-title d-none">Requerimientos</li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'candidatos.php'); ?>" href="candidatos.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Ingreso requerimientos</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'consulta_requerimientos.php'); ?>" href="consulta_requerimientos.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Consulta requerimientos</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'entregas.php'); ?>" href="entregas.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Entregas</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'subir_beneficiarios.php'); ?>" href="subir_beneficiarios.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Subir beneficiarios</span>
                    </div>
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'ver_beneficiarios.php'); ?>" href="ver_beneficiarios.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Ver beneficiarios</span>
                    </div>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </li>

        <!-- INGRESO INFORMACIÓN -->
        <!-- <?php $grpIngreso = ['registro_colaboradores.php','lideres.php','reuniones.php','candidatos.php','cuadro_control_inscritos.php','cps.php','referidos_consulta.php','reporte_mesas.php','reporte_mesas_cps.php','registro_ingresos.php','reportes.php']; ?>
        <li class="nav-item mt-3">
          <p class="navbar-vertical-label app-sidebar__label">Ingreso información</p>
          <hr class="navbar-vertical-line app-sidebar__line" />

          <div class="nav-item-wrapper">
            <a class="nav-link dropdown-indicator label-1"
               href="#nv-ingreso"
               role="button"
               data-bs-toggle="collapse"
               aria-expanded="<?php echo groupExpanded($currentPage, $grpIngreso); ?>"
               aria-controls="nv-ingreso">
              <div class="d-flex align-items-center">
                <div class="dropdown-indicator-icon-wrapper">
                  <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                </div>
                <span class="nav-link-icon"><span data-feather="file-text"></span></span>
                <span class="nav-link-text">Ingreso información</span>
              </div>
            </a>

            <div class="parent-wrapper label-1">
              <ul class="nav collapse parent <?php echo groupShow($currentPage, $grpIngreso); ?>"
                  data-bs-parent="#navbarVerticalCollapse" id="nv-ingreso">
                <li class="collapsed-nav-item-title d-none">Ingreso</li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'referidos_consulta.php'); ?>" href="referidos_consulta.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Consulta registros</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'lideres.php'); ?>" href="lideres.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Líderes y colaboradores</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'cps.php'); ?>" href="cps.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">CPS</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'reuniones.php'); ?>" href="reuniones.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Reuniones</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'candidatos.php'); ?>" href="candidatos.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Candidatos</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'reporte_mesas.php'); ?>" href="reporte_mesas.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Reporte mesas</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'reporte_mesas_cps.php'); ?>" href="reporte_mesas_cps.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Reporte mesas capitanes</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'registro_ingresos.php'); ?>" href="registro_ingresos.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Reporte por secretarías</span>
                    </div>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link <?php echo isActivePage($currentPage, 'reportes.php'); ?>" href="reportes.php">
                    <div class="d-flex align-items-center">
                      <span class="nav-link-text">Reporte confirmados</span>
                    </div>
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </li> -->

        <!-- CONFIGURACIÓN -->
        <?php if ($isAdmin): ?>
          <?php $grpConfig = ['configuracion.php','usuarios.php','usuarios_session.php']; ?>
          <li class="nav-item mt-3">
            <p class="navbar-vertical-label app-sidebar__label">Configuración</p>
            <hr class="navbar-vertical-line app-sidebar__line" />

            <div class="nav-item-wrapper">
              <a class="nav-link dropdown-indicator label-1"
                 href="#nv-config"
                 role="button"
                 data-bs-toggle="collapse"
                 aria-expanded="<?php echo groupExpanded($currentPage, $grpConfig); ?>"
                 aria-controls="nv-config">
                <div class="d-flex align-items-center">
                  <div class="dropdown-indicator-icon-wrapper">
                    <span class="fas fa-caret-right dropdown-indicator-icon"></span>
                  </div>
                  <span class="nav-link-icon"><span data-feather="settings"></span></span>
                  <span class="nav-link-text">Configuración</span>
                </div>
              </a>

              <div class="parent-wrapper label-1">
                <ul class="nav collapse parent <?php echo groupShow($currentPage, $grpConfig); ?>"
                    data-bs-parent="#navbarVerticalCollapse" id="nv-config">
                  <li class="collapsed-nav-item-title d-none">Configuración</li>

                  <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage($currentPage, 'configuracion.php'); ?>" href="configuracion.php">
                      <div class="d-flex align-items-center">
                        <span class="nav-link-text">Configuración general</span>
                      </div>
                    </a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage($currentPage, 'usuarios.php'); ?>" href="usuarios.php">
                      <div class="d-flex align-items-center">
                        <span class="nav-link-text">Usuarios</span>
                      </div>
                    </a>
                  </li>

                  <li class="nav-item">
                    <a class="nav-link <?php echo isActivePage($currentPage, 'usuarios_session.php'); ?>" href="usuarios_session.php">
                      <div class="d-flex align-items-center">
                        <span class="nav-link-text">Sesión de usuarios</span>
                      </div>
                    </a>
                  </li>
                </ul>
              </div>
            </div>
          </li>
        <?php endif; ?>

      </ul>
    </div>

    <div class="navbar-vertical-footer app-sidebar__footer">
      <button class="btn navbar-vertical-toggle border-0 fw-semibold w-100 white-space-nowrap d-flex align-items-center justify-content-center gap-2">
        <span class="uil uil-left-arrow-to-left fs-8"></span>
        <span class="uil uil-arrow-from-right fs-8"></span>
        <span class="navbar-vertical-footer-text">Cerrar menú</span>
      </button>
    </div>
  </div>
</nav>

<style>
  :root{
    --app-sidebar-bg: linear-gradient(180deg, rgba(14, 7, 26, 0.96) 0%, rgba(34, 47, 63, 0.98) 100%);
    --app-border: rgba(15,23,42,.08);
    --app-shadow: 0 20px 50px rgba(15, 23, 42, .08);
    --app-shadow-soft: 0 10px 24px rgba(15, 23, 42, .08);
    --app-text: #d6d7da;
    --app-texth:rgb(2, 10, 34)a;
    --app-muted: #6b7280;
    --app-active: #2563eb;
    --app-active-bg: linear-gradient(135deg, rgba(37,99,235,.12), rgba(79,70,229,.10));
    --app-hover-bg: rgba(15,23,42,.045);
    --app-radius: 16px;
    --app-radius-pill: 999px;
  }

  .app-sidebar{
    background: var(--app-sidebar-bg);
    border-right: 1px solid var(--app-border);
    box-shadow: inset -1px 0 0 rgba(255,255,255,.5);
    backdrop-filter: blur(10px);
  }

  .app-sidebar__content{
    max-height: calc(100vh - 145px);
    overflow: auto;
    padding: 8px 8px 16px;
    scrollbar-width: thin;
  }

  .app-sidebar__content::-webkit-scrollbar{
    width: 8px;
  }

  .app-sidebar__content::-webkit-scrollbar-thumb{
    background: rgba(15,23,42,.12);
    border-radius: 10px;
  }

  .app-sidebar__brand{
    display:flex;
    align-items:center;
    gap:12px;
    margin: 8px 10px 18px;
    padding:14px 14px;
    border-radius: 18px;
    background: linear-gradient(135deg, rgba(37,99,235,.10), rgba(79,70,229,.08), rgba(16,185,129,.08));
    border:1px solid rgba(37,99,235,.10);
    box-shadow: var(--app-shadow-soft);
  }

  .app-sidebar__brand-badge{
    width:42px;
    height:42px;
    border-radius:14px;
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #0ea5e9 100%);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:1.1rem;
    box-shadow: 0 12px 24px rgba(37,99,235,.22);
  }

  .app-sidebar__brand-title{
    font-weight:900;
    font-size:.98rem;
    color:#0f172a;
    line-height:1.1;
  }

  .app-sidebar__brand-subtitle{
    font-size:.78rem;
    color:var(--app-muted);
    margin-top:2px;
    font-weight:700;
  }

  .app-sidebar__label{
    font-weight:900;
    letter-spacing:.03em;
    text-transform:uppercase;
    color:rgba(36,50,71,.66);
    margin: 14px 12px 8px;
    font-size:.73rem;
  }

  .app-sidebar__line{
    opacity:.18;
    margin: 0 12px 10px;
  }

  .navbar-vertical .nav-link{
    border-radius: 14px;
    padding: 11px 13px;
    margin: 4px 6px;
    transition: all .18s ease;
    color: var(--app-text);
    border: 1px solid transparent;
  }

  .navbar-vertical .nav-link:hover{
    background: var(app-texth);
    transform: translateY(-1px);
    border-color: rgba(15,23,42,.05);
  }

  .navbar-vertical .nav-link .nav-link-text{
    font-weight: 800;
    color: var(--app-text);
  }

  .navbar-vertical .nav-link-icon{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    width: 18px;
    margin-right: 2px;
  }

  .navbar-vertical .parent .nav-link{
    margin-left: 18px;
    padding: 10px 12px;
    border-radius: 13px;
    position: relative;
  }

  .navbar-vertical .parent .nav-link::before{
    content:"";
    position:absolute;
    left:-10px;
    top:50%;
    width:6px;
    height:6px;
    border-radius:50%;
    background: rgba(37,99,235,.24);
    transform: translateY(-50%);
  }

  .navbar-vertical .nav-link.active{
    background: var(--app-active-bg) !important;
    color: var(--app-active) !important;
    font-weight: 900;
    border-color: rgba(37,99,235,.10);
    box-shadow: var(--app-shadow-soft);
  }

  .navbar-vertical .nav-link.active .nav-link-text{
    color: var(--app-active) !important;
    text-decoration: none !important;
  }

  .navbar-vertical .nav-link.active svg,
  .navbar-vertical .nav-link.active i{
    color: var(--app-active) !important;
    stroke: var(--app-active) !important;
  }

  .navbar-vertical .nav-item-wrapper > .nav-link[aria-expanded="true"]{
    background: rgba(37,99,235,.06);
    border-color: rgba(37,99,235,.08);
  }

  .dropdown-indicator-icon-wrapper{
    margin-right: 6px;
  }

  .dropdown-indicator-icon{
    transition: transform .18s ease;
  }

  .nav-link[aria-expanded="true"] .dropdown-indicator-icon{
    transform: rotate(90deg);
  }

  .app-sidebar__footer{
    padding: 12px 12px 14px;
    border-top: 1px solid var(--app-border);
    background: rgba(255,255,255,.74);
    backdrop-filter: blur(8px);
  }

  .navbar-vertical-toggle{
    border-radius: 14px;
    padding: 12px 14px;
    background: linear-gradient(135deg, rgba(37,99,235,.10), rgba(79,70,229,.08));
    color: #1e3a8a;
    box-shadow: var(--app-shadow-soft);
  }

  .navbar-vertical-toggle:hover{
    background: linear-gradient(135deg, rgba(37,99,235,.14), rgba(79,70,229,.12));
  }

  @media (max-width: 991px) {
    .content{
      padding-bottom: 92px;
    }
  }

  .mobile-navbar{
    z-index: 1030;
    padding-bottom: env(safe-area-inset-bottom, 0px);
    background: transparent;
  }

  .mobile-navbar .container{
    padding-left: 8px;
    padding-right: 8px;
  }

  .mobile-navbar .row{
    background: rgba(248,248,251,.92);
    border: 1px solid var(--app-border);
    box-shadow: var(--app-shadow);
    border-radius: var(--app-radius-pill);
    margin: 10px auto;
    width: 100%;
    max-width: 520px;
    padding: 8px 8px;
    backdrop-filter: blur(8px);
  }

  .mobile-nav-link{
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:4px;
    padding:10px 8px;
    border-radius: var(--app-radius-pill);
    text-decoration:none;
    color: var(--app-muted);
    font-weight:900;
    transition: all .15s ease;
    min-height:52px;
  }

  .mobile-nav-link i{
    font-size:1.25rem;
    line-height:1;
  }

  .mobile-nav-link span{
    font-size:.80rem;
    line-height:1;
  }

  .mobile-nav-link:active{
    transform: scale(.98);
  }

  .mobile-nav-link.active{
    background: var(--app-active-bg) !important;
    color: var(--app-active) !important;
    box-shadow: var(--app-shadow-soft);
  }

  .mobile-nav-link.active span{
    text-decoration:none !important;
  }

  .mobile-nav-link.active i{
    color: var(--app-active) !important;
  }

  @media (min-width: 768px) and (max-width: 1024px){
    .navbar-vertical .nav-link{
      padding: 12px 14px;
      border-radius: 14px;
    }

    .navbar-vertical .parent .nav-link{
      margin-left: 22px;
    }
  }
</style>