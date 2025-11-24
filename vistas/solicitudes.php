<?php
session_start();
require_once __DIR__ . '/../modelos/SolicitudModel.php';

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "productor") {
    header("Location: login.php");
    exit();
}

$modelo = new SolicitudModel();
$id_productor = $_SESSION["id"];

$solicitudes = $modelo->obtenerSolicitudesProductor($id_productor);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitudes - EcoMarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f4f9f4; }
        .card-solicitud {
            background:white;
            border-radius:15px;
            padding:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }
        .btn-aceptar { background:#2f855a; color:white; }
        .btn-rechazar { background:#c53030; color:white; }
        .estado { font-weight:bold; }
    </style>
</head>
<body>

<div class="container mt-4">

    <h2 class="text-center mb-4" style="color:#2f855a;">
        <i class="bi bi-bell-fill"></i> Solicitudes Recibidas
    </h2>

    <div class="row g-4">
        <?php if (count($solicitudes) === 0): ?>
            <p class="text-center text-muted">Aún no tienes solicitudes.</p>
        <?php endif; ?>

        <?php foreach($solicitudes as $s): ?>
        <div class="col-md-6">
            <div class="card-solicitud">

                <h5><?= $s["producto_nombre"] ?></h5>

                <p><strong>Consumidor:</strong> <?= $s["consumidor_nombre"] ?></p>
                <p><strong>Cantidad:</strong> <?= $s["cantidad"] ?></p>
                <p><strong>Fecha:</strong> <?= $s["fecha"] ?></p>

                <p>
                    <strong>Estado:</strong> 
                    <span class="estado 
                        <?= $s['estado'] === 'pendiente' ? 'text-warning' : ($s['estado'] === 'aceptada' ? 'text-success' : 'text-danger'); ?>">
                        <?= ucfirst($s['estado']) ?>
                    </span>
                </p>

                <?php if ($s["estado"] === "pendiente"): ?>
                    <a href="../controladores/procesar_solicitud.php?id=<?= $s['id'] ?>&accion=aceptar" 
                    class="btn btn-aceptar me-2">Aceptar</a>

                    <a href="../controladores/procesar_solicitud.php?id=<?= $s['id'] ?>&accion=rechazar" 
                    class="btn btn-rechazar">Rechazar</a>

                <?php endif; ?>

            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <a href="panelProductor.php" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Volver al panel
    </a>

</div>

</body>
</html>
