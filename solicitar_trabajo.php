<?php
session_start();
include("conexion.php");

// Verificar que el usuario esté logueado y sea empleado
if (!isset($_SESSION["user_id"]) || $_SESSION["tipo"] !== "empleado") {
    header("Location: login.php");
    exit();
}

$id_empleado = null;

// Obtener id_empleado según id_usuario actual
$stmtEmp = $conn->prepare("SELECT id_empleado FROM empleado WHERE id_usuario = ?");
$stmtEmp->bind_param("i", $_SESSION["user_id"]);
$stmtEmp->execute();
$resultEmp = $stmtEmp->get_result();
if ($resultEmp->num_rows === 1) {
    $rowEmp = $resultEmp->fetch_assoc();
    $id_empleado = $rowEmp["id_empleado"];
} else {
    die("Perfil de empleado no encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_trabajo = intval($_POST["id_trabajo"]);

    // Validar que el trabajo exista
    $stmtCheck = $conn->prepare("SELECT id_trabajo FROM trabajo_disponible WHERE id_trabajo = ?");
    $stmtCheck->bind_param("i", $id_trabajo);
    $stmtCheck->execute();
    $resultCheck = $stmtCheck->get_result();
    if ($resultCheck->num_rows !== 1) {
        die("Trabajo no válido.");
    }

    // Insertar la solicitud en la tabla solicitud_trabajo
    $stmtInsert = $conn->prepare("INSERT INTO solicitud_trabajo (id_trabajo, id_empleado) VALUES (?, ?)");
    $stmtInsert->bind_param("ii", $id_trabajo, $id_empleado);
    if ($stmtInsert->execute()) {
        // Redirigir al home después de solicitar con mensaje
        header("Location: home.php?solicitud=exitosa");
        exit();
    } else {
        die("Error al enviar la solicitud. Intenta nuevamente.");
    }
} else {
    die("Acceso inválido.");
}