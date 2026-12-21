<body class="hold-transition login-page kb-login-page">

  <div class="kb-login-ambient" aria-hidden="true">
    <span></span>
    <span></span>
  </div>

  <div class="login-box kb-login-box">

    <div class="login-logo kb-login-logo">

      <a href="<?php echo $ruta; ?>" aria-label="Killari B&amp;B">

        <img src="<?php echo $ruta; ?>vistas/img/logo-killari-mark.svg" alt="">

        <span class="kb-login-brand">Killari <em>B&amp;B</em></span>
        <small>Panel de administración</small>

      </a>
    
    </div>

    <div class="card kb-login-card">

      <div class="card-body login-card-body">

        <p class="login-box-msg"><strong>Acceso al sistema</strong><span>Ingresa con tu cuenta autorizada</span></p>

        <form method="post">
          <?php echo Seguridad::campoCsrf(); ?>

          <div class="input-group mb-3">

            <input type="text" class="form-control" placeholder="Usuario" name="ingresoUsuario" autocomplete="username" required>

            <div class="input-group-append">

              <div class="input-group-text">

                <span class="far fa-user"></span>

              </div>

            </div>

          </div>

          <div class="input-group mb-3">

            <input type="password" class="form-control" placeholder="Contraseña" name="ingresoPassword" autocomplete="current-password" required>

            <div class="input-group-append">

              <div class="input-group-text">

                <span class="fas fa-lock"></span>

              </div>

            </div>

          </div>        

          <button type="submit" class="btn btn-primary btn-block btn-flat kb-login-btn">Ingresar</button>

           <?php

          $ingreso = new ControladorAdministradores();
          $ingreso -> ctrIngresoAdministradores(); 


          ?>     
   
        </form>

        <p class="kb-login-help"><i class="fas fa-shield-alt"></i> Acceso exclusivo para personal autorizado de Killari B&amp;B.</p>

      </div>
 
    </div>

    <p class="kb-login-foot">Ollantaytambo · Cusco · Perú</p>

  </div>

</body>
