<?php
session_start();
require_once __DIR__ . '/../modelos/ProductoModel.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'productor') {
    header("Location: login.php");
    exit();
}

$modelo = new ProductoModel();

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$descripcion = $_POST['descripcion'];

$producto = $modelo->obtenerProductoPorId($id);

// Manejo de imagen
$imagen = $producto['imagen'];

if (!empty($_FILES['imagen']['name'])) {
    $ruta = "../uploads/";
    $nombreImg = time() . "_" . $_FILES['imagen']['name'];
    $destino = $ruta . $nombreImg;

    move_uploaded_file($_FILES['imagen']['tmp_name'], $destino);

    $imagen = $nombreImg;
}

$modelo->editarProducto($id, $nombre, $precio, $descripcion, $imagen);

header("Location: ../vistas/mis_productos.php?edit=ok");
exit();
