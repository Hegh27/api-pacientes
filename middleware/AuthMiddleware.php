<?php
// middleware/AuthMiddleware.php
require_once __DIR__ . '/../config/jwt.php';

function authMiddleware() {
    $headers = getallheaders();
    if (!isset($headers['Authorization'])) {
        http_response_code(401);
        echo json_encode(["error" => "Token no proporcionado"]);
        exit;
    }

    $token = str_replace('Bearer ', '', $headers['Authorization']);
    $payload = validateJWT($token);

    if (!$payload) {
        http_response_code(401);
        echo json_encode(["error" => "Token inválido o expirado"]);
        exit;
    }

    return $payload;
}
?>