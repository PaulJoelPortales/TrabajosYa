<?php
session_start();
include("conexion.php"); // Conexión a la BD

// Verificamos que el usuario esté logueado
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$nombre = $_SESSION["nombre"];
$tipo = $_SESSION["tipo"];

// Obtener trabajos disponibles (más recientes primero)
$sql = "SELECT t.id_trabajo, t.titulo, t.descripcion, t.ubicacion, t.sueldo, t.fecha_publicacion, e.empresa
        FROM trabajo_disponible t
        JOIN empleador e ON t.id_empleador = e.id_empleador
        ORDER BY t.fecha_publicacion DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Panel de Usuario - TrabajosYa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #6b4b95, #a08fd8);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f0f0f5;
            display: flex;
            flex-direction: column;
        }
        nav {
            background-color: rgba(58, 41, 102, 0.85);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        nav a {
            color: #f0f0f5;
            font-weight: 600;
            margin-right: 1.5rem;
            text-decoration: none;
            font-size: 1.1rem;
        }
        nav a:hover {
            color: #a08fd8;
        }
        main {
            flex-grow: 1;
            padding: 3rem 2rem;
        }
        h1 {
            margin-bottom: 1rem;
            font-weight: 700;
        }
        .btn-primary {
            background: linear-gradient(90deg, #422d63 0%, #6b4b95 100%);
            border: none;
            border-radius: 50px;
            padding: 0.7rem 2rem;
            font-weight: 700;
            color: #f0f0f5;
            margin: 0.5rem 0;
            transition: background 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #6b4b95 0%, #422d63 100%);
            color: #f0f0f5;
        }
        .card {
            background-color: rgba(255,255,255,0.9);
            color: #2E2E2E;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            margin-bottom: 1.5rem;
        }
        .card-title {
            color: #422d63;
            font-weight: bold;
        }
        .card-text {
            color: #333;
        }
        .alert {
            background-color: #d4edda;
            color: #155724;
            border-radius: 10px;
            padding: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 600px;
            margin: 1rem auto;
            font-weight: 700;
            text-align: center;
        }
        footer {
            background-color: rgba(58, 41, 102, 0.85);
            color: #f0f0f5;
            padding: 1rem 0;
            text-align: center;
            font-weight: 600;
            letter-spacing: 0.04em;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.3);
            margin-top: auto;
        }
    </style>
</head>
<body>

<nav>
    <a href="home.php"><i class="bi bi-house-door-fill"></i> Inicio</a>
    <?php if ($tipo === "empleador"): ?>
        <a href="panel_empleador.php"><i class="bi bi-speedometer2"></i> Mi Panel Empleador</a>
        <a href="publicar_trabajo.php"><i class="bi bi-file-earmark-plus"></i> Publicar Trabajo</a>
    <?php else: ?>
        <a href="panel_empleado.php"><i class="bi bi-speedometer2"></i> Mi Panel Empleado</a>
    <?php endif; ?>
    <a href="logout.php" class="btn-primary"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
</nav>

<main class="container">

<?php
// Mostrar mensaje si la solicitud fue exitosa
if (isset($_GET['solicitud']) && $_GET['solicitud'] === 'exitosa') {
    echo '<div class="alert"><i class="bi bi-check-circle-fill"></i> Trabajo solicitado exitosamente.</div>';
}
?>

    <h1>Bienvenido, <?php echo htmlspecialchars($nombre); ?>!</h1>
    <p>Estás conectado como <strong><?php echo ucfirst($tipo); ?></strong>.</p>

    <h2 class="mt-5">Trabajos Disponibles</h2>
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while($trabajo = $result->fetch_assoc()): ?>
            <div class="card p-3">
                <h5 class="card-title"><?php echo htmlspecialchars($trabajo['titulo']); ?></h5>
                <p class="card-text"><?php echo nl2br(htmlspecialchars($trabajo['descripcion'])); ?></p>
                <p><strong>Empresa:</strong> <?php echo htmlspecialchars($trabajo['empresa']); ?></p>
                <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($trabajo['ubicacion']); ?></p>
                <p><strong>Sueldo:</strong> $<?php echo htmlspecialchars($trabajo['sueldo']); ?></p>
                <p><small><i class="bi bi-calendar-event"></i> Publicado el <?php echo date("d/m/Y", strtotime($trabajo['fecha_publicacion'])); ?></small></p>

                <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'empleado'): ?>
                    <form method="post" action="solicitar_trabajo.php" class="mt-3">
                        <input type="hidden" name="id_trabajo" value="<?php echo $trabajo['id_trabajo']; ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-hand-thumbs-up"></i> Solicitar trabajo
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No hay trabajos disponibles en este momento.</p>
    <?php endif; ?>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
