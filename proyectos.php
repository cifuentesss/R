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
require_once __DIR__ . '/db.php';

$sql = 'SELECT p.id_proyecto, p.nombre, p.tipo, p.estado, p.costo_total, c.nombre AS cliente, p.fecha_inicio, p.fecha_fin
        FROM proyectos p
        LEFT JOIN clientes c ON c.id_cliente = p.id_cliente
        ORDER BY p.fecha_inicio DESC';
$proyectos = $pdo->query($sql)->fetchAll();
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow">Proyectos</span>
            <h1>Gestión de obras</h1>
            <p>Consulta los proyectos en ejecución, pausados o finalizados.</p>
        </div>
        <div>
            <a class="button primary" href="proyectos_form.php">Nuevo proyecto</a>
        </div>
    </div>
    <?php echo renderFlash(); ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Cliente</th>
                    <th>Tipo</th>
                    <th>Costo total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($proyectos as $proyecto): ?>
                    <tr>
                        <td><?php echo $proyecto['id_proyecto']; ?></td>
                        <td><?php echo htmlspecialchars($proyecto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($proyecto['cliente']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($proyecto['tipo'])); ?></td>
                        <td>$<?php echo number_format($proyecto['costo_total'], 2); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($proyecto['estado'])); ?></td>
                        <td>
                            <a class="button secondary" href="proyectos_form.php?id=<?php echo $proyecto['id_proyecto']; ?>">Editar</a>
                            <?php if (isAdmin()): ?>
                                <form method="post" action="proyectos_delete.php" class="inline-form" onsubmit="return confirm('Eliminar este proyecto?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo $proyecto['id_proyecto']; ?>">
                                    <button type="submit" class="button secondary">Eliminar</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

