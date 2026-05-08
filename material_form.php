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

$editing = false;
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$material = [
    'id_categoria' => '',
    'codigo' => '',
    'nombre' => '',
    'descripcion' => '',
    'unidad' => 'pieza',
    'stock' => '0.00',
    'stock_minimo' => '0.00',
    'precio_compra' => '0.00',
    'precio_venta' => '0.00',
];

$categorias = $pdo->query('SELECT id_categoria, nombre FROM categorias_materiales ORDER BY nombre')->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM materiales WHERE id_material = ?');
    $stmt->execute([$id]);
    $material = $stmt->fetch();
    if (!$material) {
        setFlash('error', 'Material no encontrado.');
        redirectTo('inventario.php');
    }
    $editing = true;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $error = 'Token de seguridad inválido.';
    } else {
        $id_categoria = (int) ($_POST['id_categoria'] ?? 0);
        $codigo = trim($_POST['codigo'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $unidad = $_POST['unidad'] ?? 'pieza';
        $stock = str_replace(',', '.', $_POST['stock'] ?? '0');
        $stock_minimo = str_replace(',', '.', $_POST['stock_minimo'] ?? '0');
        $precio_compra = str_replace(',', '.', $_POST['precio_compra'] ?? '0');
        $precio_venta = str_replace(',', '.', $_POST['precio_venta'] ?? '0');

        if ($id_categoria <= 0 || $nombre === '') {
            $error = 'Debe seleccionar una categoría y proporcionar un nombre de material.';
        }

        if ($error === '') {
            if ($editing) {
                $sql = 'UPDATE materiales SET id_categoria = ?, codigo = ?, nombre = ?, descripcion = ?, unidad = ?, stock = ?, stock_minimo = ?, precio_compra = ?, precio_venta = ? WHERE id_material = ?';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_categoria, $codigo, $nombre, $descripcion, $unidad, $stock, $stock_minimo, $precio_compra, $precio_venta, $id]);
                setFlash('success', 'Material actualizado correctamente.');
            } else {
                $sql = 'INSERT INTO materiales (id_categoria, codigo, nombre, descripcion, unidad, stock, stock_minimo, precio_compra, precio_venta) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_categoria, $codigo, $nombre, $descripcion, $unidad, $stock, $stock_minimo, $precio_compra, $precio_venta]);
                setFlash('success', 'Material creado correctamente.');
            }
            redirectTo('inventario.php');
        }

        $material = [
            'id_categoria' => $id_categoria,
            'codigo' => $codigo,
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'unidad' => $unidad,
            'stock' => $stock,
            'stock_minimo' => $stock_minimo,
            'precio_compra' => $precio_compra,
            'precio_venta' => $precio_venta,
        ];
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow"><?php echo $editing ? 'Editar material' : 'Nuevo material'; ?></span>
            <h1><?php echo $editing ? 'Actualizar material' : 'Agregar material'; ?></h1>
            <p><?php echo $editing ? 'Actualiza las existencias y precios del material.' : 'Registra un nuevo material para inventario.'; ?></p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="card-form form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <label>
            <span>Categoría</span>
            <select name="id_categoria" required>
                <option value="">Seleccione una categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria['id_categoria']; ?>" <?php echo selectedOption($categoria['id_categoria'], $material['id_categoria']); ?>><?php echo htmlspecialchars($categoria['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span>Código</span>
            <input type="text" name="codigo" value="<?php echo htmlspecialchars($material['codigo']); ?>">
        </label>
        <label>
            <span>Nombre</span>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($material['nombre']); ?>" required>
        </label>
        <label>
            <span>Unidad</span>
            <select name="unidad">
                <option value="metro" <?php echo selectedOption('metro', $material['unidad']); ?>>Metro</option>
                <option value="pieza" <?php echo selectedOption('pieza', $material['unidad']); ?>>Pieza</option>
                <option value="caja" <?php echo selectedOption('caja', $material['unidad']); ?>>Caja</option>
                <option value="rollo" <?php echo selectedOption('rollo', $material['unidad']); ?>>Rollo</option>
            </select>
        </label>
        <label>
            <span>Stock</span>
            <input type="number" step="0.01" name="stock" value="<?php echo htmlspecialchars($material['stock']); ?>">
        </label>
        <label>
            <span>Stock mínimo</span>
            <input type="number" step="0.01" name="stock_minimo" value="<?php echo htmlspecialchars($material['stock_minimo']); ?>">
        </label>
        <label>
            <span>Precio compra</span>
            <input type="number" step="0.01" name="precio_compra" value="<?php echo htmlspecialchars($material['precio_compra']); ?>">
        </label>
        <label>
            <span>Precio venta</span>
            <input type="number" step="0.01" name="precio_venta" value="<?php echo htmlspecialchars($material['precio_venta']); ?>">
        </label>
        <label class="full-width">
            <span>Descripción</span>
            <textarea name="descripcion"><?php echo htmlspecialchars($material['descripcion']); ?></textarea>
        </label>
        <div class="form-actions full-width">
            <a class="button secondary" href="inventario.php">Cancelar</a>
            <button type="submit" class="button primary"><?php echo $editing ? 'Guardar cambios' : 'Agregar material'; ?></button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

