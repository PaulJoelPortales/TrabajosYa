<?php
session_start();
include("conexion.php");

// Verificar que el usuario esté logueado y sea empleador
if (!isset($_SESSION["user_id"]) || $_SESSION["tipo"] !== "empleador") {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION["user_id"];
$errores = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $ubicacion = trim($_POST["ubicacion"] ?? "");
    $sueldo = trim($_POST["sueldo"] ?? "");

    if ($titulo === "") $errores[] = "El título es obligatorio.";
    if ($descripcion === "") $errores[] = "La descripción es obligatoria.";
    if ($ubicacion === "") $errores[] = "La ubicación es obligatoria.";
    if ($sueldo === "" || !is_numeric($sueldo) || $sueldo < 0) $errores[] = "El sueldo debe ser un número positivo.";

    if (empty($errores)) {
        $stmtEmp = $conn->prepare("SELECT id_empleador FROM empleador WHERE id_usuario = ?");
        $stmtEmp->bind_param("i", $id_usuario);
        $stmtEmp->execute();
        $resEmp = $stmtEmp->get_result();

        if ($resEmp->num_rows === 1) {
            $rowEmp = $resEmp->fetch_assoc();
            $id_empleador = $rowEmp["id_empleador"];

            $fecha_publicacion = date("Y-m-d H:i:s");
            $stmt = $conn->prepare("INSERT INTO trabajo_disponible (id_empleador, titulo, descripcion, ubicacion, sueldo, fecha_publicacion) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssis", $id_empleador, $titulo, $descripcion, $ubicacion, $sueldo, $fecha_publicacion);

            if ($stmt->execute()) {
                // Redirigir a home.php después de publicar el trabajo
                header("Location: home.php");
                exit();
            } else {
                $errores[] = "Error al publicar el trabajo. Intenta nuevamente.";
            }
        } else {
            $errores[] = "No se encontró perfil de empleador asociado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Publicar Trabajo - TrabajosYa</title>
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
        nav {
            background-color: #422d63;
            box-shadow: 0 2px 10px rgba(0,0,0,0.25);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        nav a {
            color: #f0f0f5;
            font-weight: 600;
            text-decoration: none;
            margin-right: 1rem;
            font-size: 1.1rem;
        }
        nav a:hover {
            color: #d5b8e4;
        }
        main {
            flex-grow: 1;
            max-width: 600px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        h1 {
            color: #422d63;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }
        label {
            font-weight: 600;
            color: #422d63;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 0.6rem;
            margin-bottom: 1rem;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        .input-sueldo-wrapper {
            position: relative;
            max-width: 200px;
        }
        .input-sueldo-wrapper span {
            position: absolute;
            top: 50%;
            left: 10px;
            transform: translateY(-50%);
            color: #422d63;
            font-weight: 700;
            user-select: none;
            pointer-events: none;
            font-size: 1.1rem;
        }
        .input-sueldo-wrapper input {
            padding-left: 25px;
        }
        button {
            background: linear-gradient(90deg, #422d63 0%, #6b4b95 100%);
            color: #f0f0f5;
            font-weight: 700;
            border: none;
            border-radius: 50px;
            padding: 0.7rem 2rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background: linear-gradient(90deg, #6b4b95 0%, #422d63 100%);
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
    </style>
</head>
<body>

<nav>
    <div>
        <a href="home.php"><i class="bi bi-briefcase-fill"></i> TrabajosYa</a>
        <a href="panel_empleador.php"><i class="bi bi-speedometer2"></i> Mi Panel Empleador</a>
    </div>
    <a href="logout.php" style="color:#f0f0f5;"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
</nav>

<main>
    <h1>Publicar nuevo trabajo</h1>

    <?php if (!empty($errores)): ?>
        <div class="alert-danger">
            <ul>
                <?php foreach($errores as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="publicar_trabajo.php" novalidate>
        <label for="titulo">Título del trabajo</label>
        <input type="text" name="titulo" id="titulo" required value="<?php echo htmlspecialchars($_POST['titulo'] ?? ''); ?>" />

        <label for="descripcion">Descripción</label>
        <textarea name="descripcion" id="descripcion" required><?php echo htmlspecialchars($_POST['descripcion'] ?? ''); ?></textarea>

        <label for="ubicacion">Ubicación</label>
        <input type="text" name="ubicacion" id="ubicacion" required value="<?php echo htmlspecialchars($_POST['ubicacion'] ?? ''); ?>" />

        <label for="sueldo">Sueldo</label>
        <div class="input-sueldo-wrapper">
            <span>$</span>
            <input 
                type="text" 
                name="sueldo" 
                id="sueldo" 
                required
                pattern="^\d*\.?\d*$" 
                inputmode="decimal"
                value="<?php echo htmlspecialchars($_POST['sueldo'] ?? ''); ?>" 
                oninput="validarSueldo(this)" 
                autocomplete="off"
            />
        </div>

        <button type="submit"><i class="bi bi-file-earmark-plus"></i> Publicar trabajo</button>
    </form>
</main>

<script>
function validarSueldo(input) {
    input.value = input.value.replace(/[^0-9.]/g, '');
    const parts = input.value.split('.');
    if(parts.length > 2) {
        input.value = parts[0] + '.' + parts.slice(1).join('');
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
