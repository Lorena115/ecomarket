<?php
require_once __DIR__ . "/../config/config.php";

class ProductoModel {

    private $db;

    public function __construct() {
        $this->db = conexion(); // MySQLi
    }

    // Crear producto
    public function crearProducto($id_usuario, $nombre, $precio, $descripcion, $imagen) {

        $sql = "INSERT INTO productos (id_usuario, nombre, precio, descripcion, imagen)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            die("Error en prepare(): " . $this->db->error);
        }

        $stmt->bind_param("isdss",
            $id_usuario,
            $nombre,
            $precio,
            $descripcion,
            $imagen
        );

        if ($stmt->execute()) {
            return true;
        } else {
            die("Error en execute(): " . $stmt->error);
        }
    }

    public function obtenerProductosPorUsuario($id_usuario) {
        $sql = "SELECT * FROM productos WHERE id_usuario = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $result = $stmt->get_result();
    
        $productos = [];
        while ($row = $result->fetch_assoc()) {
            $productos[] = $row;
        }
        return $productos;
    }

    // Obtener un producto
    public function obtenerProductoPorId($id) {
        $sql = "SELECT * FROM productos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    // Editar producto
    public function editarProducto($id, $nombre, $precio, $descripcion, $imagen) {
        $sql = "UPDATE productos SET nombre=?, precio=?, descripcion=?, imagen=? WHERE id=?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("sdssi", $nombre, $precio, $descripcion, $imagen, $id);
        return $stmt->execute();
    }

    // Eliminar producto
    public function eliminarProducto($id) {
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function obtenerTodosProductos() {
        $sql = "SELECT * FROM productos ORDER BY fecha_publicacion DESC";
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    

    
}
?>
