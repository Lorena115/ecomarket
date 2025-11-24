<?php
require_once __DIR__ . "/../config/config.php";

class UsuarioModel {

    private $db;

    public function __construct() {
        $this->db = conexion(); // conexión mysqli
    }

    public function registrar($nombre, $correo, $password, $rol) {

        $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("ssss", $nombre, $correo, $password, $rol);

        return $stmt->execute();
    }

    public function buscarPorCorreo($correo) {

        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();

        $resultado = $stmt->get_result();
        return $resultado->fetch_assoc();  // <-- AQUÍ NO SE PONE NINGÚN PARÁMETRO
    }
}
?>
