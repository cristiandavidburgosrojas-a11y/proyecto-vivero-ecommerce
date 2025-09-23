<?php
/**
 * Funciones auxiliares para el servicio web del vivero
 * GA7-220501096-AA5-EV01
 */

function sendResponse($statusCode, $message, $data = null) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    
    $response = [
        'status' => $statusCode >= 200 && $statusCode < 300 ? 'success' : 'error',
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit;
}

function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>