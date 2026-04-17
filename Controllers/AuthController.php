<?php
// controllers/AuthController.php
require_once __DIR__ . '/../models/Admin.php';

class AuthController {
    private $modelo;

    public function __construct($db) {
        $this->modelo = new Admin($db);
    }

    public function procesarSolicitud($metodo, $datos) {
        header('Content-Type: application/json; charset=utf-8');
        
        if (ob_get_level()) ob_end_clean(); // Limpiar salidas previas

        if ($metodo === 'POST' && isset($datos['accion'])) {
            if ($datos['accion'] === 'login') {
                $usuario = $datos['usuario'] ?? '';
                $pass = $datos['password'] ?? '';
                
                $admin = $this->modelo->autenticar($usuario, $pass);
                if ($admin) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_nombre'] = $admin['nombre_completo'];
                    echo json_encode(['status' => 'success', 'nombre' => $admin['nombre_completo']]);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Usuario o contraseña incorrectos']);
                }
            } elseif ($datos['accion'] === 'logout') {
                session_destroy();
                echo json_encode(['status' => 'success']);
            }
        }
    }
}
