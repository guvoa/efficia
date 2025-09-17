<?php
require __DIR__ . '/../../config/varglobal.php';


$title = page_title('signin');

include __DIR__ . '/header.php';

?>
  <body>
    <!-- navbar -->
    <?php include 'header-navbar.php'; ?>
    <!-- navbar -->

    <div class="content content-fixed content-auth">
      <div class="container">
        <div class="media align-items-stretch justify-content-center ht-100p pos-relative">
          <div class="media-body align-items-center d-none d-lg-flex">
            <div class="mx-wd-600">
              <img src="https://placehold.co/1260x900" class="img-fluid" alt="">
            </div>
            <!-- <div class="pos-absolute b-0 l-0 tx-12 tx-center">
              Workspace design vector is created by <a href="https://www.freepik.com/pikisuperstar" target="_blank">pikisuperstar (freepik.com)</a>
            </div> -->
          </div><!-- media-body -->
          <form id="loginForm">
          <div class="sign-wrapper mg-lg-l-50 mg-xl-l-60">
            <div class="wd-100p">
              <h3 class="tx-color-01 mg-b-5">Iniciar sesión</h3>
              <p class="tx-color-03 tx-16 mg-b-40">¡Bienvenido! Inicia sesión para continuar.</p>
              <div id="msg"></div>
              <div class="form-group">
                <label>Dirección de correo electrónico</label>
                <input type="email" class="form-control" name="email" placeholder="nombre@tu-correo.com" required>
              </div>
              <div class="form-group">
                <div class="d-flex justify-content-between mg-b-5">
                  <label class="mg-b-0-f">Contraseña</label>
                  <a href="" class="tx-13">¿Has olvidado tu contraseña?</a>
                </div>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
              </div>
              <button class="btn btn-brand-02 w-100" type="submit">Iniciar sesión</button>
              <div class="divider-text">or</div>
              <!-- <div class="d-grid gap-2">
                <button class="btn btn-outline-facebook btn-block">Sign In With Facebook</button>
                <button class="btn btn-outline-twitter btn-block">Sign In With Twitter</button>
              </div> -->
              <div class="tx-13 mg-t-20 tx-center">¿No tienes una cuenta? <a href="page-signup.html">Solicita una cuenta</a></div>
            </div>
          </div><!-- sign-wrapper -->
          </form>
        </div><!-- media -->
      </div><!-- container -->
    </div><!-- content -->

    <footer class="footer">
      <div>
        <span>&copy; 2025 <?php echo APP_NAME; ?> v<?php echo APP_VERSION; ?>.</span>
        <span>Creado por <a href="https://www.uvp.mx"><?php echo APP_AUTHOR; ?></a></span>
      </div>
      <div>
        <nav class="nav">
          <a href="https://themeforest.net/licenses/standard" class="nav-link">Licenses</a>
          <a href="../../change-log.html" class="nav-link">Change Log</a>
          <a href="https://discordapp.com/invite/RYqkVuw" class="nav-link">Get Help</a>
        </nav>
      </div>
    </footer>

    <script src="../../lib/jquery/jquery.min.js"></script>
    <script src="../../lib/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../lib/feather-icons/feather.min.js"></script>
    <script src="../../lib/perfect-scrollbar/perfect-scrollbar.min.js"></script>

    <script src="../../assets/js/dashforge.js"></script>

    <!-- append theme customizer -->
    <script src="../../lib/js-cookie/js.cookie.js"></script>
    <script src="../../assets/js/dashforge.settings.js"></script>
    <script>

      document.getElementById("loginForm").onsubmit = function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        fetch('<?php echo BASE_URL; ?>/components/ajax_login.php', {
          method: 'POST',
          body: formData
        })
      .then(res => res.text())
      .then(data => {
        if (data === 'success') {
          window.location.href = '<?php echo BASE_URL; ?>/template/frontend/page-dashboard.php';
        } else {
          document.getElementById('msg').innerText = 'Credenciales incorrectas';
        }
      });
    }
      


      $(function(){
        'use script'

        window.darkMode = function(){
          $('.btn-white').addClass('btn-dark').removeClass('btn-white');
        }

        window.lightMode = function() {
          $('.btn-dark').addClass('btn-white').removeClass('btn-dark');
        }

        var hasMode = Cookies.get('df-mode');
        if(hasMode === 'dark') {
          darkMode();
        } else {
          lightMode();
        }
      })

    </script>
  </body>
</html>
