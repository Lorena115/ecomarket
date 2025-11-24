<?php
session_start();
require_once __DIR__ . '/../modelos/SolicitudModel.php';

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "productor") {
    header("Location: login.php");
    exit();
}

$id_solicitud = $_GET["id"];
$accion = $_GET["accion"];

$modelo = new SolicitudModel();

if ($accion === "aceptar") {
    $modelo->actualizarEstado($id_solicitud, "aceptada");
}

if ($accion === "rechazar") {
    $modelo->actualizarEstado($id_solicitud, "rechazada");
}

header("Location: ../vistas/solicitudes.php?estado=ok");
exit();
