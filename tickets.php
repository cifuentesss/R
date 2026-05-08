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

$sql = 'SELECT t.id_ticket, t.titulo, t.prioridad, t.estado, t.categoria, c.nombre AS cliente, u.nombre AS creador, t.fecha_apertura
        FROM tickets t
        LEFT JOIN clientes c ON c.id_cliente = t.id_cliente
        LEFT JOIN usuarios u ON u.id_usuario = t.id_usuario_crea
        ORDER BY t.fecha_apertura DESC';
$tickets = $pdo->query($sql)->fetchAll();
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow">Tickets</span>
            <h1>Seguimiento de incidencias</h1>
            <p>Administra y revisa los tickets de soporte abiertos y procesados.</p>
        </div>
        <div>
            <a class="button primary" href="tickets_form.php">Nuevo ticket</a>
        </div>
    </div>
    <?php echo renderFlash(); ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Título</th>
                    <th>Cliente</th>
                    <th>Creador</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><?php echo $ticket['id_ticket']; ?></td>
                        <td><?php echo htmlspecialchars($ticket['titulo']); ?></td>
                        <td><?php echo htmlspecialchars($ticket['cliente']); ?></td>
                        <td><?php echo htmlspecialchars($ticket['creador']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($ticket['prioridad'])); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($ticket['estado'])); ?></td>
                        <td>
                            <a class="button secondary" href="tickets_form.php?id=<?php echo $ticket['id_ticket']; ?>">Editar</a>
                            <?php if (isAdmin()): ?>
                                <form method="post" action="tickets_delete.php" class="inline-form" onsubmit="return confirm('Eliminar este ticket?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo $ticket['id_ticket']; ?>">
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

