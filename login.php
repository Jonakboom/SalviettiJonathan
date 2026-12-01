<?php
session_start();
$conexion = new mysqli("localhost", "root", "", "salvietti");
$conexion->set_charset("utf8mb4");

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);

    $stmt = $conexion->prepare("INSERT INTO usuario (correo, contrasena) VALUES (?, ?)");
    $stmt->bind_param("ss", $correo, $contrasena);

    if ($stmt->execute()) {
        $mensaje = "Usuario registrado.";
    } else {
        $mensaje = "Error al registrar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salvietti | Registro</title>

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

        dialog:not([open]) {
            display: none;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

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
                        <a class="nav-link" href="inventario.php">Inventario</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="registro.php">Registro</a>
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

<div class="container mb-5 flex-grow-1">
    <div class="row justify-content-center">
        <div class="md:col-5">
            <form method="POST" class="card p-4 shadow-sm">
                <h4 class="mb-3">Registrarse</h4>

                <?php if ($mensaje !== "") { ?>
                    <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
                <?php } ?>

                <div class="mb-3">
                    <label for="correoRegistro" class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" class="form-control" id="correoRegistro" required>
                </div>
                <div class="mb-3">
                    <label for="contrasenaRegistro" class="form-label">Contraseña</label>
                    <input type="password" name="contrasena" class="form-control" id="contrasenaRegistro" required>
                </div>
                <button type="submit" class="btn-solid theme-success w-100">Registrar</button>
            </form>
        </div>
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