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
        $paciente = $this->pacienteModel->getById($id);
        if ($paciente) {
            echo json_encode($paciente);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Paciente no encontrado"]);
        }
    }

    public function store() {
        $data = json_decode(file_get_contents('php://input'), true);
        // Validaciones básicas
        if (empty($data['numero_documento']) || empty($data['nombre1']) || empty($data['apellido1'])) {
            http_response_code(400);
            echo json_encode(["error" => "Datos obligatorios faltantes"]);
            return;
        }
        if (!empty($data['correo']) && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(["error" => "Correo inválido"]);
            return;
        }

        if ($this->pacienteModel->create($data)) {
            http_response_code(201);
            echo json_encode(["message" => "Paciente creado exitosamente"]);
        } else {
            http_response_code(500);
            echo json_encode(["error" => "Error al crear paciente"]);
        }
    }

    // Puedes agregar update() y destroy() de forma similar
}
?>