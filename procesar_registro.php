<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $email = trim($_POST["email"]);
    $contrasena = $_POST["contrasena"];
    $tipo = $_POST["tipo"];

    if (empty($nombre) || empty($email) || empty($contrasena) || empty($tipo)) {
        echo "<script>alert('Por favor, complete todos los campos obligatorios.'); window.location.href='registro.php';</script>";
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Correo electrónico no válido.'); window.location.href='registro.php';</script>";
        exit();
    }

    // Verificar si email ya existe
    $stmt_check = $conn->prepare("SELECT id_usuario FROM usuario WHERE email = ?");
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        // Email duplicado: redirigir con parámetro GET
        header("Location: registro.php?error=email_duplicado");
        exit();
    }
    $stmt_check->close();

    $hash_password = password_hash($contrasena, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuario (nombre, email, contraseña, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $email, $hash_password, $tipo);

    if ($stmt->execute()) {
        $id_usuario = $stmt->insert_id;

        if ($tipo === "empleado") {
            $profesion = isset($_POST["profesion"]) ? trim($_POST["profesion"]) : "";
            $experiencia = isset($_POST["experiencia"]) ? trim($_POST["experiencia"]) : "";

            $stmt2 = $conn->prepare("INSERT INTO empleado (id_usuario, profesion, experiencia) VALUES (?, ?, ?)");
            $stmt2->bind_param("iss", $id_usuario, $profesion, $experiencia);

            if (!$stmt2->execute()) {
                echo "<script>alert('Error al guardar datos de empleado.'); window.location.href='registro.php';</script>";
                exit();
            }
            $stmt2->close();

        } elseif ($tipo === "empleador") {
            $empresa = isset($_POST["empresa"]) ? trim($_POST["empresa"]) : "";

            $stmt3 = $conn->prepare("INSERT INTO empleador (id_usuario, empresa) VALUES (?, ?)");
            $stmt3->bind_param("is", $id_usuario, $empresa);

            if (!$stmt3->execute()) {
                echo "<script>alert('Error al guardar datos de empleador.'); window.location.href='registro.php';</script>";
                exit();
            }
            $stmt3->close();
        }

        // Redirigir a login con mensaje de éxito
        header("Location: login.php?msg=registro_exitoso");
        exit();

    } else {
        echo "<script>alert('Error al registrar usuario.'); window.location.href='registro.php';</script>";
        exit();
    }

    $stmt->close();
    $conn->close();
} else {
    header("Location: registro.php");
    exit();
}
