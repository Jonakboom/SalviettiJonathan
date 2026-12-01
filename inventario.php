<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
$conexion = new mysqli("localhost", "root", "", "salvietti");
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

if (isset($_GET['salir'])) {
    session_destroy();
    header("Location: inventario.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['usuario'])) {
        $correo = $_POST['correo'] ?? '';
        $contrasena = $_POST['contrasena'] ?? '';

        $stmt = $conexion->prepare("SELECT * FROM usuario WHERE correo = ?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $usuario = $stmt->get_result()->fetch_assoc();

        if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
            $_SESSION['usuario'] = $usuario['correo'];
        }
    } else {
        $nombre = $_POST['nombre'] ?? '';
        $descripcion = $_POST['descripcion'] ?? '';
        $precio = $_POST['precio'] ?? 0;
        $imagen = null;

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                if (!is_dir("uploads")) {
                    mkdir("uploads", 0755, true);
                }
                $imagen = uniqid() . "." . $extension;
                move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/" . $imagen);
            }
        }

        $stmt = $conexion->prepare("INSERT INTO inventario (nombre, descripcion, precio, imagen) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssds", $nombre, $descripcion, $precio, $imagen);
        $stmt->execute();
    }

    header("Location: inventario.php");
    exit;
}

$productos = $conexion->query("SELECT * FROM inventario ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvietti | Inventario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-success-base: #166b34;
            --bs-success-bg: #166b34;
            --bs-success-bg-subtle: #dcefe3;
            --bs-success-bg-muted: #b4dcc1;
            --bs-success-fg: #166b34;
            --bs-success-fg-emphasis: #0c3d1d;
            --bs-success-border: #7fb894;
            --bs-success-focus-ring: color-mix(in oklch, #166b34 50%, white);
            --bs-success-contrast: #ffffff;

            --bs-danger-base: #cf1a1f;
            --bs-danger-bg: #cf1a1f;
            --bs-danger-bg-subtle: #fbe0e1;
            --bs-danger-bg-muted: #f4b8ba;
            --bs-danger-fg: #b3161a;
            --bs-danger-fg-emphasis: #700e10;
            --bs-danger-border: #e8898c;
            --bs-danger-focus-ring: color-mix(in oklch, #cf1a1f 50%, white);
            --bs-danger-contrast: #ffffff;

            --bs-warning-base: #fdc916;
            --bs-warning-bg: #fdc916;
            --bs-warning-bg-subtle: #fff4cc;
            --bs-warning-bg-muted: #ffe699;
            --bs-warning-fg: #000000;
            --bs-warning-fg-emphasis: #000000;
            --bs-warning-border: #f0cf5a;
            --bs-warning-focus-ring: color-mix(in oklch, #fdc916 50%, white);
            --bs-warning-contrast: #000000;
        }
    </style>
</head>
<body>

<nav class="navbar md:navbar-expand bg-success sticky-top shadow mb-4" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="img/logo.png" alt="Salvietti" width="48" height="48">
        </a>

        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon" aria-hidden="true"></span>
        </button>

        <dialog class="drawer drawer-end" tabindex="-1" id="menuPrincipal" aria-labelledby="menuPrincipalTitulo">
            <div class="drawer-header">
                <h5 class="drawer-title" id="menuPrincipalTitulo">Menú</h5>
                <button type="button" class="btn-close" data-bs-dismiss="drawer" aria-label="Cerrar"></button>
            </div>
            <div class="drawer-body">
                <ul class="navbar-nav me-auto mb-5 md:mb-0">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="productos.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="inventario.php">Inventario</a>
                    </li>
                </ul>

                <?php if (isset($_SESSION['usuario'])) { ?>
                    <a class="btn-solid theme-warning" href="inventario.php?salir=1">Cerrar sesión</a>
                <?php } else { ?>
                    <a class="btn-solid theme-warning" href="login.php">Iniciar sesión</a>
                <?php } ?>
            </div>
        </dialog>
    </div>
</nav>

<div class="container mb-5">
    <?php if (!isset($_SESSION['usuario'])) { ?>
        <div class="row justify-content-center">
            <div class="md:col-5">
                <form method="POST" class="card p-4 shadow-sm">
                    <h4 class="mb-3">Iniciar sesión</h4>
                    <div class="mb-3">
                        <label for="correoLogin" class="form-label">Correo electrónico</label>
                        <input type="email" name="correo" class="form-control" id="correoLogin" aria-describedby="emailHelp" required>
                        <div id="emailHelp" class="form-text">Nunca compartiremos tu email con alguien más.</div>
                    </div>
                    <div class="mb-3">
                        <label for="contrasenaLogin" class="form-label">Contraseña</label>
                        <input type="password" name="contrasena" class="form-control" id="contrasenaLogin" required>
                    </div>
                    <button type="submit" class="btn-solid theme-success w-100">Entrar</button>
                </form>
            </div>
        </div>
    <?php } else { ?>
        <div class="row justify-content-center mb-5">
            <div class="md:col-6">
                <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
                    <h4 class="mb-3">Agregar producto</h4>
                    <div class="mb-3">
                        <label for="nombreProducto" class="form-label">Producto</label>
                        <input type="text" name="nombre" class="form-control" id="nombreProducto" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcionProducto" class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" id="descripcionProducto" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="precioProducto" class="form-label">Precio</label>
                        <input type="number" step="0.01" name="precio" class="form-control" id="precioProducto" required>
                    </div>
                    <div class="mb-3">
                        <label for="imagenProducto" class="form-label">Imagen</label>
                        <input type="file" name="imagen" accept="image/*" class="form-control" id="imagenProducto">
                    </div>
                    <button type="submit" class="btn-solid theme-success">Guardar producto</button>
                </form>
            </div>
        </div>
    <?php } ?>

    <h3 class="mb-4">Inventario</h3>
    <div class="row sm:row-cols-2 md:row-cols-3 g-4">
        <?php while ($p = $productos->fetch_assoc()) { ?>
            <div class="col">
                <div class="card h-100" style="width: 18rem;">
                    <img
                        src="<?= $p['imagen'] ? 'uploads/' . htmlspecialchars($p['imagen']) : 'img/hotwheel9.jpeg' ?>"
                        class="card-img-top"
                        alt="<?= htmlspecialchars($p['nombre']) ?>"
                    >
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($p['precio']) ?>$</h5>
                        <p class="card-text"><?= htmlspecialchars($p['descripcion']) ?></p>
                        <a href="#" class="btn-solid theme-danger mt-auto"><?= htmlspecialchars($p['nombre']) ?></a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<div class="mt-5 overflow-hidden">
    <div class="row g-0" aria-hidden="true">
        <div class="col-4 bg-danger py-2"></div>
        <div class="col-4 bg-warning py-2"></div>
        <div class="col-4 bg-success py-2"></div>
    </div>

    <footer class="bg-success py-4" style="color: var(--bs-success-contrast);">
        <div class="container">
            <div class="row gy-3 align-items-center text-center md:text-start">
                <div class="md:col-4 d-flex flex-column sm:flex-row align-items-center justify-content-center md:justify-content-start gap-2">
                    <img src="img/logo.png" alt="Salvietti" width="48" height="48">
                    <div>
                        <div class="fw-bold">Salvietti</div>
                        <div class="small">Gaseosas de Bolivia</div>
                    </div>
                </div>

                <div class="md:col-5 small">
                    <div><strong>Contacto:</strong> +591 71351166</div>
                    <div><strong>Correo:</strong> salvietti@gmail.com.bo · Lun-Vie 08:00-18:00</div>
                </div>

                <div class="md:col-3 small text-center md:text-end">
                    <div>&copy; <?= date('Y') ?> Salvietti</div>
                    <div>Desarrollado por: <strong>Jonathan Gualberto Lopez Angel</strong></div>
                </div>
            </div>
        </div>
    </footer>
</div>

<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>