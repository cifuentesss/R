<?php
/**
 * Project: Workshop Management System
 * Author: Ovedci@gmail.com and Pedro Cifuentes
 * Elaboration Date: 2026-05-08
 * Version: 1.1.1
 * Description: This version 1.1.1 emphasizes robust performance optimizations and comprehensive CRUD operations for workshop management.
 */
require_once __DIR__ . '/auth.php';
requireLogin();
if (!isAdmin()) {
    redirectTo('index.php');
}
require_once __DIR__ . '/db.php';

$usuarios = $pdo->query('SELECT id_usuario, nombre, correo, rol, estado, fecha_creacion FROM usuarios ORDER BY fecha_creacion DESC')->fetchAll();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow">Usuarios</span>
            <h1>Administración de cuentas</h1>
            <p>Revisa los usuarios del sistema y su estado de acceso.</p>
        </div>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Creación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?php echo $usuario['id_usuario']; ?></td>
                        <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['correo']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($usuario['rol'])); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($usuario['estado'])); ?></td>
                        <td><?php echo htmlspecialchars($usuario['fecha_creacion']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

