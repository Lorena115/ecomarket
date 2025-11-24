<?php
session_start();
require_once __DIR__ . "/../modelos/ProductoModel.php";

if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "productor") {
    header("Location: login.php");
    exit();
}

$modelo = new ProductoModel();

// Datos del formulario
$id_usuario = $_SESSION["id"];
$nombre = $_POST["nombre"];
$precio = $_POST["precio"];
$descripcion = $_POST["descripcion"];

// Manejo de imagen
$imagen = null;

if (!empty($_FILES["imagen"]["name"])) {
    $ruta = "../uploads/";
    if (!file_exists($ruta)) {
        mkdir($ruta, 0777, true);
    }

    $imagen = time() . "_" . basename($_FILES["imagen"]["name"]);
    $destino = $ruta . $imagen;
    move_uploaded_file($_FILES["imagen"]["tmp_name"], $destino);
}

// Guardar en BD
$modelo->crearProducto($id_usuario, $nombre, $precio, $descripcion, $imagen);

// Volver al panel
header("Location: ../vistas/panelProductor.php?msg=producto_creado");
exit();
?>
