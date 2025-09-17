<?php
// Parámetros de conexión (ajusta según tu entorno)
$host = 'localhost';
$dbname = 'efficia_db';  // Nombre de la base de datos
$user = 'root';                   // Usuario de MySQL (phpMyAdmin)
$pass = 'kevorkian';                       // Contraseña (vacía por defecto en XAMPP/MAMP)



// Establecer conexión con PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("❌ Error de conexión a la base de datos: " . $e->getMessage());
}
?>
