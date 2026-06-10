<?php
// models/Paciente.php

class Paciente {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "
            SELECT p.id, p.numero_documento, p.nombre1, p.nombre2, 
                   p.apellido1, p.apellido2, p.correo,
                   t.nombre as tipo_doc, 
                   g.nombre as genero,
                   d.nombre as departamento,
                   m.nombre as municipio
            FROM paciente p 
            JOIN tipos_documento t ON p.tipo_documento_id = t.id 
            JOIN genero g ON p.genero_id = g.id 
            JOIN departamentos d ON p.departamento_id = d.id 
            JOIN municipios m ON p.municipio_id = m.id 
            ORDER BY p.apellido1, p.apellido2 
            LIMIT 50
        ";
        
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare("
            SELECT p.*, 
                   t.nombre as tipo_doc, 
                   g.nombre as genero,
                   d.nombre as departamento, 
                   m.nombre as municipio
            FROM paciente p 
            JOIN tipos_documento t ON p.tipo_documento_id = t.id 
            JOIN genero g ON p.genero_id = g.id 
            JOIN departamentos d ON p.departamento_id = d.id 
            JOIN municipios m ON p.municipio_id = m.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO paciente 
                (tipo_documento_id, numero_documento, nombre1, nombre2, apellido1, apellido2, 
                 genero_id, departamento_id, municipio_id, correo) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['tipo_documento_id'], 
            $data['numero_documento'], 
            $data['nombre1'],
            $data['nombre2'] ?? null, 
            $data['apellido1'], 
            $data['apellido2'] ?? null,
            $data['genero_id'], 
            $data['departamento_id'], 
            $data['municipio_id'],
            $data['correo'] ?? null
        ]);
    }

        public function update($id, $data) {
        $sql = "UPDATE paciente SET 
                tipo_documento_id = ?, 
                numero_documento = ?, 
                nombre1 = ?, 
                nombre2 = ?, 
                apellido1 = ?, 
                apellido2 = ?, 
                genero_id = ?, 
                departamento_id = ?, 
                municipio_id = ?, 
                correo = ? 
                WHERE id = ?";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            $data['tipo_documento_id'], 
            $data['numero_documento'], 
            $data['nombre1'],
            $data['nombre2'] ?? null, 
            $data['apellido1'], 
            $data['apellido2'] ?? null,
            $data['genero_id'], 
            $data['departamento_id'], 
            $data['municipio_id'],
            $data['correo'] ?? null,
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM paciente WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>