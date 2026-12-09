<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: panel.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - Sistema de Rifa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .login-card { width: 100%; max-width: 400px; }
        #imgCaptcha { width: 140px; height: 40px; }
    </style>
</head>
<body class="min-vh-100 d-flex align-items-center bg-light py-4">
    <main class="container">
        <section class="card shadow-sm login-card mx-auto">
            <div class="card-body p-4">
                <h1 class="h4 text-center mb-4">Sistema de Rifa</h1>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger" role="alert">
                        Usuario, contraseña o CAPTCHA incorrectos. Inténtelo nuevamente.
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario</label>
                        <input class="form-control" type="text" name="usuario" id="usuario" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input class="form-control" type="password" name="password" id="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="captcha" class="form-label">Resuelva la operación</label>
                        <div class="input-group mb-2">
                            <img src="captcha.php" id="imgCaptcha" alt="CAPTCHA matemático" class="border rounded">
                            <button class="btn btn-outline-secondary" type="button" aria-label="Generar otro CAPTCHA"
                                onclick="document.getElementById('imgCaptcha').src='captcha.php?'+Math.random()">
                                <i class="bi bi-arrow-clockwise" aria-hidden="true"></i>
                            </button>
                        </div>
                        <input class="form-control" type="number" name="captcha" id="captcha" required>
                    </div>

                    <button class="btn btn-dark w-100" type="submit">Ingresar</button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
