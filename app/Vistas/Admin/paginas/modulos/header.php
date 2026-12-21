<?php 

$notificaciones = ControladorInicio::ctrMostrarNotificaciones();

$totalNotificaciones = 0;
$totalReservas = 0;
$totalTestimonios = 0;

foreach ($notificaciones as $key => $value) {

   $totalNotificaciones += $value["cantidad"];

    if($value["tipo"] == "reservas"){
      
      $totalReservas = $value["cantidad"];

    }else{

      $totalTestimonios = $value["cantidad"];
    
    }
}

$kbInicialAdmin = strtoupper(substr(trim($admin["nombre"]), 0, 1));

?>

<nav class="main-header navbar navbar-expand navbar-white navbar-light kb-topbar">

  <!--=====================================
  Botón del menú lateral
  ======================================--> 

  <ul class="navbar-nav kb-topbar-left">

    <li class="nav-item">

      <a class="nav-link kb-pushmenu" data-widget="pushmenu" href="#" aria-label="Mostrar u ocultar menú">
        <i class="fas fa-bars"></i>
      </a>

    </li>

    <?php if ($admin["perfil"] == "Administrador"): ?>

      <li class="nav-item kb-search-item">

        <form class="kb-top-search" action="reservas" method="get" role="search">

          <i class="fas fa-search"></i>

          <input type="search" name="buscar" id="kbTopSearch" placeholder="Buscar reserva, huésped o habitación…" value="<?php echo isset($_GET["buscar"]) ? htmlspecialchars($_GET["buscar"], ENT_QUOTES, "UTF-8") : ""; ?>" autocomplete="off" aria-label="Buscar en reservas">

          <kbd>Ctrl K</kbd>

        </form>

      </li>

    <?php else: ?>

      <li class="nav-item d-none d-md-inline-block">

        <span class="kb-topbar-context">Panel de Killari B&amp;B</span>

      </li>

    <?php endif; ?>

  </ul>

  <!--=====================================
          Notificaciones y sesión
  ======================================--> 

  <ul class="navbar-nav ml-auto kb-topbar-right">

    <li class="nav-item dropdown kb-notif">

      <a class="nav-link kb-icon-link" data-toggle="dropdown" href="#" aria-expanded="false" aria-label="Notificaciones">

        <i class="far fa-bell"></i>

        <?php if($totalNotificaciones != 0): ?>
          <span class="badge kb-badge"><?php echo (int)$totalNotificaciones; ?></span>
        <?php endif; ?>

      </a>

      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right kb-notif-menu">

        <span class="dropdown-item dropdown-header"><?php echo (int)$totalNotificaciones; ?> notificaciones</span>

        <div class="dropdown-divider"></div>

        <?php if ($admin["perfil"] == "Administrador"): ?>

          <a href="reservas?not=0" class="dropdown-item kb-notif-item">
            <i class="far fa-calendar-alt"></i>
            <span><?php echo (int)$totalReservas; ?> reserva(s) nueva(s)</span>
          </a>

          <div class="dropdown-divider"></div>

        <?php endif; ?>

        <a href="testimonios?not=0" class="dropdown-item kb-notif-item">
          <i class="fas fa-user-check"></i>
          <span><?php echo (int)$totalTestimonios; ?> testimonio(s) nuevo(s)</span>
        </a>

      </div>

    </li>

    <li class="nav-item dropdown kb-user-menu">

      <a class="nav-link kb-user-toggle" data-toggle="dropdown" href="#" aria-expanded="false">

        <span class="kb-avatar-initial"><?php echo htmlspecialchars($kbInicialAdmin, ENT_QUOTES, "UTF-8"); ?></span>

        <span class="kb-user-copy d-none d-md-flex">
          <strong><?php echo htmlspecialchars($admin["nombre"], ENT_QUOTES, "UTF-8"); ?></strong>
          <small><?php echo htmlspecialchars($admin["perfil"], ENT_QUOTES, "UTF-8"); ?></small>
        </span>

        <i class="fas fa-chevron-down kb-user-caret d-none d-md-inline-block"></i>

      </a>

      <div class="dropdown-menu dropdown-menu-right kb-user-dropdown">

        <span class="dropdown-item-text kb-user-dropdown-head">
          <?php echo htmlspecialchars($admin["nombre"], ENT_QUOTES, "UTF-8"); ?><br>
          <small><?php echo htmlspecialchars($admin["perfil"], ENT_QUOTES, "UTF-8"); ?></small>
        </span>

        <div class="dropdown-divider"></div>

        <a href="inicio" class="dropdown-item"><i class="fas fa-chart-pie"></i> Dashboard</a>
        <a href="<?php echo $ruta; ?>" target="_blank" rel="noopener" class="dropdown-item"><i class="fas fa-globe"></i> Ver sitio</a>

        <div class="dropdown-divider"></div>

        <a href="cerrar-sesion" class="dropdown-item kb-logout-item"><i class="fas fa-power-off"></i> Cerrar sesión</a>

      </div>

    </li>

  </ul>

</nav>
