<?php
// models/Admin.php

class Admin {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function autenticar($usuario, $password) {
        $stmt = $this->db->prepare("SELECT * FROM administradores WHERE usuario = ?");
        $stmt->execute([$usuario]);
        $admin = $stmt->fetch();

        if ($admin) {
            // Verificar la contraseña usando el hash de la base de datos
            if (password_verify($password, $admin['password'])) {
                return $admin;
            }
        }
        return false;
    }
}
