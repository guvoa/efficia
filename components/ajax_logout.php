<?php
require_once __DIR__ . '/../config/db.php';
session_start();


if (isset($_SESSION['usuario_id'])) {
    $uid = $_SESSION['usuario_id'];
    registrar_log($conn, $uid, 'cierre de sesión');
    cerrar_sesion();
}
    echo 'cerrado';


function registrar_log($conn, $uid, $accion) {
    $stmt = $conn->prepare("INSERT INTO log (uid, hora_de_captura, fecha_de_captura, medio, estatus) VALUES (?, CURTIME(), CURDATE(), ?, 'Activo')");
    $stmt->bind_param("is", $uid, $accion);
    $stmt->execute();
    $stmt->close();
}
?>