<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
require_once __DIR__ . '/auth.php';
if (isLoggedIn()) {
    redirectTo('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $csrf = $_POST['csrf_token'] ?? '';

    if ($csrf !== $_SESSION['csrf_token']) {
        $error = 'Solicitud inválida, inténtalo de nuevo.';
    } elseif ($correo === '' || $password === '') {
        $error = 'Debes ingresar correo y contraseña.';
    } elseif (loginUser($correo, $password)) {
        redirectTo('index.php');
    } else {
        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(APP_NAME); ?> - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-page">
<div class="login-shell">
    <div class="login-card">
        <div class="login-art">
            <div>
                <h1>Bienvenido</h1>
                <p>Ingresa con tu cuenta para gestionar el taller.</p>
            </div>
            <img src="assets/img/hero-illustration.svg" alt="Ilustración de administración de taller">
        </div>
        <div class="login-form-card">
            <h2>Acceso seguro</h2>
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" action="login.php" class="card-form">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                <label>
                    <span>Correo</span>
                    <input type="email" name="correo" value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>" required>
                </label>
                <label>
                    <span>Contraseña</span>
                    <input type="password" name="password" minlength="6" required>
                </label>
                <button type="submit" class="button primary">Entrar</button>
            </form>
            <p class="muted">Usa el correo del usuario y su contraseña registrada.</p>
        </div>
    </div>
</div>
</body>
</html>

