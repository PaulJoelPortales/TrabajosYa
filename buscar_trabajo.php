<?php
session_start();
include("conexion.php");

// Solo para empleados logueados
if (!isset($_SESSION["user_id"]) || $_SESSION["tipo"] !== "empleado") {
    header("Location: login.php");
    exit();
}

// Parámetro para paginación (opcional)
$pagina = isset($_GET['pagina']) && is_numeric($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$por_pagina = 5;
$inicio = ($pagina - 1) * $por_pagina;

// Contar total de trabajos
$total_result = $conn->query("SELECT COUNT(*) as total FROM trabajo_disponible");
$total_trabajos = $total_result->fetch_assoc()['total'];

// Obtener trabajos con límite para paginado
$sql = "SELECT td.*, e.empresa FROM trabajo_disponible td 
        JOIN empleador e ON td.id_empleador = e.id_empleador
        ORDER BY td.fecha_publicacion DESC
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $inicio, $por_pagina);
$stmt->execute();
$result = $stmt->get_result();

$total_paginas = ceil($total_trabajos / $por_pagina);

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Buscar Trabajos - TrabajosYa</title>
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
      max-width: 900px;
      margin: auto;
      padding: 2rem;
    }
    .job-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      padding: 1.5rem;
      margin-bottom: 1.5rem;
      transition: transform 0.3s ease;
    }
    .job-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }
    .job-title {
      color: #422d63;
      font-weight: 700;
      margin-bottom: 0.3rem;
    }
    .job-company {
      font-weight: 600;
      color: #6b4b95;
      margin-bottom: 0.7rem;
    }
    .job-desc {
      color: #555;
      margin-bottom: 1rem;
    }
    .job-info {
      font-weight: 600;
      color: #422d63;
      display: flex;
      gap: 1rem;
      font-size: 0.9rem;
    }
    .pagination {
      display: flex;
      justify-content: center;
      gap: 0.5rem;
      margin-top: 2rem;
    }
    .pagination a {
      background: #6b4b95;
      color: white;
      padding: 0.5rem 0.9rem;
      border-radius: 50px;
      text-decoration: none;
      font-weight: 600;
      transition: background 0.3s ease;
    }
    .pagination a:hover {
      background: #422d63;
    }
    .pagination .active {
      background: #422d63;
      pointer-events: none;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-briefcase-fill"></i> TrabajosYa</a>
    <div>
      <a href="panel_empleado.php" class="btn btn-light btn-sm me-2"><i class="bi bi-speedometer2"></i> Mi Panel</a>
      <a href="logout.php" class="btn btn-danger btn-sm"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container">
  <h1 class="mb-4 text-center" style="color:#422d63;">Trabajos disponibles</h1>

  <?php if ($result->num_rows > 0): ?>
    <?php while($trabajo = $result->fetch_assoc()): ?>
      <div class="job-card">
        <div class="job-title"><?php echo htmlspecialchars($trabajo['titulo']); ?></div>
        <div class="job-company"><?php echo htmlspecialchars($trabajo['empresa']); ?></div>
        <div class="job-desc"><?php echo nl2br(htmlspecialchars($trabajo['descripcion'])); ?></div>
        <div class="job-info">
          <span><i class="bi bi-geo-alt-fill"></i> <?php echo htmlspecialchars($trabajo['ubicacion']); ?></span>
          <span><i class="bi bi-cash-stack"></i> $<?php echo number_format($trabajo['sueldo'], 0, ",", "."); ?></span>
          <span><i class="bi bi-calendar-event"></i> <?php echo date("d/m/Y", strtotime($trabajo['fecha_publicacion'])); ?></span>
        </div>
      </div>
    <?php endwhile; ?>

    <!-- Paginación -->
    <div class="pagination">
      <?php if($pagina > 1): ?>
        <a href="?pagina=<?php echo $pagina - 1; ?>">&laquo; Anterior</a>
      <?php endif; ?>

      <?php for($i = 1; $i <= $total_paginas; $i++): ?>
        <a href="?pagina=<?php echo $i; ?>" class="<?php echo $i === $pagina ? 'active' : ''; ?>"><?php echo $i; ?></a>
      <?php endfor; ?>

      <?php if($pagina < $total_paginas): ?>
        <a href="?pagina=<?php echo $pagina + 1; ?>">Siguiente &raquo;</a>
      <?php endif; ?>
    </div>

  <?php else: ?>
    <p class="text-center">No hay trabajos disponibles en este momento.</p>
  <?php endif; ?>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
    