<?php
require_once __DIR__ . '/../config/config.php';

class SolicitudModel {

    private $db;

    public function __construct() {
        $this->db = conexion();
    }

    public function obtenerSolicitudesProductor($id_productor) {
        $sql = "
            SELECT 
                s.id,
                s.cantidad, 
                s.fecha,
                s.estado,
                p.nombre AS producto_nombre,
                u.nombre AS consumidor_nombre
            FROM solicitudes s
            INNER JOIN productos p ON s.id_producto = p.id
            INNER JOIN usuarios u ON s.id_consumidor = u.id
            WHERE p.id_usuario = ?
            ORDER BY s.fecha DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_productor);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function actualizarEstado($id_solicitud, $estado) {
        $sql = "UPDATE solicitudes SET estado = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("si", $estado, $id_solicitud);
        return $stmt->execute();
    }

    public function crearSolicitud($id_consumidor, $id_producto, $cantidad) {
        $sql = "INSERT INTO solicitudes (id_consumidor, id_producto, cantidad, estado)
                VALUES (?, ?, ?, 'pendiente')";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("iii", $id_consumidor, $id_producto, $cantidad);
        
        return $stmt->execute();
    }

    public function obtenerSolicitudesConsumidor($id_consumidor) {
        $sql = "
            SELECT 
                s.id,
                s.cantidad,
                s.fecha,
                s.estado,
                p.nombre AS producto_nombre
            FROM solicitudes s
            INNER JOIN productos p ON s.id_producto = p.id
            WHERE s.id_consumidor = ?
            ORDER BY s.fecha DESC
        ";
    
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_consumidor);
        $stmt->execute();
    
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
    
    
}
