<?php
// index.php - Router mejorado
error_reporting(E_ALL);
ini_set('display_errors', 0); // ← Importante: NO mostrar errores como HTML

header("Content-Type: application/json; charset=utf-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once 'config/database.php';
require_once 'middleware/AuthMiddleware.php';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once 'config/database.php';
require_once 'middleware/AuthMiddleware.php';

$requestMethod = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Limpiar la URI (quitar carpeta del proyecto y index.php)
$uri = str_replace('/api-pacientes/', '/', $uri);           // Cambia según nombre de tu carpeta
$uri = str_replace('/index.php', '', $uri);
$uri = trim($uri, '/');

$segments = explode('/', $uri);

if (empty($segments[0])) {
    http_response_code(400);
    echo json_encode(["error" => "Ruta vacía"]);
    exit;
}

// ==================== RUTAS ====================

// Auth Login (público)
if ($segments[0] === 'auth' && $segments[1] === 'login' && $requestMethod === 'POST') {
    require_once 'controllers/AuthController.php';
    $controller = new AuthController($pdo);
    $controller->login();
    exit;
}

// Registro de usuarios (público)
if ($segments[0] === 'users' && $requestMethod === 'POST') {
    require_once 'controllers/UserController.php';
    $controller = new UserController($pdo);
    $controller->register();
    exit;
}

// Rutas protegidas (requieren JWT)
if ($segments[0] === 'pacientes') {
    authMiddleware();   // Verifica token

    require_once 'controllers/PacienteController.php';
    $controller = new PacienteController($pdo);

    $id = $segments[1] ?? null;

        switch ($requestMethod) {
        case 'GET':
            $id ? $controller->show($id) : $controller->index();
            break;
        case 'POST':
            $controller->store();
            break;
        case 'PUT':
            if ($id) $controller->update($id);
            break;
        case 'DELETE':
            if ($id) $controller->destroy($id);
            break;
        default:
            http_response_code(405);
            echo json_encode(["success" => false, "error" => "Método no permitido"]);
    }
    exit;
}

if ($segments[0] === 'users' && $requestMethod === 'GET') {
    authMiddleware();
    require_once 'controllers/UserController.php';
    $controller = new UserController($pdo);
    $id = $segments[1] ?? null;
    $id ? $controller->profile($id) : $controller->index();
    exit;
}

// Ruta no encontrada
http_response_code(404);
echo json_encode(["error" => "Ruta no encontrada", "uri" => $uri, "segments" => $segments]);
?>