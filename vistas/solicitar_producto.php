<?php
session_start();
require_once __DIR__ . '/../modelos/ProductoModel.php';

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] !== "consumidor") {
    header("Location: login.php");
    exit();
}

$modelo = new ProductoModel();
$id_producto = $_GET["id"];

$producto = $modelo->obtenerProductoPorId($id_producto);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background:#f4f9f4; }
        .card { border-radius:15px; padding:25px; }
        .btn-eco { background:#2f855a; color:white; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">

        <h3 class="text-center" style="color:#2f855a;">Solicitar <?= $producto['nombre'] ?></h3>

        <form action="../controladores/procesar_solicitud_consumidor.php" method="POST">

            <input type="hidden" name="id_producto" value="<?= $producto['id'] ?>">

            <label class="form-label mt-3">Cantidad</label>
            <input type="number" name="cantidad" class="form-control" min="1" required>

            <button class="btn btn-eco w-100 mt-4">Enviar Solicitud</button>

        </form>

        <a href="ver_productos.php" class="btn btn-secondary w-100 mt-3">
            Volver
        </a>

    </div>
</div>

</body>
</html>
