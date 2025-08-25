<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $contrasena = $_POST["contrasena"];

    $stmt = $conn->prepare("SELECT * FROM usuario WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        if (password_verify($contrasena, $usuario["contraseña"])) {
            $_SESSION["user_id"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["tipo"] = $usuario["rol"];

            if ($usuario["rol"] === "empleador") {
                header("Location: panel_empleador.php");
            } else {
                header("Location: panel_empleado.php");
            }
            exit();
        } else {
            header("Location: login.php?msg=" . urlencode("Contraseña incorrecta"));
            exit();
        }
    } else {
        header("Location: login.php?msg=" . urlencode("Usuario no encontrado"));
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
