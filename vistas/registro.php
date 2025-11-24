<?php
require_once __DIR__ . '/../controladores/UsuarioController.php';


$controller = new UsuarioController();
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $respuesta = $controller->registrarUsuario($_POST);
    $mensaje = $respuesta['mensaje'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - EcoMarket</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilos propios -->
    <link rel="stylesheet" href="../assets/css/estilos.css">
</head>

<body class="bg-light registro-fondo">

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4 border-0" style="max-width: 450px; width: 100%; border-radius: 18px;">
        
        <h2 class="text-center mb-2" style="color:#2f855a; font-weight: 700;">
            <i class="bi bi-person-plus-fill"></i> Crear Cuenta
        </h2>

        <p class="text-center text-muted mb-4">
            Únete a EcoMarket y conecta con productores locales.
        </p>

        <?php if (isset($mensaje) && !empty($mensaje)): ?>
            <div class="alert alert-warning text-center">
                <?= $mensaje; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label class="form-label mt-2">Nombre completo</label>
            <input type="text" name="nombre" required class="form-control">

            <label class="form-label mt-3">Correo electrónico</label>
            <input type="email" name="correo" required class="form-control">

            <label class="form-label mt-3">Contraseña</label>
            <input type="password" name="password" required class="form-control">

            <label class="form-label mt-3">Rol</label>
            <select name="rol" class="form-select">
                <option value="productor">Productor</option>
                <option value="consumidor">Consumidor</option>
            </select>

            <button class="btn w-100 mt-4" style="background:#2f855a; color:white;">
                <i class="bi bi-check-circle-fill"></i> Registrar Cuenta
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="login.php" class="text-decoration-none" style="color:#2f855a;">
                ¿Ya tienes una cuenta? Inicia sesión
            </a>
        </div>

    </div>
</div>

</body>
</html>
