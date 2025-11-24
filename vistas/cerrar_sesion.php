<?php
session_start();

// Eliminar todas las variables de sesión
session_unset();

// Destruir la sesión
session_destroy();

// Evitar que al usar "volver" el navegador reabra la sesión
header("Cache-Control: no-cache, must-revalidate");
header("Expires: 0");

// Redirigir al inicio
header("Location: ../index.php");
exit();
