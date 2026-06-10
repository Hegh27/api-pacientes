<?php
// controllers/PacienteController.php
require_once __DIR__ . '/../models/Paciente.php';

class PacienteController {
    private $pacienteModel;

    public function __construct($pdo) {
        $this->pacienteModel = new Paciente($pdo);
    }

public function index() {
        try {
            $pacientes = $this->pacienteModel->getAll();
            
            echo json_encode([
                "success" => true,
                "total" => count($pacientes),
                "message" => "Listado de pacientes (máximo 50)",
                "data" => $pacientes
            ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Error al obtener los pacientes: " . $e->getMessage()
            ]);
        }
    }

    public function show($id) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "ID inválido"]);
                return;
            }

            $paciente = $this->pacienteModel->getById($id);

            if ($paciente) {
                echo json_encode([
                    "success" => true,
                    "data" => $paciente
                ]);
            } else {
                http_response_code(404);
                echo json_encode(["success" => false, "error" => "Paciente no encontrado"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Error interno: " . $e->getMessage()
            ]);
        }
    }

public function store() {
        try {
            $data = json_decode(file_get_contents('php://input'), true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "JSON inválido"]);
                return;
            }

            // Validaciones
            if (empty($data['numero_documento']) || empty($data['nombre1']) || empty($data['apellido1'])) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "Faltan datos obligatorios: número de documento, nombre1 y apellido1"]);
                return;
            }

            if (!empty($data['correo']) && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "Correo electrónico inválido"]);
                return;
            }

            $resultado = $this->pacienteModel->create($data);

            if ($resultado) {
                http_response_code(201);
                echo json_encode([
                    "success" => true,
                    "message" => "Paciente creado exitosamente"
                ]);
            } else {
                http_response_code(500);
                echo json_encode(["success" => false, "error" => "No se pudo guardar en la base de datos"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "success" => false,
                "error" => "Error interno: " . $e->getMessage()
            ]);
        }
    }
    public function update($id) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "ID inválido"]);
                return;
            }

            $data = json_decode(file_get_contents('php://input'), true);

            if (empty($data['numero_documento']) || empty($data['nombre1']) || empty($data['apellido1'])) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "Faltan datos obligatorios"]);
                return;
            }

            $resultado = $this->pacienteModel->update($id, $data);

            echo json_encode([
                "success" => $resultado,
                "message" => $resultado ? "Paciente actualizado correctamente" : "No se pudo actualizar"
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => "Error interno: " . $e->getMessage()]);
        }
    }

    public function destroy($id) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "ID inválido"]);
                return;
            }

            $resultado = $this->pacienteModel->delete($id);

            echo json_encode([
                "success" => $resultado,
                "message" => $resultado ? "Paciente eliminado correctamente" : "No se pudo eliminar"
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["success" => false, "error" => "Error interno: " . $e->getMessage()]);
        }
    }

    
    

    // Puedes agregar update() y destroy() de forma similar
}
?>