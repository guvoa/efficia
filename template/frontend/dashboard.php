<?php
require_once '../../config/varglobal.php';
session_start();
require_once '../../helpers/session.php';
check_session_or_redirect();
?>
<h1>Bienvenido al Dashboard</h1>
<a href="#" onclick="logout()">Cerrar sesión</a>
<script>
function logout() {
    fetch('../../components/ajax_logout.php')
    .then(res => res.text())
    .then(() => window.location.href = '<?php echo BASE_URL; ?>/template/frontend/page-signin.php');
}
</script>