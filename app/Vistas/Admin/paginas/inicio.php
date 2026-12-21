<?php 

  if($admin["perfil"] != "Administrador"){

    echo '<script>

      window.location = "banner";

    </script>';

    return;

  }

  /*=============================================
  DATOS REALES DEL DASHBOARD
  =============================================*/

  $resumenDashboard = ControladorInicio::ctrResumenDashboard();
  $habitacionesEstado = ControladorInicio::ctrEstadoHabitaciones();
  $actividadReciente = ControladorInicio::ctrActividadReciente();

  $diasSemana = array("domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado");
  $meses = array("enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre");

  $fechaHoyTexto = $diasSemana[(int)date("w")] . ", " . date("j") . " de " . $meses[(int)date("n") - 1] . " de " . date("Y");

  $nombreAdmin = trim((string)$admin["nombre"]);
  $primerNombre = $nombreAdmin !== "" ? explode(" ", $nombreAdmin)[0] : "Administrador";

 ?>

 <div class="content-wrapper kb-dashboard">

  <section class="content kb-dashboard-content">

    <div class="container-fluid">

      <!--=====================================
      BIENVENIDA
      ======================================-->

      <div class="kb-welcome">

        <div class="kb-welcome-copy">

          <span class="kb-welcome-eyebrow">Panel de control</span>
          <h1>¡Hola, <?php echo htmlspecialchars($primerNombre, ENT_QUOTES, "UTF-8"); ?>!</h1>
          <p>Este es el resumen real de Killari B&amp;B. Los indicadores se calculan con las reservas y pagos registrados en el sistema.</p>

        </div>

        <div class="kb-welcome-date">
          <i class="far fa-calendar-alt"></i>
          <span><?php echo htmlspecialchars($fechaHoyTexto, ENT_QUOTES, "UTF-8"); ?></span>
          <small>Datos al <?php echo date("H:i"); ?> h</small>
        </div>

      </div>

      <!--=====================================
      INDICADORES REALES
      ======================================-->

      <div class="kb-kpi-grid">

        <article class="kb-kpi">

          <span class="kb-kpi-icon kb-kpi-icon--gold"><i class="fas fa-bed"></i></span>

          <div class="kb-kpi-copy">
            <span class="kb-kpi-label">Ocupación actual</span>
            <strong><?php echo number_format((float)$resumenDashboard["ocupacion_pct"], 1, ".", ""); ?><small>%</small></strong>
            <span class="kb-kpi-sub"><?php echo (int)$resumenDashboard["habitaciones_ocupadas"]; ?> de <?php echo (int)$resumenDashboard["total_habitaciones"]; ?> habitaciones ocupadas</span>
          </div>

        </article>

        <article class="kb-kpi">

          <span class="kb-kpi-icon kb-kpi-icon--blue"><i class="far fa-calendar-check"></i></span>

          <div class="kb-kpi-copy">
            <span class="kb-kpi-label">Reservas hoy</span>
            <strong><?php echo (int)$resumenDashboard["reservas_hoy"]; ?></strong>
            <span class="kb-kpi-sub">registradas hoy en el sistema</span>
          </div>

        </article>

        <article class="kb-kpi">

          <span class="kb-kpi-icon kb-kpi-icon--green"><i class="fas fa-wallet"></i></span>

          <div class="kb-kpi-copy">
            <span class="kb-kpi-label">Ingresos del día</span>
            <strong><small class="kb-kpi-currency">S/</small><?php echo number_format((float)$resumenDashboard["ingresos_hoy"], 2); ?></strong>
            <span class="kb-kpi-sub">pagos confirmados hoy</span>
          </div>

        </article>

        <article class="kb-kpi">

          <span class="kb-kpi-icon kb-kpi-icon--violet"><i class="fas fa-users"></i></span>

          <div class="kb-kpi-copy">
            <span class="kb-kpi-label">Huéspedes alojados</span>
            <strong><?php echo (int)$resumenDashboard["huespedes_en_casa"]; ?></strong>
            <span class="kb-kpi-sub">en reservas activas hoy</span>
          </div>

        </article>

      </div>

      <div class="kb-data-note">
        <i class="fas fa-info-circle"></i>
        <span>Indicadores calculados en tiempo real. «Ingresos del día» suma los pagos confirmados hoy, según su fecha de pago.</span>
      </div>

      <!--=====================================
      OPERACIONES
      ======================================-->

      <section class="kb-panel kb-operations">

        <div class="kb-panel-head">
          <div>
            <span class="kb-panel-eyebrow">Accesos rápidos</span>
            <h2>Operaciones principales</h2>
          </div>
          <a href="<?php echo $ruta; ?>" target="_blank" rel="noopener" class="kb-panel-link">Ver sitio <i class="fas fa-external-link-alt"></i></a>
        </div>

        <div class="kb-op-grid">

          <a href="reservas" class="kb-op">
            <span class="kb-op-icon"><i class="far fa-calendar-alt"></i></span>
            <span><strong>Reservas</strong><small>Listar y gestionar</small></span>
            <i class="fas fa-chevron-right kb-op-arrow"></i>
          </a>

          <a href="habitaciones" class="kb-op">
            <span class="kb-op-icon"><i class="fas fa-bed"></i></span>
            <span><strong>Habitaciones</strong><small>Inventario real</small></span>
            <i class="fas fa-chevron-right kb-op-arrow"></i>
          </a>

          <a href="usuarios" class="kb-op">
            <span class="kb-op-icon"><i class="fas fa-users"></i></span>
            <span><strong>Huéspedes</strong><small>Cuentas registradas</small></span>
            <i class="fas fa-chevron-right kb-op-arrow"></i>
          </a>

          <a href="reservas" class="kb-op">
            <span class="kb-op-icon"><i class="fas fa-credit-card"></i></span>
            <span><strong>Pagos</strong><small>Confirmar en Reservas</small></span>
            <i class="fas fa-chevron-right kb-op-arrow"></i>
          </a>

          <a href="<?php echo $ruta; ?>#buscar" target="_blank" rel="noopener" class="kb-op">
            <span class="kb-op-icon"><i class="fas fa-plus"></i></span>
            <span><strong>Nueva reserva</strong><small>Buscador público</small></span>
            <i class="fas fa-chevron-right kb-op-arrow"></i>
          </a>

          <a href="categorias" class="kb-op">
            <span class="kb-op-icon"><i class="fas fa-layer-group"></i></span>
            <span><strong>Categorías</strong><small>Tarifas y fotos</small></span>
            <i class="fas fa-chevron-right kb-op-arrow"></i>
          </a>

        </div>

      </section>

      <!--=====================================
      HABITACIONES + ACTIVIDAD
      ======================================-->

      <div class="kb-dashboard-grid">

        <section class="kb-panel kb-rooms-panel">

          <div class="kb-panel-head">
            <div>
              <span class="kb-panel-eyebrow">Disponibilidad en vivo</span>
              <h2>Estado de habitaciones</h2>
            </div>
            <a href="habitaciones" class="kb-panel-link">Gestionar <i class="fas fa-arrow-right"></i></a>
          </div>

          <div class="kb-legend">
            <span><i class="kb-dot kb-dot--free"></i> Disponible</span>
            <span><i class="kb-dot kb-dot--busy"></i> Ocupada</span>
            <span><i class="kb-dot kb-dot--clean"></i> En limpieza</span>
          </div>

          <div class="kb-room-status-grid">

            <?php if (!empty($habitacionesEstado)): ?>

              <?php foreach ($habitacionesEstado as $habitacion): ?>

                <?php
                  $estaOcupada = ((int)$habitacion["ocupada"] > 0);
                  $enLimpieza = (!$estaOcupada && (int)$habitacion["salida_hoy"] > 0);

                  if ($estaOcupada) {
                    $estadoClase = "busy";
                    $estadoTexto = "Ocupada";
                    $estadoIcono = "fas fa-user";
                  } elseif ($enLimpieza) {
                    $estadoClase = "clean";
                    $estadoTexto = "En limpieza";
                    $estadoIcono = "fas fa-broom";
                  } else {
                    $estadoClase = "free";
                    $estadoTexto = "Disponible";
                    $estadoIcono = "fas fa-check";
                  }

                  $imagenHabitacion = "";
                  $galeriaHabitacion = json_decode((string)$habitacion["galeria"], true);

                  if (is_array($galeriaHabitacion) && !empty($galeriaHabitacion[0])) {
                    $imagenHabitacion = $rutaBackend . $galeriaHabitacion[0];
                  }
                ?>

                <article class="kb-room-status kb-room-status--<?php echo $estadoClase; ?>">

                  <div class="kb-room-status-media">

                    <?php if ($imagenHabitacion !== ""): ?>
                      <img src="<?php echo htmlspecialchars($imagenHabitacion, ENT_QUOTES, "UTF-8"); ?>" alt="Habitación <?php echo (int)$habitacion["id_h"]; ?>" loading="lazy">
                    <?php else: ?>
                      <span class="kb-room-status-noimg"><i class="fas fa-bed"></i></span>
                    <?php endif; ?>

                    <span class="kb-room-status-code">Hab. <?php echo str_pad((string)$habitacion["id_h"], 2, "0", STR_PAD_LEFT); ?></span>

                  </div>

                  <div class="kb-room-status-body">

                    <strong><?php echo htmlspecialchars($habitacion["categoria"] . " " . $habitacion["estilo"], ENT_QUOTES, "UTF-8"); ?></strong>

                    <span class="kb-room-status-tag kb-room-status-tag--<?php echo $estadoClase; ?>">
                      <i class="<?php echo $estadoIcono; ?>"></i> <?php echo $estadoTexto; ?>
                    </span>

                  </div>

                </article>

              <?php endforeach; ?>

            <?php else: ?>

              <div class="kb-empty">
                <i class="fas fa-bed"></i>
                <p>No hay habitaciones registradas todavía.</p>
                <a href="habitaciones" class="kb-panel-link">Crear la primera habitación</a>
              </div>

            <?php endif; ?>

          </div>

          <p class="kb-panel-footnote">
            <i class="fas fa-circle-info"></i>
            «En limpieza» se calcula con las salidas de hoy. Mantenimiento requiere un módulo de incidencias que todavía no existe; no se simula.
          </p>

        </section>

        <aside class="kb-panel kb-activity-panel">

          <div class="kb-panel-head">
            <div>
              <span class="kb-panel-eyebrow">Movimientos registrados</span>
              <h2>Actividad reciente</h2>
            </div>
            <a href="reservas" class="kb-panel-link">Ver todas <i class="fas fa-arrow-right"></i></a>
          </div>

          <div class="kb-activity-list">

            <?php if (!empty($actividadReciente)): ?>

              <?php foreach ($actividadReciente as $actividad): ?>

                <?php
                  $estadoPago = strtolower(trim((string)$actividad["estado_pago"]));
                  $clasePago = "pending";
                  $textoPago = $estadoPago !== "" ? ucfirst($estadoPago) : "Sin estado";

                  if ($estadoPago === "pagado") {
                    $clasePago = "paid";
                    $textoPago = "Pagado";
                  } elseif ($estadoPago === "rechazado") {
                    $clasePago = "rejected";
                    $textoPago = "Rechazado";
                  } elseif ($estadoPago === "por confirmar") {
                    $clasePago = "review";
                    $textoPago = "Por confirmar";
                  } elseif ($estadoPago === "pendiente") {
                    $clasePago = "pending";
                    $textoPago = "Pendiente";
                  }

                  $fechaActividad = $actividad["fecha_reserva"];
                  $fechaActividadTexto = ($fechaActividad && $fechaActividad !== "0000-00-00 00:00:00")
                    ? date("d/m/Y H:i", strtotime($fechaActividad))
                    : "Sin fecha";

                  $fechaIngresoTexto = !empty($actividad["fecha_ingreso"]) ? (string)$actividad["fecha_ingreso"] : "Sin fecha histórica";
                  $fechaSalidaTexto = !empty($actividad["fecha_salida"]) ? (string)$actividad["fecha_salida"] : "Sin fecha histórica";
                ?>

                <article class="kb-activity-item">

                  <span class="kb-activity-icon kb-activity-icon--<?php echo $clasePago; ?>">
                    <i class="far fa-calendar-check"></i>
                  </span>

                  <div class="kb-activity-copy">

                    <div class="kb-activity-top">
                      <strong><?php echo htmlspecialchars($actividad["cliente"] ?: "Huésped sin cuenta", ENT_QUOTES, "UTF-8"); ?></strong>
                      <span class="kb-status-pill kb-status-pill--<?php echo $clasePago; ?>"><?php echo htmlspecialchars($textoPago, ENT_QUOTES, "UTF-8"); ?></span>
                    </div>

                    <p><?php echo htmlspecialchars($actividad["descripcion_reserva"], ENT_QUOTES, "UTF-8"); ?></p>

                    <div class="kb-activity-meta">
                      <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($fechaIngresoTexto, ENT_QUOTES, "UTF-8"); ?> → <?php echo htmlspecialchars($fechaSalidaTexto, ENT_QUOTES, "UTF-8"); ?></span>
                      <span><i class="fas fa-receipt"></i> S/<?php echo number_format((float)$actividad["pago_reserva"], 2); ?></span>
                    </div>

                    <small class="kb-activity-time"><i class="far fa-clock"></i> <?php echo htmlspecialchars($fechaActividadTexto, ENT_QUOTES, "UTF-8"); ?> · <?php echo htmlspecialchars($actividad["codigo_reserva"], ENT_QUOTES, "UTF-8"); ?></small>

                  </div>

                </article>

              <?php endforeach; ?>

            <?php else: ?>

              <div class="kb-empty kb-empty--compact">
                <i class="far fa-calendar"></i>
                <p>Aún no hay reservas registradas.</p>
              </div>

            <?php endif; ?>

          </div>

          <p class="kb-panel-footnote">
            <i class="fas fa-circle-info"></i>
            No existe una bitácora de auditoría separada; se muestran las reservas más recientes registradas en el sistema.
          </p>

        </aside>

      </div>

      <!--=====================================
      PIE DE DATOS
      ======================================-->

      <div class="kb-dashboard-footer">
        <span><i class="fas fa-shield-alt"></i> Información protegida por rol. El Empleado no accede a este resumen.</span>
        <span>Killari B&amp;B · Ollantaytambo · Cusco · Perú</span>
      </div>

    </div>

  </section>

</div>
