<?php
// config/Database.php

class Database {
    private $host = 'localhost';
    private $dbname = 'sistema_asistencia_pj';
    private $username = 'root';
    private $password = 'root';
    private $port = 8889;
    private $conexion = null;

    public function conectar() {
        try {
            // 1. Conectar sin base de datos para crearla si no existe
            $dsn_init = "mysql:host={$this->host};port={$this->port};charset=utf8mb4";
            $pdo_init = new PDO($dsn_init, $this->username, $this->password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $pdo_init->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
            $pdo_init = null; // Cerramos esta conexión inicial

            // 2. Conectarse normalmente a la base de datos ya existente
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset=utf8mb4";
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
                PDO::ATTR_EMULATE_PREPARES   => false,                  
                       ];
            
            $this->conexion = new PDO($dsn, $this->username, $this->password, $opciones);

            // 3. Crear tablas e inicializar datos automáticamente tras conectarse
            $sql = "
                CREATE TABLE IF NOT EXISTS administradores (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    usuario VARCHAR(50) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    nombre_completo VARCHAR(100) NOT NULL
                );
                CREATE TABLE IF NOT EXISTS usuarios (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nombre_completo VARCHAR(100) NOT NULL,
                    cargo VARCHAR(50) NOT NULL
                );
                CREATE TABLE IF NOT EXISTS registros_acceso (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    usuario_id INT NOT NULL,
                    tipo_evento ENUM('Entrada', 'Salida') NOT NULL,
                    fecha_hora TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
                );
            ";
            $this->conexion->exec($sql);

            // 4. Crear o reparar el usuario administrador por defecto
            $stmt = $this->conexion->query("SELECT password FROM administradores WHERE usuario = 'admin'");
            $adminPass = $stmt->fetchColumn();
            
            if ($adminPass === false) { // Si no existe, lo creamos
                $hashedPassword = password_hash('1234', PASSWORD_DEFAULT);
                $this->conexion->exec("INSERT INTO administradores (usuario, password, nombre_completo) VALUES ('admin', '$hashedPassword', 'Administrador Principal')");
            } elseif (strlen($adminPass) < 50) { // Si existe pero con la contraseña insegura o vieja, la reparamos
                $hashedPassword = password_hash('1234', PASSWORD_DEFAULT);
                $this->conexion->exec("UPDATE administradores SET password = '$hashedPassword' WHERE usuario = 'admin'");
            }

            return $this->conexion;
        } catch (PDOException $e) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Error de conexión a la base de datos: ' . $e->getMessage()]);     
            exit;
        }
    }
}
