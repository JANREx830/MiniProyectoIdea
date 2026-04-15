<?php
// api_usuarios.php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php'; 

$metodo = $_SERVER['REQUEST_METHOD'];
$datos = json_decode(file_get_contents("php://input"), true);

try {
    if ($metodo === 'GET') {
        $stmt = $conexion->query("SELECT * FROM usuarios ORDER BY nombre_completo ASC");
        $usuarios = $stmt->fetchAll();
        echo json_encode($usuarios);

    } elseif ($metodo === 'POST') {
        // Validación estricta para evitar errores de ENUM en la BD
        if (empty($datos['nombre_completo']) || empty($datos['cargo'])) {
             throw new Exception("Datos incompletos");
        }
        
        $nombre = $datos['nombre_completo'];
        $cargo = $datos['cargo'];

        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_completo, cargo) VALUES (?, ?)");
        $stmt->execute([$nombre, $cargo]);
        echo json_encode(['status' => 'success', 'id' => $conexion->lastInsertId()]);

    } elseif ($metodo === 'PUT') {
        // Validación de datos para actualización
        if (empty($datos['id']) || empty($datos['nombre_completo']) || empty($datos['cargo'])) {
            throw new Exception("Datos incompletos para actualizar");
        }

        $id = $datos['id'];
        $nombre = $datos['nombre_completo'];
        $cargo = $datos['cargo'];

        $stmt = $conexion->prepare("UPDATE usuarios SET nombre_completo = ?, cargo = ? WHERE id = ?");
        $stmt->execute([$nombre, $cargo, $id]);
        
        echo json_encode(['status' => 'success']);

    } elseif ($metodo === 'DELETE') {
        if (empty($datos['id'])) {
             throw new Exception("ID no proporcionado");
        }
        
        $id = $datos['id'];

        // Gracias a la restricción ON DELETE CASCADE en tu SQL, 
        // esto borrará también los registros en registros_acceso automáticamente.
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['status' => 'success']);
        
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
    }

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'error' => 'Error de Base de Datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
}
?>