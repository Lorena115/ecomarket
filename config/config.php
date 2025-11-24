<?php
function conexion()
{
    $host = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "ecomarket_db";
    $puerto = 3307; // IMPORTANTE → tu MySQL está en 3307

    $conn = new mysqli($host, $usuario, $password, $bd, $puerto);

    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    return $conn;
}
?>
