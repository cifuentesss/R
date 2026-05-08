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
    setFlash('error', 'No tienes permisos para eliminar proyectos.');
    redirectTo('proyectos.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !validateCsrf()) {
    setFlash('error', 'Solicitud inválida.');
    redirectTo('proyectos.php');
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
if ($id <= 0) {
    setFlash('error', 'Proyecto inválido.');
    redirectTo('proyectos.php');
}

$stmt = $pdo->prepare('DELETE FROM proyectos WHERE id_proyecto = ?');
$stmt->execute([$id]);
setFlash('success', 'Proyecto eliminado correctamente.');
redirectTo('proyectos.php');

