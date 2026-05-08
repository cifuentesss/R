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

$clientes = $pdo->query('SELECT id_cliente, tipo, nombre, telefono, correo, direccion, rfc, fecha_registro FROM clientes ORDER BY nombre')->fetchAll();
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow">Clientes</span>
            <h1>Registro de clientes</h1>
            <p>Visualiza la base de clientes registrados y administra su información.</p>
        </div>
        <div>
            <a class="button primary" href="clientes_form.php">Nuevo cliente</a>
        </div>
    </div>

    <?php echo renderFlash(); ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tipo</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>RFC</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?php echo $cliente['id_cliente']; ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($cliente['tipo'])); ?></td>
                        <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['correo']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($cliente['rfc']); ?></td>
                        <td>
                            <a class="button secondary" href="clientes_form.php?id=<?php echo $cliente['id_cliente']; ?>">Editar</a>
                            <?php if (isAdmin()): ?>
                                <form method="post" action="clientes_delete.php" class="inline-form" onsubmit="return confirm('Eliminar cliente y todos sus datos relacionados?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo $cliente['id_cliente']; ?>">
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

