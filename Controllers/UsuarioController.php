<?php
// controllers/UsuarioController.php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $usuarioModel;

    public function __construct($db) {
        $this->usuarioModel = new Usuario($db);
    }

    public function procesarSolicitud($metodo, $datos) {
        try {
            switch ($metodo) {
                case 'GET':
                    $usuarios = $this->usuarioModel->obtenerTodos();
                    echo json_encode($usuarios);
                    break;

                case 'POST':
                    if (empty($datos['nombre_completo']) || empty($datos['cargo'])) {
                        throw new Exception("Datos incompletos");
                    }
                    $id = $this->usuarioModel->crear($datos['nombre_completo'], $datos['cargo']);
                    echo json_encode(['status' => 'success', 'id' => $id]);
                    break;

                case 'PUT':
                    if (empty($datos['id']) || empty($datos['nombre_completo']) || empty($datos['cargo'])) {
                        throw new Exception("Datos incompletos para actualizar");
                    }
                    $this->usuarioModel->actualizar($datos['id'], $datos['nombre_completo'], $datos['cargo']);
                    echo json_encode(['status' => 'success']);
                    break;

                case 'DELETE':
                    if (empty($datos['id'])) {
                        throw new Exception("ID no proporcionado");
                    }
                    $this->usuarioModel->eliminar($datos['id']);
                    echo json_encode(['status' => 'success']);
                    break;

                default:
                    http_response_code(405);
                    echo json_encode(['error' => 'Método no permitido']);
                    break;
            }
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'error' => 'Error de Base de Datos: ' . $e->getMessage()]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
        }
    }
}
?>
