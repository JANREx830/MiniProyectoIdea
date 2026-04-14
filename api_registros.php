<?php
// api_registros.php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    if ($metodo === 'GET') {
        // LEER: Traer historial cruzando la tabla de registros con la de usuarios
        $sql = "SELECT r.id, u.nombre_completo, u.cargo, r.tipo_evento, r.fecha_hora 
                FROM registros_acceso r 
                JOIN usuarios u ON r.usuario_id = u.id 
                ORDER BY r.fecha_hora DESC LIMIT 50";
        $stmt = $conexion->query($sql);
        $registros = $stmt->fetchAll();
        echo json_encode($registros);

    } elseif ($metodo === 'POST') {
        // CREAR: Registrar entrada o salida
        $datos = json_decode(file_get_contents("php://input"), true);
        $usuario_id = $datos['usuario_id'];
        $tipo_evento = $datos['tipo_evento']; // 'Entrada' o 'Salida'

        $stmt = $conexion->prepare("INSERT INTO registros_acceso (usuario_id, tipo_evento) VALUES (?, ?)");
        $stmt->execute([$usuario_id, $tipo_evento]);
        echo json_encode(['status' => 'success']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>