<?php
$host = "localhost";
$usuario = "root";
$contrasena = "";
$bd = "trabajosya";

$conn = new mysqli($host, $usuario, $contrasena, $bd);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Establecer charset para evitar problemas con acentos y caracteres especiales
$conn->set_charset("utf8mb4");
?>
