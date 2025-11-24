<?php
session_start();
require_once __DIR__ . '/../modelos/ProductoModel.php';

// Solo productores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'productor') {
    header("Location: login.php");
    exit();
}

$modelo = new ProductoModel();
$id_usuario = $_SESSION['id']; 

$productos = $modelo->obtenerProductosPorUsuario($id_usuario);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Productos - EcoMarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f9f4; }
        .producto-card {
            border-radius: 15px;
            padding: 15px;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .producto-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 12px;
        }
        .btn-eco { background:#2f855a; color:white; }
        .btn-eco:hover { background:#276749; }
    </style>
</head>

<body>

<div class="container mt-4">
    
    <h2 class="text-center mb-4" style="color:#2f855a;">
        <i class="bi bi-box-seam"></i> Mis Productos
    </h2>

    <div class="row g-4">

        <?php if (count($productos) === 0): ?>
            <p class="text-center text-muted">Aún no has registrado productos.</p>
        <?php endif; ?>

        <?php foreach ($productos as $p): ?>
        <div class="col-md-4">
            <div class="producto-card">

                <?php if ($p['imagen']): ?>
                    <img src="../uploads/<?= $p['imagen'] ?>" class="producto-img">
                <?php else: ?>
                    <img src="../assets/img/no-image.png" class="producto-img">
                <?php endif; ?>

                <h5 class="mt-2"><?= $p['nombre'] ?></h5>
                <p class="text-success fw-bold">$<?= number_format($p['precio'], 2) ?></p>
                <p><?= $p['descripcion'] ?></p>

                <!-- Botones -->
                <a href="editar_producto.php?id=<?= $p['id'] ?>" class="btn btn-warning w-100 mb-2">
                    <i class="bi bi-pencil"></i> Editar
                </a>

                <a href="../controladores/eliminar_producto.php?id=<?= $p['id'] ?>" class="btn btn-danger w-100"
                   onclick="return confirm('¿Seguro que deseas eliminar este producto?');">
                    <i class="bi bi-trash"></i> Eliminar
                </a>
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
