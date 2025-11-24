<?php
session_start();
require_once __DIR__ . '/../modelos/ProductoModel.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'productor') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$modelo = new ProductoModel();

$modelo->eliminarProducto($id);

header("Location: ../vistas/mis_productos.php?delete=ok");
exit();
