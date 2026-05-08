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
$cliente = [
    'tipo' => 'empresa',
    'nombre' => '',
    'telefono' => '',
    'correo' => '',
    'direccion' => '',
    'rfc' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id_cliente = ?');
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();
    if (!$cliente) {
        setFlash('error', 'Cliente no encontrado.');
        redirectTo('clientes.php');
    }
    $editing = true;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $error = 'Token de seguridad inválido.';
    } else {
        $tipo = trim($_POST['tipo'] ?? 'empresa');
        $nombre = trim($_POST['nombre'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $rfc = trim($_POST['rfc'] ?? '');

        if ($nombre === '') {
            $error = 'El nombre del cliente es obligatorio.';
        }

        if ($error === '') {
            if ($editing) {
                $sql = 'UPDATE clientes SET tipo = ?, nombre = ?, telefono = ?, correo = ?, direccion = ?, rfc = ? WHERE id_cliente = ?';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$tipo, $nombre, $telefono, $correo, $direccion, $rfc, $id]);
                setFlash('success', 'Cliente actualizado correctamente.');
            } else {
                $sql = 'INSERT INTO clientes (tipo, nombre, telefono, correo, direccion, rfc) VALUES (?, ?, ?, ?, ?, ?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$tipo, $nombre, $telefono, $correo, $direccion, $rfc]);
                setFlash('success', 'Cliente creado correctamente.');
            }
            redirectTo('clientes.php');
        }

        $cliente = [
            'tipo' => $tipo,
            'nombre' => $nombre,
            'telefono' => $telefono,
            'correo' => $correo,
            'direccion' => $direccion,
            'rfc' => $rfc,
        ];
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow"><?php echo $editing ? 'Editar cliente' : 'Nuevo cliente'; ?></span>
            <h1><?php echo $editing ? 'Actualizar cliente' : 'Registrar cliente'; ?></h1>
            <p><?php echo $editing ? 'Modifica la información del cliente existente.' : 'Captura los datos del nuevo cliente.'; ?></p>
        </div>
    </div>

    <?php if ($error): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" class="card-form form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
        <label>
            <span>Tipo</span>
            <select name="tipo">
                <option value="empresa" <?php echo selectedOption('empresa', $cliente['tipo']); ?>>Empresa</option>
                <option value="particular" <?php echo selectedOption('particular', $cliente['tipo']); ?>>Particular</option>
            </select>
        </label>
        <label>
            <span>Nombre</span>
            <input type="text" name="nombre" value="<?php echo htmlspecialchars($cliente['nombre']); ?>" required>
        </label>
        <label>
            <span>Teléfono</span>
            <input type="text" name="telefono" value="<?php echo htmlspecialchars($cliente['telefono']); ?>">
        </label>
        <label>
            <span>Correo</span>
            <input type="email" name="correo" value="<?php echo htmlspecialchars($cliente['correo']); ?>">
        </label>
        <label class="full-width">
            <span>Dirección</span>
            <textarea name="direccion"><?php echo htmlspecialchars($cliente['direccion']); ?></textarea>
        </label>
        <label>
            <span>RFC</span>
            <input type="text" name="rfc" value="<?php echo htmlspecialchars($cliente['rfc']); ?>">
        </label>
        <div class="form-actions full-width">
            <a class="button secondary" href="clientes.php">Cancelar</a>
            <button type="submit" class="button primary"><?php echo $editing ? 'Guardar cambios' : 'Crear cliente'; ?></button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

