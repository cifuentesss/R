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

$sql = 'SELECT m.id_material, m.codigo, m.nombre, m.unidad, m.stock, m.stock_minimo, m.precio_compra, m.precio_venta, cm.nombre AS categoria
        FROM materiales m
        LEFT JOIN categorias_materiales cm ON cm.id_categoria = m.id_categoria
        ORDER BY cm.nombre, m.nombre';
$materiales = $pdo->query($sql)->fetchAll();
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow">Inventario</span>
            <h1>Control de materiales</h1>
            <p>Consulta existencias actuales y detecta materiales con stock bajo.</p>
        </div>
        <div>
            <a class="button primary" href="material_form.php">Agregar material</a>
        </div>
    </div>
    <?php echo renderFlash(); ?>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Categoría</th>
                    <th>Nombre</th>
                    <th>Unidad</th>
                    <th>Stock</th>
                    <th>Stock mínimo</th>
                    <th>Compra</th>
                    <th>Venta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($materiales as $material): ?>
                    <tr class="<?php echo $material['stock'] <= $material['stock_minimo'] ? 'low-stock' : ''; ?>">
                        <td><?php echo $material['id_material']; ?></td>
                        <td><?php echo htmlspecialchars($material['categoria']); ?></td>
                        <td><?php echo htmlspecialchars($material['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($material['unidad']); ?></td>
                        <td><?php echo number_format($material['stock'], 2); ?></td>
                        <td><?php echo number_format($material['stock_minimo'], 2); ?></td>
                        <td>$<?php echo number_format($material['precio_compra'], 2); ?></td>
                        <td>$<?php echo number_format($material['precio_venta'], 2); ?></td>
                        <td>
                            <a class="button secondary" href="material_form.php?id=<?php echo $material['id_material']; ?>">Editar</a>
                            <?php if (isAdmin()): ?>
                                <form method="post" action="material_delete.php" class="inline-form" onsubmit="return confirm('Eliminar este material?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo $material['id_material']; ?>">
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

