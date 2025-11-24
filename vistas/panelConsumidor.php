

<?php
session_start();

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'consumidor') {
    header("Location: vistas/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EcoMarket - Panel Consumidor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background:#f4f9f4;
        }
        .panel-card {
            background:white;
            padding:25px;
            border-radius:18px;
            box-shadow:0 3px 10px rgba(0,0,0,0.1);
            transition:0.3s;
        }
        .panel-card:hover {
            transform: translateY(-5px);
        }
        .icono-opcion {
            font-size:40px;
            color:#2f855a;
        }
        .btn-eco {
            background:#2f855a;
            color:white;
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

<div class="container mt-4">
    <h2 class="text-center mb-4" style="color:#2f855a; font-weight:700;">
        <i class="bi bi-emoji-smile-fill"></i> Bienvenido, <?= $_SESSION['nombre']; ?>
    </h2>

    <div class="row g-4">

        <!-- Ver productos -->
        <div class="col-md-4">
            <div class="panel-card text-center">
                <i class="bi bi-box-seam icono-opcion"></i>
                <h4 class="mt-3">Ver Productos</h4>
                <p>Explora productos frescos y realiza solicitudes de compra.</p>
                <a href="ver_productos.php" class="btn btn-eco w-100">Ver Productos</a>
            </div>
        </div>

        <!-- Mis solicitudes -->
        <div class="col-md-4">
            <div class="panel-card text-center">
                <i class="bi bi-receipt-cutoff icono-opcion"></i>
                <h4 class="mt-3">Mis Solicitudes</h4>
                <p>Consulta el estado de tus solicitudes enviadas.</p>
                <a href="mis_solicitudes.php" class="btn btn-eco w-100">Ver Solicitudes</a>
            </div>
        </div>

        <!-- Perfil -->
        <!-- <div class="col-md-4">
            <div class="panel-card text-center">
                <i class="bi bi-person-circle icono-opcion"></i>
                <h4 class="mt-3">Mi Perfil</h4>
                <p>Actualiza tu información personal y preferencias.</p>
                <a href="perfil_consumidor.php" class="btn btn-eco w-100">Ir al Perfil</a>
            </div>
        </div> -->

        <div class="col-md-4 mt-4">
            <div class="card p-4 text-center card-option">
                <i class="bi bi-box-arrow-right icon"></i>
                <h4 class="mt-2">Cerrar Sesión</h4>
                <p>Salir de la plataforma.</p>
                <a href="cerrar_sesion.php" class="btn btn-danger">Cerrar Sesión</a>
            </div>
        </div>

    </div>

   

</div>

</body>
</html>
```
