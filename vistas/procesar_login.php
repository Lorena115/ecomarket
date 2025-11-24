<?php
session_start();
require_once __DIR__ . '/../controladores/UsuarioController.php';

$controller = new UsuarioController();

// Validar que llegue por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = $_POST["correo"];
    $password = $_POST["contraseña"]; // Nombre EXACTO del input del login

    // Consultar usuario
    $usuario = $controller->login($correo, $password);

    if ($usuario) {
        // Crear sesión
        $_SESSION["id"] = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["rol"] = $usuario["rol"];

        //  Redirección según rol
        if ($usuario["rol"] === "productor") {
            header("Location: ../vistas/panelProductor.php");
        } else {
            header("Location: ../vistas/panelConsumidor.php");
        }
        exit();
    } else {
        // Error de credenciales
        header("Location: login.php?error=1");
        exit();
    }
}
?>
