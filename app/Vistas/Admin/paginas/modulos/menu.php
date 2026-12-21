<?php

$paginaActual = isset($_GET["pagina"]) ? $_GET["pagina"] : "inicio";

function kbMenuActivo($pagina, $actual) {
	return $pagina === $actual ? " active" : "";
}

?>

<aside class="main-sidebar kb-sidebar elevation-4">

  <!--=====================================
              MARCA
  ======================================-->

  <a href="inicio" class="brand-link kb-brand-link" aria-label="Killari B&amp;B, panel de administración">

    <img src="<?php echo $ruta; ?>vistas/img/logo-killari-mark.svg" class="brand-image kb-brand-mark" alt="">

    <span class="brand-text kb-brand-text">
      <strong>Killari <em>B&amp;B</em></strong>
      <small>Ollantaytambo · Cusco</small>
    </span>

  </a>

  <!--=====================================
                  MENÚ
  ======================================-->

  <div class="sidebar kb-sidebar-scroll">

    <nav class="mt-2" aria-label="Menú de administración">

      <ul class="nav nav-pills nav-sidebar flex-column kb-nav" role="menu">

        <li class="kb-nav-label">Principal</li>

        <li class="nav-item">
          <a href="inicio" class="nav-link<?php echo kbMenuActivo("inicio", $paginaActual); ?>">
            <i class="nav-icon fas fa-chart-pie"></i>
            <p>Dashboard</p>
          </a>
        </li>

        <?php if ($admin["perfil"] == "Administrador"): ?>

          <li class="nav-item">
            <a href="reservas" class="nav-link<?php echo kbMenuActivo("reservas", $paginaActual); ?>">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>Reservas</p>
              <?php if (isset($totalReservas) && $totalReservas > 0): ?>
                <span class="badge badge-warning kb-nav-badge"><?php echo (int)$totalReservas; ?></span>
              <?php endif; ?>
            </a>
          </li>

        <?php endif; ?>

        <li class="nav-item">
          <a href="habitaciones" class="nav-link<?php echo kbMenuActivo("habitaciones", $paginaActual); ?>">
            <i class="nav-icon fas fa-bed"></i>
            <p>Habitaciones</p>
          </a>
        </li>

        <?php if ($admin["perfil"] == "Administrador"): ?>

          <li class="nav-item">
            <a href="usuarios" class="nav-link<?php echo kbMenuActivo("usuarios", $paginaActual); ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>Huéspedes</p>
            </a>
          </li>

        <?php endif; ?>

        <li class="kb-nav-label">Contenido</li>

        <li class="nav-item">
          <a href="categorias" class="nav-link<?php echo kbMenuActivo("categorias", $paginaActual); ?>">
            <i class="nav-icon fas fa-layer-group"></i>
            <p>Categorías</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="planes" class="nav-link<?php echo kbMenuActivo("planes", $paginaActual); ?>">
            <i class="nav-icon fas fa-suitcase-rolling"></i>
            <p>Planes</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="banner" class="nav-link<?php echo kbMenuActivo("banner", $paginaActual); ?>">
            <i class="nav-icon far fa-images"></i>
            <p>Banner</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="recorrido" class="nav-link<?php echo kbMenuActivo("recorrido", $paginaActual); ?>">
            <i class="nav-icon fas fa-route"></i>
            <p>Recorrido</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="restaurante" class="nav-link<?php echo kbMenuActivo("restaurante", $paginaActual); ?>">
            <i class="nav-icon fas fa-utensils"></i>
            <p>Restaurante</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="testimonios" class="nav-link<?php echo kbMenuActivo("testimonios", $paginaActual); ?>">
            <i class="nav-icon fas fa-star"></i>
            <p>Testimonios</p>
          </a>
        </li>

        <?php if ($admin["perfil"] == "Administrador"): ?>

          <li class="kb-nav-label">Sistema</li>

          <li class="nav-item">
            <a href="administradores" class="nav-link<?php echo kbMenuActivo("administradores", $paginaActual); ?>">
              <i class="nav-icon fas fa-user-shield"></i>
              <p>Administradores</p>
            </a>
          </li>

        <?php endif; ?>

        <li class="kb-nav-label">En preparación</li>

        <li class="kb-nav-soon" title="Módulo todavía no implementado">
          <i class="fas fa-calendar-day"></i>
          <span>Calendario</span>
          <em>Pronto</em>
        </li>

        <li class="kb-nav-soon" title="Módulo todavía no implementado">
          <i class="fas fa-sign-in-alt"></i>
          <span>Entradas</span>
          <em>Pronto</em>
        </li>

        <li class="kb-nav-soon" title="Módulo todavía no implementado">
          <i class="fas fa-sign-out-alt"></i>
          <span>Salidas</span>
          <em>Pronto</em>
        </li>

        <li class="kb-nav-soon" title="Módulo todavía no implementado">
          <i class="fas fa-broom"></i>
          <span>Limpieza</span>
          <em>Pronto</em>
        </li>

        <li class="kb-nav-soon" title="Módulo todavía no implementado">
          <i class="fas fa-file-invoice-dollar"></i>
          <span>Reportes</span>
          <em>Pronto</em>
        </li>

      </ul>

    </nav>

    <div class="kb-sidebar-footer">

      <a href="<?php echo $ruta; ?>" target="_blank" rel="noopener" class="kb-sidebar-site">
        <i class="fas fa-globe"></i> Ver sitio
        <i class="fas fa-external-link-alt"></i>
      </a>

      <a href="cerrar-sesion" class="kb-sidebar-logout">
        <i class="fas fa-power-off"></i> Cerrar sesión
      </a>

    </div>

  </div>

</aside>
