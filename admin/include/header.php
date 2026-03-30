<nav class="navbar navbar-top fixed-top navbar-expand app-topbar" id="navbarDefault">
  <div class="w-100 d-flex align-items-center justify-content-between nav-wrap app-topbar__wrap">

    <!-- IZQUIERDA -->
    <div class="d-flex align-items-center gap-3 app-topbar__left">

      <button
        class="btn navbar-toggler navbar-toggler-humburger-icon p-0 app-topbar__toggle"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarVerticalCollapse"
        aria-controls="navbarVerticalCollapse"
        aria-expanded="false"
        aria-label="Abrir/Cerrar menú"
      >
        <span class="navbar-toggle-icon" aria-hidden="true">
          <span class="toggle-line"></span>
          <span class="toggle-line"></span>
          <span class="toggle-line"></span>
        </span>
      </button>

      <a class="navbar-brand m-0 p-0 d-flex align-items-center app-topbar__brand" href="dashboard.php" aria-label="Ir al dashboard">
        <div class="app-topbar__brand-logo">
          <img
            id="logoGobierno"
            src="assets/images/putumayoimg.png"
            alt="Gobierno"
          />
        </div>

      
      </a>

    </div>

    <!-- DERECHA -->
    <ul class="navbar-nav navbar-nav-icons flex-row align-items-center app-topbar__right">

      <!-- TEMA -->
      <li class="nav-item">
        <div class="theme-control-toggle fa-icon-wait px-1 app-topbar__theme-toggle">
          <input class="form-check-input ms-0 theme-control-toggle-input" type="checkbox" data-theme-control="phoenixTheme" value="dark" id="themeControlToggle" />

          <label class="mb-0 theme-control-toggle-label theme-control-toggle-light app-topbar__icon-btn"
                 for="themeControlToggle"
                 data-bs-toggle="tooltip"
                 data-bs-placement="left"
                 data-bs-title="Cambiar tema">
            <span class="icon" data-feather="moon"></span>
          </label>

          <label class="mb-0 theme-control-toggle-label theme-control-toggle-dark app-topbar__icon-btn"
                 for="themeControlToggle"
                 data-bs-toggle="tooltip"
                 data-bs-placement="left"
                 data-bs-title="Cambiar tema">
            <span class="icon" data-feather="sun"></span>
          </label>
        </div>
      </li>

      <!-- PERFIL -->
      <li class="nav-item dropdown">
        <?php
          $img = !empty(SessionData::getFotoUsuario())
            ? "assets/img/admin/" . htmlspecialchars(SessionData::getFotoUsuario())
            : 'assets/images/logorelsinf.png';
        ?>

        <a class="nav-link lh-1 pe-0 px-2 app-topbar__profile-link"
           id="navbarDropdownUser"
           href="#!"
           role="button"
           data-bs-toggle="dropdown"
           data-bs-auto-close="outside"
           aria-expanded="false"
           aria-label="Perfil">

          <div class="app-topbar__profile-chip">
            <div class="avatar avatar-xl app-topbar__avatar">
              <img class="rounded-circle" src="<?= $img ?>" alt="User-Profile-Image" />
            </div>

            <div class="app-topbar__profile-meta d-none d-md-flex">
              <span class="app-topbar__profile-name"><?= htmlspecialchars(SessionData::getNombreUsuario()); ?></span>
              <span class="app-topbar__profile-role"><?= htmlspecialchars(SessionData::getUserType()); ?></span>
            </div>

            <span class="app-topbar__profile-caret d-none d-md-inline-flex">
              <i class="bi bi-chevron-down"></i>
            </span>
          </div>
        </a>

        <div class="dropdown-menu dropdown-menu-end navbar-dropdown-caret py-0 dropdown-profile shadow border app-topbar__dropdown"
             aria-labelledby="navbarDropdownUser">

          <div class="card position-relative border-0 app-topbar__dropdown-card">
            <div class="card-body p-0">
              <div class="text-center pt-4 pb-3 app-topbar__dropdown-head">
                <div class="avatar avatar-xl app-topbar__dropdown-avatar">
                  <img class="rounded-circle" src="<?= $img ?>" alt="User-Profile-Image" />
                </div>
                <h6 class="mt-3 text-body-emphasis app-topbar__dropdown-name">
                  <?= htmlspecialchars(SessionData::getNombreUsuario()); ?>
                </h6>
                <div class="app-topbar__dropdown-role">
                  <?= htmlspecialchars(SessionData::getUserType()); ?>
                </div>
              </div>
            </div>

            <div class="overflow-auto scrollbar app-topbar__dropdown-body" style="max-height: 12rem;">
              <ul class="nav d-flex flex-column mb-2 pb-1">
                <li class="nav-item">
                  <a class="nav-link px-3 d-flex align-items-center gap-2 app-topbar__dropdown-link"
                     href="#"
                     onclick="PROFILE.editData(<?= (int)SessionData::getUserId(); ?>)"
                     data-bs-toggle="modal"
                     data-bs-target="#exampleModalLive">
                    <span class="app-topbar__dropdown-link-icon" data-feather="user"></span>
                    <span>Perfil</span>
                  </a>
                </li>

                <li class="nav-item">
                  <a class="nav-link px-3 d-flex align-items-center gap-2 app-topbar__dropdown-link" href="javascript:void(0);">
                    <span class="app-topbar__dropdown-link-icon" data-feather="shield"></span>
                    <span>Rol: <?= htmlspecialchars(SessionData::getUserType()); ?></span>
                  </a>
                </li>
              </ul>
            </div>

            <div class="card-footer p-0 border-top border-translucent app-topbar__dropdown-footer">
              <div class="px-3 py-3">
                <a class="btn btn-phoenix-secondary d-flex flex-center w-100 app-topbar__logout-btn" href="logout.php">
                  <span class="me-2" data-feather="log-out"></span>
                  Cerrar sesión
                </a>
              </div>
            </div>
          </div>
        </div>
      </li>

    </ul>

  </div>
