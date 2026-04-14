<?php


$host = 'localhost';    
$dbname = 'sistema_asistencia_pj';
$username = 'root';     
$password = '';          


try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    $opciones = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Que lance excepciones si hay error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Que nos devuelva los datos como un arreglo asociativo
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Mayor seguridad para las consultas preparadas
    ];
    
    $conexion = new PDO($dsn, $username, $password, $opciones);
    

    // echo "Conexión exitosa al Poder Judicial de Tlaxcala"; 

} catch (PDOException $e) {

    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>