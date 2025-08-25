<?php
session_start();
include("conexion.php");

// Verificar que el usuario esté logueado y sea empleado
if (!isset($_SESSION["user_id"]) || strtolower(trim($_SESSION["tipo"])) !== "empleado") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["user_id"];
$nombre = $_SESSION["nombre"];

// Obtener id_empleado
$stmtEmp = $conn->prepare("SELECT id_empleado FROM empleado WHERE id_usuario = ?");
$stmtEmp->bind_param("i", $id_usuario);
$stmtEmp->execute();
$resEmp = $stmtEmp->get_result();

if ($resEmp->num_rows !== 1) {
    die("Perfil de empleado no encontrado.");
}

$rowEmp = $resEmp->fetch_assoc();
$id_empleado = $rowEmp["id_empleado"];

// Obtener solicitudes realizadas por este empleado con info del trabajo y empleador
$stmtSolicitudes = $conn->prepare(
    "SELECT st.id_solicitud, st.estado, td.titulo, td.descripcion, td.ubicacion, td.sueldo, td.fecha_publicacion, em.empresa
    FROM solicitud_trabajo st
    JOIN trabajo_disponible td ON st.id_trabajo = td.id_trabajo
    JOIN empleador em ON td.id_empleador = em.id_empleador
    WHERE st.id_empleado = ?
    ORDER BY st.id_solicitud DESC"
);
$stmtSolicitudes->bind_param("i", $id_empleado);
$stmtSolicitudes->execute();
$resultSolicitudes = $stmtSolicitudes->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Panel Empleado - TrabajosYa</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
<style>
    body {
        background-color: #e8ddea;
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #2E2E2E;
        display: flex;
        flex-direction: column;
    }
    .navbar {
        background-color: #422d63;
        box-shadow: 0 2px 10px rgba(0,0,0,0.25);
    }
    .navbar .nav-link, .navbar-brand {
        color: #f0f0f5 !important;
        font-weight: 600;
        letter-spacing: 0.03em;
    }
    footer {
        background-color: #422d63;
        color: #f0f0f5;
        padding: 1rem 0;
        text-align: center;
        font-weight: 600;
        letter-spacing: 0.04em;
        margin-top: auto;
        box-shadow: 0 -2px 10px rgba(0,0,0,0.25);
    }
    .container {
        padding: 2rem;
        max-width: 900px;
        margin: auto;
        flex-grow: 1;
    }
    h1, h2 {
        color: #422d63;
        font-weight: 700;
        letter-spacing: 0.03em;
        margin-bottom: 1.5rem;
    }
    .card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        padding: 1.5rem 2rem;
        margin-bottom: 1.5rem;
        color: #422d63;
        transition: transform 0.2s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    }
    .status {
        font-weight: 700;
        padding: 0.4rem 1rem;
        border-radius: 15px;
        color: white;
        display: inline-block;
        font-size: 1rem;
        text-transform: capitalize;
    }
    .status.aceptado {
        background-color: #28a745;
    }
    .status.negado {
        background-color: #dc3545;
    }
    .status.en_espera {
        background-color: #ffc107;
        color: #212529;
    }
    p {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="home.php"><i class="bi bi-briefcase-fill"></i> TrabajosYa</a>
        <div>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container text-center">
    <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h1>
    <h2>Mis solicitudes de trabajo</h2>

    <?php if ($resultSolicitudes && $resultSolicitudes->num_rows > 0): ?>
        <?php while ($sol = $resultSolicitudes->fetch_assoc()): ?>
            <?php
                $estado = strtolower(str_replace(" ", "_", $sol['estado']));
                if (!in_array($estado, ['aceptado', 'negado', 'en_espera'])) {
                    $estado = "en_espera";
                }
            ?>
            <div class="card text-start">
                <h4><?php echo htmlspecialchars($sol['titulo']); ?></h4>
                <p><?php echo nl2br(htmlspecialchars($sol['descripcion'])); ?></p>
                <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($sol['ubicacion']); ?></p>
                <p><strong>Sueldo:</strong> $<?php echo htmlspecialchars($sol['sueldo']); ?></p>
                <p><small>Publicado el <?php echo date("d/m/Y", strtotime($sol['fecha_publicacion'])); ?></small></p>
                <p><strong>Empresa:</strong> <?php echo htmlspecialchars($sol['empresa']); ?></p>
                <p>Estado: <span class="status <?php echo $estado; ?>"><?php echo str_replace("_", " ", ucfirst($estado)); ?></span></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No has realizado solicitudes aún.</p>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
