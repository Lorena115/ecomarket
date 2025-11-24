
<?php 

require_once __DIR__ . '/../controladores/UsuarioController.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>EcoMarket - Iniciar Sesión</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONOS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- ESTILOS PROPIOS SOLO PARA ESTA VISTA -->
    <link rel="stylesheet" href="../assets/css/estilos.css">
<body>

    <div class="login-wrapper">
        <div class="login-card">

            <h2 class="login-title">
                <i class="bi bi-shop"></i> EcoMarket
            </h2>

            <p class="subtitle">
                Bienvenido de nuevo 🌿<br>
                Ingresa para continuar conectando campo y ciudad.
            </p>

            <!-- FORMULARIO LOGIN -->
            <form action="procesar_login.php" method="POST">

                <div class="mb-3 position-relative">
                    <i class="bi bi-envelope input-icon"></i>
                    <input type="email" name="correo" class="form-control input-with-icon" placeholder="Correo electrónico" required>
                </div>

                <div class="mb-3 position-relative">
                    <i class="bi bi-lock input-icon"></i>
                    <input type="password" name="contraseña" class="form-control input-with-icon" placeholder="Contraseña" required>
                </div>

                <button type="submit" class="btn btn-eco w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                </button>

                <div class="text-center mt-2">
                    <small>¿No tienes cuenta? <a href="registro.php" style="color:#2f855a;">Regístrate aquí</a></small>
                </div>

            </form>
        </div>
    </div>

</body>
</html>
