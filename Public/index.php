<?php
session_start();
require_once __DIR__ . '/../Config/Database.php';

$route = $_GET['route'] ?? 'home';
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true);

$db = (new Database())->conectar();

switch ($route) {
    case 'api/usuarios':
        require_once __DIR__ . '/../Controllers/UsuarioController.php';
        (new UsuarioController($db))->procesarSolicitud($method, $data);
        break;
        
    case 'api/registros':
        require_once __DIR__ . '/../Controllers/RegistroController.php';
        (new RegistroController($db))->procesarSolicitud($method, $data);
        break;

    case 'api/login':
        require_once __DIR__ . '/../Controllers/AuthController.php';
        (new AuthController($db))->procesarSolicitud($method, $data);
        break;

    case 'api/perfil':
        require_once __DIR__ . '/../Controllers/AuthController.php';
        (new AuthController($db))->gestionarPerfil($method, $data);
        break;

    case 'api/setup':
        require_once __DIR__ . '/../Controllers/SetupController.php';
        (new SetupController($db))->instalar();
        break;

    case 'home':
    default:
        header('Location: /proyectoAlcantara/Public/Views/login.php');
        exit;
        break;
}
