<?php

function iniciar_sesion($usuario_id) {
        $_SESSION['usuario_id'] = $usuario_id;
        $_SESSION['last_activity'] = time();
    }
    
    
    function sesion_activa() {
        return isset($_SESSION['usuario_id']) && (time() - $_SESSION['last_activity'] < SESSION_TIMEOUT);
    }
    
    
    function cerrar_sesion() {
        session_unset();
        session_destroy();
    }
    
    
    function check_session_or_redirect() {
        if (!sesion_activa()) {
            header("Location: ". BASE_URL . "/template/frontend/page-expired.php");
            exit;
        } else {
            $_SESSION['last_activity'] = time();
        }
    }

?>