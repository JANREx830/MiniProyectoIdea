<?php
// controllers/RegistroController.php
require_once __DIR__ . '/../models/Registro.php';

class RegistroController {
    private $modelo;

    public function __construct($db) {
        $this->modelo = new Registro($db);
    }

    public function procesarSolicitud($metodo, $datos) {
        header('Content-Type: application/json; charset=utf-8');
        try {
            if ($metodo === 'GET') {
                echo json_encode($this->modelo->obtenerTodos());
            } elseif ($metodo === 'POST') {
                if (empty($datos['usuario_id']) || empty($datos['tipo_evento'])) {
                    throw new Exception("Datos incompletos");
                }
                $this->modelo->registrar($datos['usuario_id'], $datos['tipo_evento']);
                echo json_encode(['status' => 'success']);
            } else {
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido']);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
