<?php
session_start();

// Solo productores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'productor') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto - EcoMarket</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background: #f4f9f4; }
        .card {
            border-radius: 15px;
            padding: 25px;
        }
        .btn-eco {
            background: #2f855a;
            color: white;
        }
        .btn-eco:hover {
            background: #276749;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">

        <h3 class="text-center mb-4" style="color:#2f855a;">
            <i class="bi bi-plus-circle"></i> Crear Producto
        </h3>

        <form action="../controladores/procesar_crear_producto.php" method="POST" enctype="multipart/form-data">

            <label class="form-label">Nombre del producto</label>
            <input type="text" name="nombre" class="form-control" required>

            <label class="form-label mt-3">Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" required>

            <label class="form-label mt-3">Descripción</label>
            <textarea name="descripcion" class="form-control" rows="3"></textarea>

            <label class="form-label mt-3">Imagen del producto</label>
            <input type="file" name="imagen" class="form-control">

            <button class="btn btn-eco w-100 mt-4">Guardar Producto</button>

        </form>

        <a href="panelProductor.php" class="btn btn-secondary w-100 mt-3">
            <i class="bi bi-arrow-left"></i> Volver al panel
        </a>

    </div>
</div>

</body>
</html>
