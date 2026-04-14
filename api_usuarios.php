<?php
// api_usuarios.php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php'; // Conectamos a la BD

$metodo = $_SERVER['REQUEST_METHOD'];

try {
    if ($metodo === 'GET') {
        // LEER: Obtener todos los usuarios
        $stmt = $conexion->query("SELECT * FROM usuarios ORDER BY nombre_completo ASC");
        $usuarios = $stmt->fetchAll();
        echo json_encode($usuarios);

    } elseif ($metodo === 'POST') {
        // CREAR: Añadir nuevo usuario
        $datos = json_decode(file_get_contents("php://input"), true);
        $nombre = $datos['nombre_completo'];
        $cargo = $datos['cargo'];

        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, cargo) VALUES (?, ?)");
        $stmt->execute([$nombre, $cargo]);
        echo json_encode(['status' => 'success', 'id' => $conexion->lastInsertId()]);

    } elseif ($metodo === 'DELETE') {
        // ELIMINAR: Borrar usuario por ID
        $datos = json_decode(file_get_contents("php://input"), true);
        $id = $datos['id'];

        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success']);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>