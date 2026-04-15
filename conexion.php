<?php
// conexion.php

$host = 'localhost';    
$dbname = 'sistema_asistencia_pj';
$username = 'root';     
// IMPORTANTE: Si usas XAMPP por defecto, la clave suele ser vacía ''
// Si tu clave es realmente 193728, déjala así.
$password = '193728';          

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
        PDO::ATTR_EMULATE_PREPARES   => false,                  
    ];
    
    $conexion = new PDO($dsn, $username, $password, $opciones);

    // NUNCA uses echo aquí, ya que arruina la respuesta JSON del login.

} catch (PDOException $e) {
    // Si hay un error, enviamos un JSON para que el frontend sepa qué pasó
    header('Content-Type: application/json');
    die(json_encode([
        'status' => 'error', 
        'message' => 'Fallo de conexión: ' . $e->getMessage()
    ]));
}
?>