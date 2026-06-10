<?php
// config/database.php
$host = 'localhost';
$db   = 'hospital_pacientes';
$user = 'root';           // usuario por defecto de XAMPP
$pass = '1234';               // contraseña por defecto de XAMPP es vacía

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}