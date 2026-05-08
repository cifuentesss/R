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

$ticket = [
    'id_cliente' => '',
    'titulo' => '',
    'descripcion' => '',
    'prioridad' => 'media',
    'categoria' => 'soporte',
    'estado' => 'abierto',
];

$clientes = $pdo->query('SELECT id_cliente, nombre FROM clientes ORDER BY nombre')->fetchAll();

if ($id > 0) {
    $stmt = $pdo->prepare('SELECT * FROM tickets WHERE id_ticket = ?');
    $stmt->execute([$id]);
    $ticket = $stmt->fetch();
    if (!$ticket) {
        setFlash('error', 'Ticket no encontrado.');
        redirectTo('tickets.php');
    }
    $editing = true;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCsrf()) {
        $error = 'Token de seguridad inválido.';
    } else {
        $id_cliente = (int) ($_POST['id_cliente'] ?? 0);
        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $prioridad = $_POST['prioridad'] ?? 'media';
        $categoria = $_POST['categoria'] ?? 'soporte';
        $estado = $_POST['estado'] ?? 'abierto';

        if ($id_cliente <= 0 || $titulo === '') {
            $error = 'Debe seleccionar un cliente y proporcionar un título.';
        }

        if ($error === '') {
            if ($editing) {
                $sql = 'UPDATE tickets SET id_cliente = ?, titulo = ?, descripcion = ?, prioridad = ?, categoria = ?, estado = ? WHERE id_ticket = ?';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_cliente, $titulo, $descripcion, $prioridad, $categoria, $estado, $id]);
                setFlash('success', 'Ticket actualizado correctamente.');
            } else {
                $sql = 'INSERT INTO tickets (id_cliente, id_usuario_crea, titulo, descripcion, prioridad, categoria, estado) VALUES (?, ?, ?, ?, ?, ?, ?)';
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$id_cliente, $_SESSION['user']['id_usuario'], $titulo, $descripcion, $prioridad, $categoria, $estado]);
                setFlash('success', 'Ticket creado correctamente.');
            }
            redirectTo('tickets.php');
        }

        $ticket = [
            'id_cliente' => $id_cliente,
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'prioridad' => $prioridad,
            'categoria' => $categoria,
            'estado' => $estado,
        ];
    }
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>
<section class="container page-section">
    <div class="section-header">
        <div>
            <span class="eyebrow"><?php echo $editing ? 'Editar ticket' : 'Nuevo ticket'; ?></span>
            <h1><?php echo $editing ? 'Actualizar ticket' : 'Crear ticket'; ?></h1>
            <p><?php echo $editing ? 'Modifica la información del ticket de soporte.' : 'Registra una nueva incidencia o solicitud.'; ?></p>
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
                    <option value="<?php echo $clienteItem['id_cliente']; ?>" <?php echo selectedOption($clienteItem['id_cliente'], $ticket['id_cliente']); ?>><?php echo htmlspecialchars($clienteItem['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            <span>Título</span>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($ticket['titulo']); ?>" required>
        </label>
        <label class="full-width">
            <span>Descripción</span>
            <textarea name="descripcion"><?php echo htmlspecialchars($ticket['descripcion']); ?></textarea>
        </label>
        <label>
            <span>Prioridad</span>
            <select name="prioridad">
                <option value="baja" <?php echo selectedOption('baja', $ticket['prioridad']); ?>>Baja</option>
                <option value="media" <?php echo selectedOption('media', $ticket['prioridad']); ?>>Media</option>
                <option value="alta" <?php echo selectedOption('alta', $ticket['prioridad']); ?>>Alta</option>
                <option value="urgente" <?php echo selectedOption('urgente', $ticket['prioridad']); ?>>Urgente</option>
            </select>
        </label>
        <label>
            <span>Categoría</span>
            <select name="categoria">
                <option value="soporte" <?php echo selectedOption('soporte', $ticket['categoria']); ?>>Soporte</option>
                <option value="redes" <?php echo selectedOption('redes', $ticket['categoria']); ?>>Redes</option>
                <option value="camaras" <?php echo selectedOption('camaras', $ticket['categoria']); ?>>Cámaras</option>
                <option value="mantenimiento" <?php echo selectedOption('mantenimiento', $ticket['categoria']); ?>>Mantenimiento</option>
                <option value="garantia" <?php echo selectedOption('garantia', $ticket['categoria']); ?>>Garantía</option>
            </select>
        </label>
        <label>
            <span>Estado</span>
            <select name="estado">
                <option value="abierto" <?php echo selectedOption('abierto', $ticket['estado']); ?>>Abierto</option>
                <option value="proceso" <?php echo selectedOption('proceso', $ticket['estado']); ?>>En proceso</option>
                <option value="espera" <?php echo selectedOption('espera', $ticket['estado']); ?>>En espera</option>
                <option value="cerrado" <?php echo selectedOption('cerrado', $ticket['estado']); ?>>Cerrado</option>
            </select>
        </label>
        <div class="form-actions full-width">
            <a class="button secondary" href="tickets.php">Cancelar</a>
            <button type="submit" class="button primary"><?php echo $editing ? 'Guardar cambios' : 'Crear ticket'; ?></button>
        </div>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

