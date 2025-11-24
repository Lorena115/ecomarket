<?php
session_start();
require_once __DIR__ . '/../modelos/ProductoModel.php';

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "consumidor") {
    header("Location: login.php");
    exit();
}

$modelo = new ProductoModel();
$productos = $modelo->obtenerTodosProductos();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ver Productos - EcoMarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f9f4; }
        .producto-card {
            background:white;
            border-radius:18px;
            padding:15px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }
        .producto-card:hover { transform: translateY(-4px); }
        .producto-img {
            width:100%;
            height:180px;
            border-radius:12px;
            object-fit:cover;
        }
        .btn-eco { background:#2f855a; color:white; }
        .btn-eco:hover { background:#276749; }
    </style>
</head>

<body>

<div class="container mt-4">

    <h2 class="text-center mb-4" style="color:#2f855a;">
        <i class="bi bi-box-seam"></i> Productos Disponibles
    </h2>

    <div class="row g-4">

        <?php foreach ($productos as $p): ?>
        <div class="col-md-4">
            <div class="producto-card">

                <!-- Imagen -->
                <?php if ($p["imagen"]): ?>
                    <img src="../uploads/<?= $p['imagen'] ?>" class="producto-img">
                <?php else: ?>
                    <img src="../assets/img/no-image.png" class="producto-img">
                <?php endif; ?>

                <h5 class="mt-3"><?= $p["nombre"] ?></h5>

                <p class="text-success fw-bold">$<?= number_format($p["precio"], 2) ?></p>

                <p><?= $p["descripcion"] ?></p>

                <!-- Botón solicitar -->
                <a href="solicitar_producto.php?id=<?= $p['id'] ?>" class="btn btn-eco w-100 mt-2">
                    <i class="bi bi-cart-plus"></i> Solicitar
                </a>

            </div>
        </div>
        <?php endforeach; ?>

    </div>

    <a href="panelConsumidor.php" class="btn btn-secondary mt-4">
        <i class="bi bi-arrow-left"></i> Volver al Panel
    </a>

</div>

</body>
</html>
