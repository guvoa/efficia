<?php
    require_once __DIR__ . '/../config/db.php';
    require_once __DIR__ . '/../config/varglobal.php';
    require_once __DIR__ . '/../helpers/funciones.php';
    
    session_start();

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
        try {
        $stmt = $pdo->prepare("SELECT id, password FROM usuario WHERE email = ? AND status = 'Activo'");
        $stmt->bindParam(1, $email, PDO::PARAM_STR);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo (["error" => $e->getMessage()]);
        }


        if ($result && is_array($result) && count($result) > 0) {
            $user = $result[0];
           
            if (password_verify($password, $user['password'])) {
                debug("entro a verificar la contraseña");
                iniciar_sesion($user['id']);
                registrar_log($pdo, $user['id'], 'inicio de sesión');
                echo 'success';
            } else {
                echo 'error'; // contraseña incorrecta
            }
        } else {
            echo 'error'; // usuario no encontrado o error en la consulta
        }
        
        // Cierre de statement (correcto si usas mysqli, no necesario con PDO)
        if (isset($stmt) && $stmt instanceof PDOStatement) {
            $stmt = null; // con PDO se libera así
        }
        

    function registrar_log($conn, $uid, $accion) {
        $stmt = $conn->prepare("INSERT INTO log (uid, hora_de_captura, fecha_de_captura, medio, estatus) VALUES (?, CURTIME(), CURDATE(), ?, 'Activo')");
        $stmt->bind_param("is", $uid, $accion);
        $stmt->execute();
        $stmt->close();
    }
?>