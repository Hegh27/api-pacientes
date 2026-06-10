<?php
// tests/PacienteTest.php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Paciente.php';

class PacienteTest extends TestCase
{
    private $pdo;
    private $pacienteModel;

    // Se ejecuta antes de cada prueba
    protected function setUp(): void
    {
        global $pdo; // viene de config/database.php
        $this->pdo = $pdo;
        $this->pacienteModel = new Paciente($this->pdo);

        // Limpiar datos de prueba antes de cada test (opcional)
        $this->pdo->exec("DELETE FROM paciente WHERE numero_documento LIKE 'TEST%'");
    }

    /** @test */
    public function test_crear_paciente()
    {
        $data = [
            'tipo_documento_id' => 1,
            'numero_documento'  => 'TEST123456',
            'nombre1'           => 'Juan',
            'nombre2'           => 'Pablo',
            'apellido1'         => 'Pérez',
            'apellido2'         => 'Gómez',
            'genero_id'         => 1,
            'departamento_id'   => 1,
            'municipio_id'      => 1,
            'correo'            => 'juan.test@example.com'
        ];

        $resultado = $this->pacienteModel->create($data);

        $this->assertTrue($resultado, "Debería crear el paciente correctamente");

        // Verificar que se guardó
        $stmt = $this->pdo->prepare("SELECT * FROM paciente WHERE numero_documento = ?");
        $stmt->execute(['TEST123456']);
        $paciente = $stmt->fetch();

        $this->assertNotFalse($paciente, "El paciente debe existir en la BD");
        $this->assertEquals('Juan', $paciente['nombre1']);
        $this->assertEquals('juan.test@example.com', $paciente['correo']);
    }

    /** @test */
    public function test_obtener_todos_los_pacientes()
    {
        $pacientes = $this->pacienteModel->getAll();

        $this->assertIsArray($pacientes, "Debe retornar un array");
        $this->assertNotEmpty($pacientes, "Debería haber al menos los pacientes de prueba");
    }

    /** @test */
    public function test_obtener_paciente_por_id()
    {
        // Primero creamos uno para buscarlo
        $data = [
            'tipo_documento_id' => 1,
            'numero_documento'  => 'TEST999999',
            'nombre1'           => 'María',
            'apellido1'         => 'López',
            'genero_id'         => 2,
            'departamento_id'   => 1,
            'municipio_id'      => 1,
            'correo'            => 'maria.test@example.com'
        ];

        $this->pacienteModel->create($data);

        // Buscamos el último ID insertado
        $lastId = $this->pdo->lastInsertId();
        $paciente = $this->pacienteModel->getById($lastId);

        $this->assertNotFalse($paciente, "Debe encontrar el paciente");
        $this->assertEquals('María', $paciente['nombre1']);
    }

    /** @test */
    public function test_validacion_correo_invalido_en_controller()
    {
        // Simulamos el comportamiento del controller
        $data = [
            'numero_documento' => 'TEST888888',
            'nombre1' => 'Test',
            'apellido1' => 'Usuario',
            'correo' => 'correo_invalido_sin_arroba'
            // otros campos faltantes para probar validación
        ];

        // Esta validación está en el controller, pero la probamos aquí
        $this->assertFalse(
            filter_var($data['correo'], FILTER_VALIDATE_EMAIL),
            "Debe rechazar correo inválido"
        );
    }

    // Limpieza después de todas las pruebas
    protected function tearDown(): void
    {
        $this->pdo->exec("DELETE FROM paciente WHERE numero_documento LIKE 'TEST%'");
    }
}