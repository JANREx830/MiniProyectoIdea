<?php
// api_login.php
session_start();
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$datos = json_decode(file_get_contents("php://input"), true);
$metodo = $_SERVER['REQUEST_METHOD'];

if ($metodo === 'POST' && isset($datos['accion'])) {
    if ($datos['accion'] === 'login') {
        $usuario = $datos['usuario'];
        $pass = $datos['password'];

        $stmt = $conexion->prepare("SELECT * FROM administradores WHERE usuario = ? AND password = ?");
        $stmt->execute([$usuario, $pass]);
        $admin = $stmt->fetch();

        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_nombre'] = $admin['nombre_completo'];
            echo json_encode(['status' => 'success', 'nombre' => $admin['nombre_completo']]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Credenciales incorrectas']);
        }
    } elseif ($datos['accion'] === 'logout') {
        session_destroy();
        echo json_encode(['status' => 'success']);
    }
}
?>