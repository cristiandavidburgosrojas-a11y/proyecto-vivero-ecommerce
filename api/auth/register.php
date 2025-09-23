<?php
/**
 * Servicio Web de Registro para el e-commerce del vivero
 * GA7-220501096-AA5-EV01
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config/database.php';
require_once '../config/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $nombre = sanitizeInput($input['nombre'] ?? '');
    $email = sanitizeInput($input['email'] ?? '');
    $password = $input['password'] ?? '';
    
    // Validaciones
    if (empty($nombre) || empty($email) || empty($password)) {
        sendResponse(400, 'Todos los campos son requeridos: nombre, email, password');
    }
    
    if (!isValidEmail($email)) {
        sendResponse(400, 'El formato del email no es válido');
    }
    
    if (strlen($password) < 6) {
        sendResponse(400, 'La contraseña debe tener al menos 6 caracteres');
    }
    
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        // Verificar si el email ya existe
        $checkQuery = "SELECT id FROM usuarios WHERE email = :email";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':email', $email);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            sendResponse(409, 'El email ya está registrado en el vivero');
        }
        
        // Insertar nuevo usuario
        $insertQuery = "INSERT INTO usuarios (nombre, email, password, tipo_usuario) 
                       VALUES (:nombre, :email, :password, 'cliente')";
        $insertStmt = $db->prepare($insertQuery);
        $insertStmt->bindParam(':nombre', $nombre);
        $insertStmt->bindParam(':email', $email);
        $insertStmt->bindParam(':password', $password);
        
        if ($insertStmt->execute()) {
            $userId = $db->lastInsertId();
            
            sendResponse(201, 'Usuario registrado exitosamente en el vivero', [
                'usuario' => [
                    'id' => (int)$userId,
                    'nombre' => $nombre,
                    'email' => $email,
                    'tipo_usuario' => 'cliente'
                ]
            ]);
        } else {
            sendResponse(500, 'Error al registrar el usuario en el vivero');
        }
        
    } catch (PDOException $e) {
        sendResponse(500, 'Error de base de datos en el vivero: ' . $e->getMessage());
    }
} else {
    sendResponse(405, 'Método no permitido');
}
?>