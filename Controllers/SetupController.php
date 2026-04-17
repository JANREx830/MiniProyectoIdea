<?php
// controllers/SetupController.php

class SetupController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function instalar() {
        try {
            // Crear las tablas del sistema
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
            $this->db->exec($sql);

            // Insertar el usuario administrador por defecto si no existe
            $stmt = $this->db->query("SELECT COUNT(*) FROM administradores WHERE usuario = 'admin'");
            if ($stmt->fetchColumn() == 0) {
                $hashedPassword = password_hash('1234', PASSWORD_DEFAULT);
                $insert = $this->db->prepare("INSERT INTO administradores (usuario, password, nombre_completo) VALUES (?, ?, ?)");
                $insert->execute(['admin', $hashedPassword, 'Administrador Principal']);
            } else {
                // Si el usuario ya existe, forzamos la actualización de su contraseña al formato encriptado
                $hashedPassword = password_hash('1234', PASSWORD_DEFAULT);
                $update = $this->db->prepare("UPDATE administradores SET password = ? WHERE usuario = 'admin'");
                $update->execute([$hashedPassword]);
            }

            echo "<div style='font-family: Arial; text-align: center; margin-top: 50px;'>";
            echo "<h1 style='color: #7A1E2C;'>¡Base de Datos Instalada!</h1>";
            echo "<p>Las tablas y el administrador inicial han sido creados correctamente.</p>";
            echo "<p><strong>Usuario:</strong> admin <br><strong>Contraseña:</strong> 1234</p>";
            echo "<a href='index.php' style='display: inline-block; padding: 10px 20px; background: #7A1E2C; color: white; text-decoration: none; border-radius: 20px; font-weight: bold;'>IR AL LOGIN</a>";
            echo "</div>";
        } catch (PDOException $e) {
            echo "<h1>Error en la instalación:</h1><p>" . $e->getMessage() . "</p>";
        }
    }
}
