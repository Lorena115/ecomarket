
<?php
require_once("config/config.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EcoMarket - Bienvenido</title>

    <!-- ICONOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- ESTILOS -->
    <link rel="stylesheet" href="assets/css/estilos.css">
</head>
<body>

<header class="header">
    <h1><i class="fa-solid fa-leaf"></i> EcoMarket</h1>
    <p>Conectando productores locales con consumidores conscientes</p>
</header>

<section class="bienvenida">
    <h2>🌱 Bienvenido a la Plataforma EcoMarket</h2>
    <p>
        Aquí podrás acceder a productos agrícolas frescos directamente del campo,
        apoyar a productores locales y disfrutar alimentos saludables de manera rápida y confiable.
    </p>
</section>

<section class="contenedor-opciones">

    <div class="card">
        <i class="fa-solid fa-right-to-bracket icon-card"></i>
        <h3>¿Ya tienes una cuenta?</h3>
        <p>Accede a tu perfil para gestionar tus productos o realizar compras.</p>
        <a href="vistas/login.php" class="btn">Iniciar Sesión</a>
    </div>

    <div class="card">
        <i class="fa-solid fa-user-plus icon-card"></i>
        <h3>¿Eres nuevo aquí?</h3>
        <p>Regístrate y empieza a disfrutar de nuestra plataforma.</p>
        <a href="vistas/registro.php" class="btn btn-sec">Registrarme</a>
    </div>

</section>

<footer>
    <p>© 2025 EcoMarket – Todos los derechos reservados</p>
</footer>

</body>
</html>
