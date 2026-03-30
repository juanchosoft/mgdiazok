<?php
$archivoActual = basename($_SERVER['PHP_SELF']);

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<div class="col-11 col-xl-11 mx-auto mb-3">
  <div class="sub-menu-lideres">

    <a
      href="candidatos.php"
      class="sub-menu-item <?= $archivoActual === 'candidatos.php' ? 'active' : '' ?>"
    >
      <i class="bi bi-person-plus"></i>
      <span>Ingresar registro</span>
    </a>

    <a
      href="cuadro_control_candidatos.php"
      class="sub-menu-item <?= $archivoActual === 'cuadro_control_candidatos.php' ? 'active' : '' ?>"
    >
      <i class="bi bi-list-check"></i>
      <span>Listado de registros</span>
    </a>

  </div>
</div>
<style>
.sub-menu-lideres {
  display: flex;
  gap: 24px;
  border-bottom: 2px solid #e5e7eb;
  padding-bottom: 6px;
}

.sub-menu-item {
  display: flex;
  align-items: center;
  gap: 8px;
  text-decoration: none;
  color: #6b7280;
  padding: 8px 4px;
  font-weight: 600;
  position: relative;
  transition: color .2s ease;
}

.sub-menu-item i {
  font-size: 1.1rem;
}

.sub-menu-item:hover {
  color: #0d6efd;
}

.sub-menu-item.active {
  color: #0d6efd;
}

.sub-menu-item.active::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -8px;
  width: 100%;
  height: 3px;
  background: #0d6efd;
  border-radius: 3px;
}
</style>
