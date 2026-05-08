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

$proyecto = [
    'id_cliente' => '',
    'nombre' => '',
    'tipo' => 'camaras',
    'descripcion' => '',
    'direccion' => '',
    'fecha_inicio' => '',
    'fecha_fin' => '',
    'estado' => 'planeacion',
    'costo_total' => '0.00',
];

$clientes = $pdo->query('SELECT id_cliente, nombre FROM clientes ORDER BY nombre')->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM proyectos WHERE id_proyecto = ?');
    $stmt->execute([$id]);
    $proyecto = $stmt->fetch();
    if (!$proyecto) {
        setFlash('error', 'Proyecto no encontrado.');
        redirectTo('proyectos.php');
    }
    $editing = true;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $error = 'Token de seguridad inválido.';
    } else {
        $id_cliente = (int) ($_POST['id_cliente'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $tipo = $_POST['tipo'] ?? 'camaras';
        $descripcion = trim($_POST['descripcion'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $fecha_inicio = $_POST['fecha_inicio'] ?? null;
        $fecha_fin = $_POST['fecha_fin'] ?? null;
        $estado = $_POST['estado'] ?? 'planeacion';
        $costo_total = isset($_POST['costo_total']) ? str_replace(',', '.', $_POST['costo_total']) : '0';

        if ($id_cliente <= 0 || $nombre === '') {
            $error = 'Debe seleccionar un cliente y proporcionar un nombre de proyecto.';
        }

        if ($error === '') {
            if ($editing) {
                $sql = 'UPDATE proyectos SET id_cliente = ?, nombre = ?, tipo = ?, descripcion = ?, direccion = ?, fecha_inicio = ?, fecha_fin = ?, estado = ?, costo_total = ? WHERE id_proyecto = ?';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_cliente, $nombre, $tipo, $descripcion, $direccion, $fecha_inicio, $fecha_fin, $estado, $costo_total, $id]);
                setFlash('success', 'Proyecto actualizado correctamente.');
            } else {
                $sql = 'INSERT INTO proyectos (id_cliente, nombre, tipo, descripcion, direccion, fecha_inicio, fecha_fin, estado, costo_total) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_cliente, $nombre, $tipo, $descripcion, $direccion, $fecha_inicio, $fecha_fin, $estado, $costo_total]);
                setFlash('success', 'Proyecto creado correctamente.');
            }
            redirectTo('proyectos.php');
        }

        $proyecto = [
            'id_cliente' => $id_cliente,
            'nombre' => $nombre,
            'tipo' => $tipo,
            'descripcion' => $descripcion,
            'direccion' => $direccion,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
            'estado' => $estado,
            'costo_total' => $costo_total,
        ];
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow"><?php echo $editing ? 'Editar proyecto' : 'Nuevo proyecto'; ?></span>
            <h1><?php echo $editing ? 'Actualizar proyecto' : 'Registrar proyecto'; ?></h1>
            <p><?php echo $editing ? 'Modifica la información del proyecto.' : 'Captura un nuevo proyecto para el cliente.'; ?></p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="card-form form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <label>
            <span>Cliente</span>
            <select name="id_cliente" required>
                <option value="">Seleccione un cliente</option>
                <?php foreach ($clientes as $clienteItem): ?>
                    <option value="<?php echo $clienteItem['id_cliente']; ?>" <?php echo selectedOption($clienteItem['id_cliente'], $proyecto['id_cliente']); ?>><?php echo htmlspecialchars($clienteItem['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span>Nombre</span>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($proyecto['nombre']); ?>" required>
        </label>
        <label>
            <span>Tipo</span>
            <select name="tipo">
                <option value="camaras" <?php echo selectedOption('camaras', $proyecto['tipo']); ?>>Cámaras</option>
                <option value="redes" <?php echo selectedOption('redes', $proyecto['tipo']); ?>>Redes</option>
                <option value="mixto" <?php echo selectedOption('mixto', $proyecto['tipo']); ?>>Mixto</option>
            </select>
        </label>
        <label>
            <span>Estado</span>
            <select name="estado">
                <option value="planeacion" <?php echo selectedOption('planeacion', $proyecto['estado']); ?>>Planeación</option>
                <option value="ejecucion" <?php echo selectedOption('ejecucion', $proyecto['estado']); ?>>Ejecución</option>
                <option value="pausado" <?php echo selectedOption('pausado', $proyecto['estado']); ?>>Pausado</option>
                <option value="finalizado" <?php echo selectedOption('finalizado', $proyecto['estado']); ?>>Finalizado</option>
            </select>
        </label>
        <label>
            <span>Costo total</span>
            <input type="number" step="0.01" name="costo_total" value="<?php echo htmlspecialchars($proyecto['costo_total']); ?>">
        </label>
        <label class="full-width">
            <span>Dirección</span>
            <textarea name="direccion"><?php echo htmlspecialchars($proyecto['direccion']); ?></textarea>
        </label>
        <label class="full-width">
            <span>Descripción</span>
            <textarea name="descripcion"><?php echo htmlspecialchars($proyecto['descripcion']); ?></textarea>
        </label>
        <label>
            <span>Fecha inicio</span>
            <input type="date" name="fecha_inicio" value="<?php echo htmlspecialchars($proyecto['fecha_inicio']); ?>">
        </label>
        <label>
            <span>Fecha fin</span>
            <input type="date" name="fecha_fin" value="<?php echo htmlspecialchars($proyecto['fecha_fin']); ?>">
        </label>
        <div class="form-actions full-width">
            <a class="button secondary" href="proyectos.php">Cancelar</a>
            <button type="submit" class="button primary"><?php echo $editing ? 'Guardar cambios' : 'Crear proyecto'; ?></button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

