<?php
session_start();
include("conexion.php");

$error = "";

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

            // Redirigir al home común para todos los usuarios
            header("Location: home.php");
            exit();
        } else {
            $error = "Contraseña incorrecta";
        }
    } else {
        $error = "Usuario no encontrado";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Iniciar Sesión - TrabajosYa</title>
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
      padding: 2rem;
      color: #422d63;
      border: none;
      transition: transform 0.3s ease;
      max-width: 400px;
      margin: auto;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(0,0,0,0.25);
    }
    h3 {
      font-weight: 700;
      margin-bottom: 1.5rem;
      letter-spacing: 0.05em;
      color: #422d63;
      text-align: center;
    }
    label {
      font-weight: 600;
      color: #5a4784;
    }
    .form-control {
      border-radius: 10px;
      border: 1.8px solid #a08fd8;
      transition: border-color 0.3s ease;
    }
    .form-control:focus {
      border-color: #6b4b95;
      box-shadow: 0 0 8px #6b4b95;
    }
    .btn-login {
      background: linear-gradient(90deg, #422d63 0%, #6b4b95 100%);
      border: none;
      border-radius: 50px;
      font-weight: 700;
      padding: 0.7rem;
      letter-spacing: 0.05em;
      transition: background 0.3s ease;
      color: #f0f0f5;
      box-shadow: 0 6px 15px rgba(66, 45, 99, 0.5);
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }
    .btn-login:hover {
      background: linear-gradient(90deg, #6b4b95 0%, #422d63 100%);
      box-shadow: 0 8px 20px rgba(66, 45, 99, 0.7);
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
    .error-msg {
      background-color: #f8d7da;
      color: #842029;
      border-radius: 8px;
      padding: 0.8rem 1rem;
      margin-bottom: 1rem;
      text-align: center;
      font-weight: 600;
    }
    .success-msg {
      background-color: #d1e7dd;
      color: #0f5132;
      border-radius: 8px;
      padding: 0.8rem 1rem;
      margin-bottom: 1rem;
      text-align: center;
      font-weight: 600;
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
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-briefcase-fill"></i> TrabajosYa</a>
  </div>
</nav>

<div class="container py-5 d-flex justify-content-center align-items-center flex-grow-1">
  <div class="card">
    <h3><i class="bi bi-box-arrow-in-right"></i> Iniciar sesión</h3>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'registro_exitoso'): ?>
      <div class="success-msg">¡Registro exitoso! Por favor, inicia sesión.</div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
      <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST" autocomplete="off">
      <div class="mb-4">
        <label for="email">Correo electrónico</label>
        <input type="email" id="email" name="email" class="form-control" required />
      </div>
      <div class="mb-4">
        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" class="form-control" required />
      </div>
      <button type="submit" class="btn btn-login"><i class="bi bi-check-circle-fill"></i> Entrar</button>
    </form>

    <div class="text-center mt-3">
      <small>¿No tenés cuenta? <a href="registro.php">Registrate</a></small>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
