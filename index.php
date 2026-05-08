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
require_once __DIR__ . '/db.php';

$countClientes = $pdo->query('SELECT COUNT(*) FROM clientes')->fetchColumn();
$countTickets = $pdo->query('SELECT COUNT(*) FROM tickets')->fetchColumn();
$countAbiertos = $pdo->query("SELECT COUNT(*) FROM tickets WHERE estado = 'abierto'")->fetchColumn();
$countProyectos = $pdo->query('SELECT COUNT(*) FROM proyectos')->fetchColumn();
$countMateriales = $pdo->query('SELECT COUNT(*) FROM materiales')->fetchColumn();

$lowStock = $pdo->query('SELECT COUNT(*) FROM materiales WHERE stock <= stock_minimo')->fetchColumn();
$recentTickets = $pdo->query('SELECT titulo, prioridad, estado FROM tickets ORDER BY fecha_apertura DESC LIMIT 5')->fetchAll();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="dashboard-welcome container">
    <div class="hero-card">
        <div>
            <span class="eyebrow">Panel de control</span>
            <h1>Gestión del taller</h1>
            <p>Monitorea clientes, tickets, proyectos e inventario desde una interfaz clara y responsiva.</p>
        </div>
        <div class="hero-actions">
            <a href="clientes.php" class="button secondary">Ver clientes</a>
            <a href="tickets.php" class="button primary">Revisar tickets</a>
        </div>
    </div>

    <div class="stat-grid">
        <article class="stat-card">
            <div class="stat-icon">👥</div>
            <div>
                <p>Clientes registrados</p>
                <h2><?php echo $countClientes; ?></h2>
            </div>
        </article>
        <article class="stat-card">
            <div class="stat-icon">📩</div>
            <div>
                <p>Tickets totales</p>
                <h2><?php echo $countTickets; ?></h2>
            </div>
        </article>
        <article class="stat-card">
            <div class="stat-icon">⚠️</div>
            <div>
                <p>Tickets abiertos</p>
                <h2><?php echo $countAbiertos; ?></h2>
            </div>
        </article>
        <article class="stat-card">
            <div class="stat-icon">🛠️</div>
            <div>
                <p>Proyectos activos</p>
                <h2><?php echo $countProyectos; ?></h2>
            </div>
        </article>
        <article class="stat-card">
            <div class="stat-icon">📦</div>
            <div>
                <p>Materiales</p>
                <h2><?php echo $countMateriales; ?></h2>
            </div>
        </article>
        <article class="stat-card">
            <div class="stat-icon">🔻</div>
            <div>
                <p>Materiales en stock bajo</p>
                <h2><?php echo $lowStock; ?></h2>
            </div>
        </article>
    </div>

    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h3>Tickets recientes</h3>
                <p>Los últimos registros de soporte.</p>
            </div>
            <a href="tickets.php" class="link">Ver todos</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentTickets as $ticket): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($ticket['titulo']); ?></td>
                            <td><?php echo ucfirst(htmlspecialchars($ticket['prioridad'])); ?></td>
                            <td><?php echo ucfirst(htmlspecialchars($ticket['estado'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

