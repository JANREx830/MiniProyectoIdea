<?php
// models/Usuario.php

class Usuario {
    private $conexion;

    public function __construct($db) {
        $this->conexion = $db;
    }

    public function obtenerTodos() {
        $stmt = $this->conexion->query("SELECT * FROM usuarios ORDER BY nombre_completo ASC");
        return $stmt->fetchAll();
    }

    public function crear($nombre, $cargo) {
        $stmt = $this->conexion->prepare("INSERT INTO usuarios (nombre_completo, cargo) VALUES (?, ?)");
        $stmt->execute([$nombre, $cargo]);
        return $this->conexion->lastInsertId();
    }

    public function actualizar($id, $nombre, $cargo) {
        $stmt = $this->conexion->prepare("UPDATE usuarios SET nombre_completo = ?, cargo = ? WHERE id = ?");
        return $stmt->execute([$nombre, $cargo, $id]);
    }

    public function eliminar($id) {
        $stmt = $this->conexion->prepare("DELETE FROM usuarios WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>
