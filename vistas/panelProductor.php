<?php
session_start();

// Verificar si el usuario tiene rol productor
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'productor') {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Productor - EcoMarket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f4f9f4; }
        .header {
            background: #2f855a;
            color: white;
            padding: 20px;
        }
        .card-option{
            border-radius: 15px;
            transition: 0.2s;
        }
        .card-option:hover{
            transform: scale(1.03);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .icon{
            font-size: 50px;
            color: #2f855a;
        }
    </style>
</head>
<body>

<header class="header text-center">
    <h2><i class="bi bi-shop"></i> EcoMarket - Panel del Productor</h2>
    <p>Bienvenido, <?php echo $_SESSION['nombre']; ?> 🌿</p>
</header>

<div class="container mt-4">
    <div class="row g-4 justify-content-center">

        <div class="col-md-4">
            <div class="card p-4 text-center card-option">
                <i class="bi bi-plus-circle icon"></i>
                <h4 class="mt-2">Publicar Producto</h4>
                <p>Agrega nuevos productos a tu catálogo.</p>
                <a href="crear_producto.php" class="btn btn-success">Crear Producto</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center card-option">
                <i class="bi bi-box-seam icon"></i>
                <h4 class="mt-2">Mis Productos</h4>
                <p>Gestiona y edita tus productos publicados.</p>
                <a href="mis_productos.php" class="btn btn-success">Ver Productos</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-4 text-center card-option">
                <i class="bi bi-inbox-fill icon"></i>
                <h4 class="mt-2">Solicitudes Recibidas</h4>
                <p>Revisa las solicitudes de compra de consumidores.</p>
                <a href="solicitudes.php" class="btn btn-success">Ver Solicitudes</a>
            </div>
        </div>

        <!-- <div class="col-md-4">
            <div class="card p-4 text-center card-option">
                <i class="bi bi-person-circle icon"></i>
                <h4 class="mt-2">Mi Perfil</h4>
                <p>Actualiza tus datos personales.</p>
                <a href="perfil.php" class="btn btn-success">Editar Perfil</a>
            </div>
        </div> -->

        <div class="col-md-4">
            <div class="card p-4 text-center card-option">
                <i class="bi bi-box-arrow-right icon"></i>
                <h4 class="mt-2">Cerrar Sesión</h4>
                <p>Salir de la plataforma.</p>
                <a href="cerrar_sesion.php" class="btn btn-danger">Cerrar Sesión</a>
            </div>
        </div>

    </div>
</div>

<footer class="text-center mt-4 p-3">
    <p class="text-muted">© 2025 EcoMarket – Productores conectando el campo con la ciudad.</p>
</footer>

</body>
</html>
