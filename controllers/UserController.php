<?php
// controllers/UserController.php

require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;

    public function __construct($pdo) {
        $this->userModel = new User($pdo);
    }

    /**
     * Registrar un nuevo usuario (Register)
     */
    public function register() {
        $input = json_decode(file_get_contents('php://input'), true);

        // Validaciones básicas
        if (empty($input['name']) || empty($input['email']) || empty($input['password'])) {
            http_response_code(400);
            echo json_encode(["error" => "Nombre, email y contraseña son obligatorios"]);
            return;
        }

        if (!filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(["error" => "El correo electrónico no es válido"]);
            return;
        }

        if (strlen($input['password']) < 8) {
            http_response_code(400);
            echo json_encode(["error" => "La contraseña debe tener al menos 8 caracteres"]);
            return;
        }

        // Verificar si el email ya existe
        $existingUser = $this->userModel->findByEmail($input['email']);
        if ($existingUser) {
            http_response_code(409);
            echo json_encode(["error" => "Ya existe un usuario con este correo electrónico"]);
            return;
        }

        // Hashear la contraseña
        $hashedPassword = password_hash($input['password'], PASSWORD_BCRYPT);

        try {
            $stmt = $this->userModel->pdo->prepare(
                "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
            );
            
            $success = $stmt->execute([
                $input['name'],
                $input['email'],
                $hashedPassword
            ]);

            if ($success) {
                http_response_code(201);
                echo json_encode([
                    "message" => "Usuario registrado exitosamente",
                    "user_id" => $this->userModel->pdo->lastInsertId()
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["error" => "Error al registrar el usuario"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error interno: " . $e->getMessage()]);
        }
    }

    /**
     * Obtener información del usuario actual (perfil)
     */
    public function profile($userId) {
        try {
            $stmt = $this->userModel->pdo->prepare(
                "SELECT id, name, email, created_at FROM users WHERE id = ?"
            );
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if ($user) {
                echo json_encode($user);
            } else {
                http_response_code(404);
                echo json_encode(["error" => "Usuario no encontrado"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error interno"]);
        }
    }

    /**
     * Listar todos los usuarios (solo para admin - opcional)
     */
    public function index() {
        try {
            $stmt = $this->userModel->pdo->query(
                "SELECT id, name, email, created_at FROM users ORDER BY name"
            );
            $users = $stmt->fetchAll();
            
            echo json_encode($users);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => "Error al obtener usuarios"]);
        }
    }
}
?>