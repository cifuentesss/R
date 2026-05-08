<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
require_once __DIR__ . '/helpers.php';
requireLogin();

if (!isAdmin()) {
    setFlash('error', 'No tienes permisos para eliminar materiales.');
    redirectTo('inventario.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrf()) {
    setFlash('error', 'Solicitud inválida.');
    redirectTo('inventario.php');
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    setFlash('error', 'Material inválido.');
    redirectTo('inventario.php');
}

$stmt = $pdo->prepare('DELETE FROM materiales WHERE id_material = ?');
$stmt->execute([$id]);
setFlash('success', 'Material eliminado correctamente.');
redirectTo('inventario.php');

