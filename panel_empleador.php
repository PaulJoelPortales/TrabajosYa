<?php
session_start();
include("conexion.php");

// Verificar que el usuario esté logueado y sea empleador
if (!isset($_SESSION["user_id"]) || strtolower(trim($_SESSION["tipo"])) !== "empleador") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["user_id"];
$nombre = $_SESSION["nombre"];

// Obtener id_empleador y empresa
$stmtEmp = $conn->prepare("SELECT id_empleador, empresa FROM empleador WHERE id_usuario = ?");
$stmtEmp->bind_param("i", $id_usuario);
$stmtEmp->execute();
$resEmp = $stmtEmp->get_result();

if ($resEmp->num_rows !== 1) {
    die("Perfil de empleador no encontrado.");
}

$rowEmp = $resEmp->fetch_assoc();
$id_empleador = $rowEmp["id_empleador"];
$empresa = $rowEmp["empresa"];

// Procesar aceptación o rechazo de solicitud
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id_solicitud'], $_POST['accion'])) {
    $id_solicitud = intval($_POST['id_solicitud']);
    $accion = $_POST['accion']; // "aceptado" o "negado"

    if (!in_array($accion, ['aceptado', 'negado'])) {
        die("Acción inválida.");
    }

    $stmtUpdate = $conn->prepare(
        "UPDATE solicitud_trabajo st
         JOIN trabajo_disponible td ON st.id_trabajo = td.id_trabajo
         SET st.estado = ?
         WHERE st.id_solicitud = ? AND td.id_empleador = ?"
    );
    $stmtUpdate->bind_param("sii", $accion, $id_solicitud, $id_empleador);
    $stmtUpdate->execute();

    header("Location: panel_empleador.php?actualizado=1");
    exit();
}

// Obtener trabajos publicados
$stmtTrabajos = $conn->prepare(
    "SELECT id_trabajo, titulo, descripcion, ubicacion, sueldo, fecha_publicacion 
    FROM trabajo_disponible WHERE id_empleador = ? ORDER BY fecha_publicacion DESC"
);
$stmtTrabajos->bind_param("i", $id_empleador);
$stmtTrabajos->execute();
$resultTrabajos = $stmtTrabajos->get_result();

// Obtener solicitudes para esos trabajos con info del empleado (nombre, profesión, experiencia)
$stmtSolicitudes = $conn->prepare(
    "SELECT st.id_solicitud, st.estado, td.titulo, td.id_trabajo, e.nombre, e.profesion, e.experiencia
     FROM solicitud_trabajo st
     JOIN trabajo_disponible td ON st.id_trabajo = td.id_trabajo
     JOIN empleado em ON st.id_empleado = em.id_empleado
     JOIN usuario e ON em.id_usuario = e.id_usuario
     WHERE td.id_empleador = ?
     ORDER BY st.id_solicitud DESC"
);
$stmtSolicitudes->bind_param("i", $id_empleador);
$stmtSolicitudes->execute();
$resultSolicitudes = $stmtSolicitudes->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Panel Empleador - TrabajosYa</title>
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
    .btn-accept, .btn-reject {
        font-weight: 700;
        border-radius: 50px;
        padding: 0.4rem 1.3rem;
        transition: background 0.3s ease;
        border: none;
        color: #f0f0f5;
        cursor: pointer;
        margin-right: 0.5rem;
        font-size: 0.9rem;
    }
    .btn-accept {
        background-color: #28a745;
    }
    .btn-accept:hover {
        background-color: #218838;
    }
    .btn-reject {
        background-color: #dc3545;
    }
    .btn-reject:hover {
        background-color: #c82333;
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
            <a href="publicar_trabajo.php" class="btn btn-outline-light btn-sm me-2"><i class="bi bi-file-earmark-plus"></i> Publicar trabajo</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        </div>
    </div>
</nav>

<div class="container text-center">
    <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?></h1>
    <h2>Empresa: <?php echo htmlspecialchars($empresa); ?></h2>

    <section>
        <h2>Trabajos publicados</h2>
        <?php if ($resultTrabajos && $resultTrabajos->num_rows > 0): ?>
            <?php while ($trabajo = $resultTrabajos->fetch_assoc()): ?>
                <div class="card text-start">
                    <h4><?php echo htmlspecialchars($trabajo["titulo"]); ?></h4>
                    <p><?php echo nl2br(htmlspecialchars($trabajo["descripcion"])); ?></p>
                    <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($trabajo["ubicacion"]); ?></p>
                    <p><strong>Sueldo:</strong> $<?php echo htmlspecialchars($trabajo["sueldo"]); ?></p>
                    <p><small>Publicado el <?php echo date("d/m/Y", strtotime($trabajo["fecha_publicacion"])); ?></small></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No has publicado trabajos todavía.</p>
        <?php endif; ?>
    </section>

    <section style="margin-top: 3rem;">
        <h2>Solicitudes recibidas</h2>
        <?php if ($resultSolicitudes && $resultSolicitudes->num_rows > 0): ?>
            <?php while ($sol = $resultSolicitudes->fetch_assoc()): ?>
                <?php
                    $estado = strtolower(str_replace(" ", "_", $sol['estado']));
                    if (!in_array($estado, ['aceptado', 'negado', 'en_espera'])) {
                        $estado = "en_espera";
                    }
                ?>
                <div class="card text-start">
                    <h5>Trabajo: <?php echo htmlspecialchars($sol['titulo']); ?></h5>
                    <p><strong>Empleado:</strong> <?php echo htmlspecialchars($sol['nombre']); ?></p>
                    <p><strong>Profesión:</strong> <?php echo htmlspecialchars($sol['profesion'] ?: 'No especificada'); ?></p>
                    <p><strong>Experiencia:</strong> <?php echo nl2br(htmlspecialchars($sol['experiencia'] ?: 'No especificada')); ?></p>
                    <p>Estado: <span class="status <?php echo $estado; ?>"><?php echo ucfirst(str_replace("_", " ", $estado)); ?></span></p>

                    <?php if ($estado === 'en_espera'): ?>
                    <form method="post" style="margin-top: 0.7rem;">
                        <input type="hidden" name="id_solicitud" value="<?php echo $sol['id_solicitud']; ?>">
                        <button type="submit" name="accion" value="aceptado" class="btn-accept"><i class="bi bi-check-circle"></i> Aceptar</button>
                        <button type="submit" name="accion" value="negado" class="btn-reject"><i class="bi bi-x-circle"></i> Rechazar</button>
                    </form>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No tienes solicitudes recibidas aún.</p>
        <?php endif; ?>
    </section>
</div>

<footer>
    <p>&copy; <?php echo date("Y"); ?> TrabajosYa - Todos los derechos reservados</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
