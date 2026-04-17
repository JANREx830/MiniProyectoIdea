<?php
// models/Registro.php

class Registro {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function obtenerTodos() {
        $sql = "SELECT r.id, u.nombre_completo, u.cargo, r.tipo_evento, r.fecha_hora 
                FROM registros_acceso r 
                JOIN usuarios u ON r.usuario_id = u.id 
                ORDER BY r.fecha_hora DESC LIMIT 50";
        return $this->db->query($sql)->fetchAll();
    }

    public function registrar($usuario_id, $tipo_evento) {
        $stmt = $this->db->prepare("INSERT INTO registros_acceso (usuario_id, tipo_evento) VALUES (?, ?)");
        return $stmt->execute([$usuario_id, $tipo_evento]);
    }
}
