<?php
session_start();
require_once __DIR__ . '/../modelos/ProductoModel.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'productor') {
    header("Location: login.php");
    exit();
}

$modelo = new ProductoModel();
$id_producto = $_GET['id'];
$producto = $modelo->obtenerProductoPorId($id_producto);

if (!$producto) {
    echo "Producto no encontrado";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f4f9f4; }
        .card { border-radius: 15px; padding: 25px; }
        .btn-eco { background:#2f855a; color:white; }
        .btn-eco:hover { background:#276749; }
    </style>
</head>
<body>

<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">

        <h3 class="text-center" style="color:#2f855a;">Editar Producto</h3>

        <form action="../controladores/procesar_editar_producto.php" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $producto['id'] ?>">

            <label class="form-label mt-3">Nombre</label>
            <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" class="form-control" required>

            <label class="form-label mt-3">Precio</label>
            <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" class="form-control" required>

            <label class="form-label mt-3">Descripción</label>
            <textarea name="descripcion" class="form-control"><?= $producto['descripcion'] ?></textarea>

            <label class="form-label mt-3">Imagen actual:</label><br>
            <?php if ($producto['imagen']): ?>
                <img src="../uploads/<?= $producto['imagen'] ?>" width="120">
            <?php else: ?>
                <p>No tiene imagen</p>
            <?php endif; ?>

            <label class="form-label mt-3">Cambiar imagen</label>
            <input type="file" name="imagen" class="form-control">

            <button class="btn btn-eco w-100 mt-4">Guardar Cambios</button>

        </form>

        <a href="mis_productos.php" class="btn btn-secondary w-100 mt-3">Volver</a>

    </div>
</div>

</body>
</html>
