<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Registro - TrabajosYa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
    body {
      background: linear-gradient(135deg, #6b4b95, #a08fd8);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      color: #f0f0f5;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
      background-color: rgba(58, 41, 102, 0.85);
      box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    .navbar .nav-link, .navbar-brand {
      color: #f0f0f5 !important;
      font-weight: 600;
      letter-spacing: 0.03em;
    }
    .card {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      padding: 3rem 4rem;
      color: #422d63;
      border: none;
      transition: transform 0.3s ease;
      max-width: 900px; /* Más ancho */
      margin: auto;
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      justify-content: center;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.25);
    }
    h3 {
      font-weight: 700;
      margin-bottom: 2rem;
      letter-spacing: 0.05em;
      color: #422d63;
      text-align: center;
      width: 100%;
    }
    label {
      font-weight: 600;
      color: #5a4784;
    }
    /* Columnas para inputs, más anchas */
    .col-half {
      flex: 1 1 48%;
      min-width: 400px; /* Más ancho que antes */
    }
    .col-full {
      flex: 1 1 100%;
    }
    input.form-control, select.form-select, textarea.form-control {
      border-radius: 10px;
      border: 1.8px solid #a08fd8;
      transition: border-color 0.3s ease;
      width: 100%;  /* Para que ocupe todo el ancho de la columna */
      font-size: 1.1rem; /* Más grande para mejor legibilidad */
      padding: 0.6rem 1rem;
    }
    input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
      border-color: #6b4b95;
      box-shadow: 0 0 8px #6b4b95;
      outline: none;
    }
    textarea.form-control {
      resize: vertical;
      min-height: 100px;
    }
    .btn-register {
      background: linear-gradient(90deg, #422d63 0%, #6b4b95 100%);
      border: none;
      border-radius: 50px;
      font-weight: 700;
      padding: 1rem 2rem;
      letter-spacing: 0.05em;
      transition: background 0.3s ease;
      color: #f0f0f5;
      box-shadow: 0 6px 15px rgba(66, 45, 99, 0.5);
      width: 100%;
      max-width: 400px;
      margin: 2rem auto 0;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 1.1rem;
      cursor: pointer;
    }
    .btn-register:hover {
      background: linear-gradient(90deg, #6b4b95 0%, #422d63 100%);
      box-shadow: 0 8px 20px rgba(66, 45, 99, 0.7);
    }
    .text-center {
      width: 100%;
      text-align: center;
      margin-top: 1.5rem;
    }
    .text-center small a {
      color: #422d63;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .text-center small a:hover {
      color: #6b4b95;
      text-decoration: underline;
    }
    footer {
      margin-top: auto;
      background-color: rgba(58, 41, 102, 0.85);
      color: #f0f0f5;
      padding: 1rem 0;
      text-align: center;
      font-weight: 600;
      letter-spacing: 0.04em;
    }
  </style>
  <script>
    function mostrarCampos() {
      const tipo = document.getElementById('tipo').value;
      document.getElementById('campos-empleado').style.display = tipo === 'empleado' ? 'block' : 'none';
      document.getElementById('campos-empleador').style.display = tipo === 'empleador' ? 'block' : 'none';
    }
    window.addEventListener('DOMContentLoaded', mostrarCampos);
  </script>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-briefcase-fill"></i> TrabajosYa</a>
  </div>
</nav>

<div class="container py-5 d-flex justify-content-center align-items-center flex-grow-1">
  <form action="procesar_registro.php" method="POST" autocomplete="off" class="card">
    <h3><i class="bi bi-person-plus-fill"></i> Crear cuenta</h3>

    <div class="col-half">
      <label for="nombre">Nombre completo</label>
      <input type="text" id="nombre" name="nombre" class="form-control" required />
    </div>

    <div class="col-half">
      <label for="email">Correo electrónico</label>
      <input type="email" id="email" name="email" class="form-control" required />
    </div>

    <div class="col-half">
      <label for="contrasena">Contraseña</label>
      <input type="password" id="contrasena" name="contrasena" class="form-control" required />
    </div>

    <div class="col-half">
      <label for="tipo">Tipo de usuario</label>
      <select id="tipo" name="tipo" class="form-select" required onchange="mostrarCampos()">
        <option value="">Seleccionar...</option>
        <option value="empleador">Empleador</option>
        <option value="empleado">Empleado</option>
      </select>
    </div>

    <!-- Campos para empleado -->
    <div id="campos-empleado" class="col-full" style="display:none;">
      <div class="mb-3">
        <label for="profesion">Profesión</label>
        <input type="text" id="profesion" name="profesion" class="form-control" />
      </div>
      <div class="mb-3">
        <label for="experiencia">Experiencia</label>
        <textarea id="experiencia" name="experiencia" class="form-control" rows="4"></textarea>
      </div>
    </div>

    <!-- Campos para empleador -->
    <div id="campos-empleador" class="col-full" style="display:none;">
      <div class="mb-3">
        <label for="empresa">Nombre de la empresa</label>
        <input type="text" id="empresa" name="empresa" class="form-control" />
      </div>
    </div>

    <button type="submit" class="btn btn-register"><i class="bi bi-check-circle-fill"></i> Registrarme</button>

    <div class="text-center">
      <small>¿Ya tenés cuenta? <a href="login.php">Iniciá sesión</a></small>
    </div>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
