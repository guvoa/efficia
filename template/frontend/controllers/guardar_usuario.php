<?php
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

try {
    $data = $_POST;

    // Hashea la contraseña
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

    // Preparar SQL
    $stmt = $pdo->prepare("
        INSERT INTO usuario (
            nombre, apellido_paterno, apellido_materno, matricula, usuario,
            password, telefono, fecha_captura, hora_captura, email,
            direccion, zip, rfc, direccion_fiscal, razon_social,
            imagen, imagen_usuario, status
        ) VALUES (
            :nombre, :apellido_paterno, :apellido_materno, :matricula, :usuario,
            :password, :telefono, :fecha_captura, :hora_captura, :email,
            :direccion, :zip, :rfc, :direccion_fiscal, :razon_social,
            :imagen, :imagen_usuario, :status
        )
    ");

    // Ejecutar
    $stmt->execute([
        ':nombre' => $data['nombre'],
        ':apellido_paterno' => $data['apellido_paterno'],
        ':apellido_materno' => $data['apellido_materno'],
        ':matricula' => $data['matricula'],
        ':usuario' => $data['usuario'],
        ':password' => $hashedPassword,
        ':telefono' => $data['telefono'],
        ':fecha_captura' => $data['fecha_captura'],
        ':hora_captura' => $data['hora_captura'],
        ':email' => $data['email'],
        ':direccion' => $data['direccion'],
        ':zip' => $data['zip'],
        ':rfc' => $data['rfc'],
        ':direccion_fiscal' => $data['direccion_fiscal'],
        ':razon_social' => $data['razon_social'],
        ':imagen' => $data['imagen'],
        ':imagen_usuario' => $data['imagen_usuario'],
        ':status' => $data['status']
    ]);

    echo json_encode(['success' => 'Usuario guardado correctamente']);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
