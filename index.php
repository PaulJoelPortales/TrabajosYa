<?php
session_start();

// Si el usuario ya está logueado, redirigir a home.php
if (isset($_SESSION["nombre"])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>TrabajosYa - Inicio</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background-color: #e8ddea;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #2E2E2E;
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
    .btn-principal {
      background: linear-gradient(90deg, #422d63 0%, #6b4b95 100%);
      color: #f0f0f5;
      font-weight: 700;
      border-radius: 50px;
      padding: 0.6rem 1.5rem;
      box-shadow: 0 6px 15px rgba(66, 45, 99, 0.5);
      transition: background 0.3s ease;
    }
    .btn-principal:hover {
      background: linear-gradient(90deg, #6b4b95 0%, #422d63 100%);
      box-shadow: 0 8px 20px rgba(66, 45, 99, 0.7);
      color: #f0f0f5;
    }
    .btn-secundario {
      background: linear-gradient(90deg, #b98ace 0%, #d5b8e4 100%);
      color: #422d63;
      font-weight: 700;
      border-radius: 50px;
      padding: 0.6rem 1.5rem;
      box-shadow: 0 4px 12px rgba(185, 138, 206, 0.5);
      transition: background 0.3s ease;
    }
    .btn-secundario:hover {
      background: linear-gradient(90deg, #d5b8e4 0%, #b98ace 100%);
      color: #422d63;
      box-shadow: 0 6px 16px rgba(185, 138, 206, 0.7);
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
    .navbar-toggler {
      border-color: rgba(240, 240, 245, 0.7);
    }
    .navbar-toggler-icon {
      filter: invert(1);
    }
    .card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
      padding: 2rem;
      color: #422d63;
      border: none;
      transition: transform 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.2);
    }
    h1, h2, h5 {
      font-weight: 700;
      letter-spacing: 0.03em;
    }
    h1 {
      color: #422d63;
    }
    h2 {
      color: #422d63;
    }
    .lead {
      font-weight: 600;
      color: #4a3a6f;
    }
    .py-5.text-center > .container {
      max-width: 720px;
    }
    .row.text-center .card i {
      color: #422d63;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-briefcase-fill"></i> TrabajosYa</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav" aria-controls="menuNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menuNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-house-door-fill"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="registro.php"><i class="bi bi-person-plus-fill"></i> Registrarse</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php"><i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="py-5 text-center d-flex justify-content-center align-items-center flex-grow-1">
  <div class="container">
    <h1 class="fw-bold mb-3"><i class="bi bi-briefcase-fill"></i> Bienvenido a TrabajosYa</h1>
    <p class="lead mb-4">Conectamos <strong>empleadores</strong> y <strong>personas en búsqueda de trabajo</strong> de forma rápida y sencilla.</p>
    <a href="registro.php" class="btn btn-principal btn-lg me-2"><i class="bi bi-person-plus-fill"></i> Registrarse</a>
    <a href="login.php" class="btn btn-secundario btn-lg"><i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión</a>
  </div>
</div>

<section class="py-5">
  <div class="container">
    <h2 class="text-center mb-4"><i class="bi bi-lightbulb-fill"></i> ¿Cómo usar TrabajosYa?</h2>
    <div class="row text-center">
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3 border-0">
          <i class="bi bi-person-plus-fill display-4 mb-3"></i>
          <h5>1. Registrate</h5>
          <p>Crea una cuenta como <strong>Empleado</strong> o <strong>Empleador</strong>.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3 border-0">
          <i class="bi bi-box-arrow-in-right display-4 mb-3"></i>
          <h5>2. Iniciá sesión</h5>
          <p>Accedé a tu perfil con tu correo y contraseña.</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm p-3 border-0">
          <i class="bi bi-briefcase-fill display-4 mb-3"></i>
          <h5>3. Usá la plataforma</h5>
          <p>Publicá ofertas laborales o buscá trabajos según tu perfil.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