</nav>

<div class="navbar-bottom-line app-topbar__bottom-line"></div>

<style>
  :root{
    --topbar-bg: rgba(14, 7, 53, 0.86);
    --topbar-border: rgba(15,23,42,.08);
    --topbar-shadow: 0 16px 40px rgba(15,23,42,.08);
    --topbar-shadow-soft: 0 10px 24px rgba(15,23,42,.08);
    --topbar-text: #0f172a;
    --topbar-muted: #64748b;
    --topbar-primary: #2563eb;
    --topbar-primary-2: #4f46e5;
    --topbar-success: #10b981;
    --topbar-radius: 18px;
    --topbar-pill: 999px;
    --topbar-name:  #ffffff;
  }

  .app-topbar{
    background: transparent;
    padding: 10px 16px 0;
    z-index: 1040;
  }

  .app-topbar__wrap{
    min-height: 74px;
    padding: 12px 16px;
    border-radius: 22px;
    background:
      linear-gradient(135deg, rgba(17, 10, 82, 0.92), rgba(14, 21, 31, 0.95));
    border: 1px solid var(--topbar-border);
    box-shadow: var(--topbar-shadow);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
  }

  .app-topbar__left{
    min-width: 0;
  }

  .app-topbar__toggle{
    width: 42px;
    height: 42px;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(37,99,235,.10), rgba(79,70,229,.08));
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--topbar-shadow-soft);
    transition: all .18s ease;
  }

  .app-topbar__toggle:hover{
    transform: translateY(-1px);
    background: linear-gradient(135deg, rgba(37,99,235,.14), rgba(79,70,229,.12));
  }

  .app-topbar__brand{
    gap: 12px;
    min-width: 0;
    text-decoration: none;
  }

  .app-topbar__brand-logo{
    width: 70px;
    height: 50px;
    border-radius: 16px;
    background: linear-gradient(135deg, rgba(37,99,235,.08), rgba(16,185,129,.08));
    border: 1px solid rgba(37,99,235,.08);
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    box-shadow: var(--topbar-shadow-soft);
    flex-shrink: 0;
  }

  .app-topbar__brand-logo img{
    max-width: 85%;
    max-height: 85%;
    object-fit: contain;
    display:block;
  }

  .app-topbar__brand-text{
    flex-direction: column;
    min-width: 0;
  }

  .app-topbar__brand-title{
    font-weight: 900;
    font-size: 1rem;
    line-height: 1.1;
    color: var(--topbar-text);
    letter-spacing: -.02em;
  }

  .app-topbar__brand-subtitle{
    font-size: .78rem;
    color: var(--topbar-muted);
    font-weight: 700;
    margin-top: 2px;
  }

  .app-topbar__right{
    gap: 8px;
  }

  .app-topbar__theme-toggle{
    display: flex;
    align-items: center;
  }

  .app-topbar__icon-btn{
    width: 40px !important;
    height: 40px !important;
    border-radius: 14px;
    background: linear-gradient(135deg, rgba(37,99,235,.08), rgba(79,70,229,.06));
    border: 1px solid rgba(37,99,235,.08);
    box-shadow: var(--topbar-shadow-soft);
    display: flex !important;
    align-items: center;
    justify-content: center;
    transition: all .18s ease;
  }

  .app-topbar__icon-btn:hover{
    transform: translateY(-1px);
  }

  .app-topbar__profile-link{
    padding: 0 !important;
  }

  .app-topbar__profile-chip{
    display:flex;
    align-items:center;
    gap:10px;
    padding: 6px 10px 6px 6px;
    border-radius: 999px;
    background: linear-gradient(135deg, rgba(37,99,235,.08), rgba(79,70,229,.06));
    border:1px solid rgba(37,99,235,.08);
    box-shadow: var(--topbar-shadow-soft);
    transition: all .18s ease;
  }

  .app-topbar__profile-chip:hover{
    transform: translateY(-1px);
  }

  .app-topbar__avatar{
    width: 42px !important;
    height: 42px !important;
  }

  .app-topbar__avatar img{
    object-fit: cover;
    border: 2px solid rgba(255,255,255,.9);
    box-shadow: 0 8px 18px rgba(15,23,42,.12);
  }

  .app-topbar__profile-meta{
    flex-direction: column;
    min-width: 0;
    max-width: 180px;
  }

  .app-topbar__profile-name{
    font-weight: 900;
    color: var(--topbar-name);
    font-size: .9rem;
    line-height: 1.1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .app-topbar__profile-role{
    font-size: .74rem;
    font-weight: 700;
    color: var(--topbar-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 2px;
  }

  .app-topbar__profile-caret{
    color: var(--topbar-muted);
    font-size: .9rem;
  }

  .app-topbar__dropdown{
    margin-top: 12px !important;
    border-radius: 20px !important;
    overflow: hidden;
    min-width: 300px;
    border: 1px solid rgba(15,23,42,.08) !important;
    box-shadow: 0 24px 60px rgba(15,23,42,.16) !important;
    background: rgba(255,255,255,.96);
    backdrop-filter: blur(12px);
  }

  .app-topbar__dropdown-card{
    background: transparent;
  }

  .app-topbar__dropdown-head{
    background:
      radial-gradient(circle at top right, rgba(37,99,235,.10), transparent 35%),
      linear-gradient(180deg, rgba(248,251,255,.96), rgba(255,255,255,.98));
  }

  .app-topbar__dropdown-avatar{
    width: 72px !important;
    height: 72px !important;
    margin: 0 auto;
  }

  .app-topbar__dropdown-avatar img{
    object-fit: cover;
    border: 3px solid rgba(255,255,255,.95);
    box-shadow: 0 12px 28px rgba(15,23,42,.12);
  }

  .app-topbar__dropdown-name{
    font-weight: 900;
    margin-bottom: 4px;
  }

  .app-topbar__dropdown-role{
    color: var(--topbar-muted);
    font-size: .82rem;
    font-weight: 700;
  }

  .app-topbar__dropdown-body{
    padding-top: 6px;
  }

  .app-topbar__dropdown-link{
    padding-top: 12px !important;
    padding-bottom: 12px !important;
    font-weight: 800;
    color: var(--topbar-text);
    border-radius: 12px;
    margin: 0 10px 6px;
    transition: all .18s ease;
  }

  .app-topbar__dropdown-link:hover{
    background: rgba(37,99,235,.06);
    color: var(--topbar-primary);
  }

  .app-topbar__dropdown-link-icon{
    width: 16px;
    height: 16px;
  }

  .app-topbar__dropdown-footer{
    background: rgba(255,255,255,.5);
  }

  .app-topbar__logout-btn{
    border-radius: 14px;
    font-weight: 800;
  }

  .app-topbar__bottom-line{
    height: 4px;
    width: calc(100% - 32px);
    margin: 8px 16px 0;
    border-radius: 999px;
    background: linear-gradient(90deg, #2563eb 0%, #4f46e5 45%, #10b981 100%);
    opacity: .95;
    box-shadow: 0 10px 24px rgba(37,99,235,.18);
  }

  @media (max-width: 991.98px){
    .app-topbar{
      padding: 8px 10px 0;
    }

    .app-topbar__wrap{
      min-height: 66px;
      padding: 10px 12px;
      border-radius: 18px;
    }

    .app-topbar__brand-logo{
      width: 60px;
      height: 44px;
      border-radius: 14px;
    }

    .app-topbar__toggle{
      width: 40px;
      height: 40px;
    }

    .app-topbar__profile-chip{
      padding-right: 6px;
    }

    .app-topbar__bottom-line{
      width: calc(100% - 20px);
      margin: 8px 10px 0;
    }
  }

  @media (max-width: 575.98px){
    .app-topbar__wrap{
      padding: 10px;
    }

    .app-topbar__brand{
      gap: 8px;
    }

    .app-topbar__brand-logo{
      width: 60px;
      height: 40px;
      border-radius: 12px;
    }

    .app-topbar__avatar{
      width: 38px !important;
      height: 38px !important;
    }

    .app-topbar__icon-btn{
      width: 36px !important;
      height: 36px !important;
      border-radius: 12px;
    }

    .app-topbar__dropdown{
      min-width: 280px;
      max-width: calc(100vw - 20px);
    }
  }
</style>