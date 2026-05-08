<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
session_start();

// Configuración de la conexión a la base de datos
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'taller_soporte');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME', 'Taller Soporte R');

define('APP_URL', '/r');

// Token simple para formularios
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

