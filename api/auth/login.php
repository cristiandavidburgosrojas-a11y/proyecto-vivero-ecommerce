<?php
/**
 * Servicio Web de Login para el e-commerce del vivero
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

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        sendResponse(405, 'Método no permitido. Use POST.');
    }

    $input = json_decode(file_get_contents('php://input'), true);
    
    $email = sanitizeInput($input['email'] ?? '');
    $password = $input['password'] ?? '';

    if (empty($email) || empty($password)) {
        sendResponse(400, 'Email y contraseña son campos requeridos');
    }

    if (!isValidEmail($email)) {
        sendResponse(400, 'El formato del email no es válido');
    }

    $database = new Database();
    $db = $database->getConnection();

    $query = "SELECT id, nombre, email, password, tipo_usuario FROM usuarios WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    if ($stmt->rowCount() === 1) {
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($password === $usuario['password']) {
            $userData = [
                'id' => (int)$usuario['id'],
                'nombre' => $usuario['nombre'],
                'email' => $usuario['email'],
                'tipo_usuario' => $usuario['tipo_usuario']
            ];
            
            sendResponse(200, 'Autenticación satisfactoria para el vivero', [
                'usuario' => $userData
            ]);
        } else {
            sendResponse(401, 'Error en la autenticación: Contraseña incorrecta');
        }
    } else {
        sendResponse(401, 'Error en la autenticación: Usuario no encontrado');
    }

} catch (PDOException $e) {
    sendResponse(500, 'Error de base de datos: ' . $e->getMessage());
}
?>