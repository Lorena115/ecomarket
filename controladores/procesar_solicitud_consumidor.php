<?php
session_start();
require_once __DIR__ . '/../modelos/SolicitudModel.php';

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "consumidor") {
    header("Location: login.php");
    exit();
}

$id_consumidor = $_SESSION["id"];
$id_producto = $_POST["id_producto"];
$cantidad = $_POST["cantidad"];

$modelo = new SolicitudModel();
$exito = $modelo->crearSolicitud($id_consumidor, $id_producto, $cantidad);

if ($exito) {
    header("Location: ../vistas/ver_productos.php?solicitud=ok");
} else {
    header("Location: ../vistas/ver_productos.php?solicitud=error");
}

exit();
