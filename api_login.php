<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

// Limpiar cualquier salida previa
if (ob_get_level()) ob_end_clean();

$datos = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($datos['accion']) && $datos['accion'] === 'login') {
    $usuario = $datos['usuario'] ?? '';
    $pass = $datos['password'] ?? '';

    $stmt = $conexion->prepare("SELECT * FROM administradores WHERE usuario = ?");
    $stmt->execute([$usuario]);
    $admin = $stmt->fetch();

    if ($admin) {
        // Verifica contra '1234' (texto plano) o contra el hash de la DB
        if ($pass === $admin['password'] || hash('sha256', $pass) === $admin['password']) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nombre'] = $admin['nombre_completo'];
            echo json_encode(['status' => 'success', 'nombre' => $admin['nombre_completo']]);
            exit;
        }
    }
    echo json_encode(['status' => 'error', 'message' => 'Usuario o contraseña incorrectos']);
    exit;
}