<?php
session_start();
require_once __DIR__ . '/../modelos/SolicitudModel.php';

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "consumidor") {
    header("Location: login.php");
    exit();
}

$modelo = new SolicitudModel();
$id_consumidor = $_SESSION["id"];

$solicitudes = $modelo->obtenerSolicitudesConsumidor($id_consumidor);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Solicitudes - EcoMarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f4f9f4; }
        .card-sol {
            background:white;
            padding:20px;
            border-radius:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
        }
        .estado-pendiente { color:#d69e2e; font-weight:bold; }
        .estado-aceptada { color:#2f855a; font-weight:bold; }
        .estado-rechazada { color:#c53030; font-weight:bold; }
    </style>
</head>
<body>

<div class="container mt-4">

    <h2 class="text-center mb-4" style="color:#2f855a;">
        <i class="bi bi-receipt-cutoff"></i> Mis Solicitudes
    </h2>

    <div class="row g-4">

        <?php if (count($solicitudes) === 0): ?>
            <p class="text-center text-muted">No has realizado solicitudes aún.</p>
        <?php endif; ?>

        <?php foreach ($solicitudes as $s): ?>
        <div class="col-md-6">
            <div class="card-sol">

                <h5><?= $s["producto_nombre"] ?></h5>

                <p><strong>Cantidad:</strong> <?= $s["cantidad"] ?></p>
                <p><strong>Fecha:</strong> <?= $s["fecha"] ?></p>

                <p><strong>Estado:</strong>
                    <span class="
                        <?= $s['estado'] === 'pendiente' ? 'estado-pendiente' : 
                            ($s['estado'] === 'aceptada' ? 'estado-aceptada' : 'estado-rechazada'); ?>">
                        <?= ucfirst($s['estado']) ?>
                    </span>
                </p>

            </div>
        </div>
        <?php endforeach; ?>

    </div>

    <a href="panelConsumidor.php" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Volver al panel
    </a>

</div>

</body>
</html>
