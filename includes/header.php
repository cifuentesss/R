<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
if (!defined('APP_NAME')) {
    exit;
}
$user = currentUser();
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars(APP_NAME); ?> - <?php echo ucfirst(pathinfo($current, PATHINFO_FILENAME)); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <div class="container topbar-content">
        <a class="brand" href="index.php">
            <span class="brand-icon">🔧</span>
            <span><?php echo htmlspecialchars(APP_NAME); ?></span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Mostrar menú">☰</button>
        <nav class="main-nav" id="mainNav">
            <a href="index.php" class="<?php echo $current === 'index.php' ? 'active' : ''; ?>">Inicio</a>
            <a href="clientes.php" class="<?php echo $current === 'clientes.php' ? 'active' : ''; ?>">Clientes</a>
            <a href="tickets.php" class="<?php echo $current === 'tickets.php' ? 'active' : ''; ?>">Tickets</a>
            <a href="proyectos.php" class="<?php echo $current === 'proyectos.php' ? 'active' : ''; ?>">Proyectos</a>
            <a href="inventario.php" class="<?php echo $current === 'inventario.php' ? 'active' : ''; ?>">Inventario</a>
            <?php if (isAdmin()): ?>
                <a href="usuarios.php" class="<?php echo $current === 'usuarios.php' ? 'active' : ''; ?>">Usuarios</a>
            <?php endif; ?>
        </nav>
        <div class="user-panel">
            <span class="user-label"><?php echo htmlspecialchars($user['nombre']); ?></span>
            <a class="button secondary" href="logout.php">Cerrar sesión</a>
        </div>
    </div>
</header>
<main class="page-content">

