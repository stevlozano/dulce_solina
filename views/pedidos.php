<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/db.php';

$pedidos = [];
try {
    $query = "SELECT p.*, c.nombre as cliente_nombre, c.apellido as cliente_apellido, pr.nombre_producto 
              FROM pedido p
              JOIN cliente c ON p.id_cliente = c.id_cliente
              JOIN producto_regional pr ON p.id_producto = pr.id_producto
              ORDER BY p.fecha_pedido DESC";
    $stmt = $pdo->query($query);
    $pedidos = $stmt->fetchAll();
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos | Dulces Solina</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">SOLINA</div>
            <nav class="nav-links">
                <div class="nav-item">
                    <a href="../dashboard.php" class="nav-link">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="clientes.php" class="nav-link">
                        <i class="fa-solid fa-users"></i> Clientes
                    </a>
                </div>
                <div class="nav-item">
                    <a href="productos.php" class="nav-link">
                        <i class="fa-solid fa-box"></i> Productos
                    </a>
                </div>
                <div class="nav-item">
                    <a href="pedidos.php" class="nav-link active">
                        <i class="fa-solid fa-cart-shopping"></i> Pedidos
                    </a>
                </div>
            </nav>
            <div class="sidebar-footer">
                <a href="../logout.php" class="nav-link" style="color: #ff4444; opacity: 1;">
                    <i class="fa-solid fa-right-from-bracket"></i> Salir
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 1.8rem;">Pedidos de Clientes</h2>
                    <p style="opacity: 0.5; font-size: 0.9rem;">Seguimiento de compras y estados de entrega.</p>
                </div>
                <button class="btn">+ Nuevo Pedido</button>
            </header>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Cant.</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pedidos)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem; opacity: 0.3;">No hay pedidos registrados.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($pedidos as $p): ?>
                            <tr>
                                <td data-label="Fecha"><?php echo date('d/m/Y', strtotime($p['fecha_pedido'])); ?></td>
                                <td data-label="Cliente"><strong><?php echo htmlspecialchars($p['cliente_nombre'] . ' ' . $p['cliente_apellido']); ?></strong></td>
                                <td data-label="Producto"><?php echo htmlspecialchars($p['nombre_producto']); ?></td>
                                <td data-label="Cantidad"><?php echo $p['cantidad']; ?></td>
                                <td data-label="Total">S/ <?php echo number_format($p['total'], 2); ?></td>
                                <td data-label="Estado">
                                    <span style="padding: 0.2rem 0.5rem; background: #000; color: #fff; border-radius: 4px; font-size: 0.7rem; text-transform: uppercase;">
                                        <?php echo htmlspecialchars($p['estado_pedido']); ?>
                                    </span>
                                </td>
                                <td data-label="Acciones">
                                    <button class="btn-outline btn" style="padding: 0.3rem 0.6rem; font-size: 0.7rem;">Gestionar</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal para agregar pedido -->
    <div id="modal-add-order" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nuevo Pedido</h3>
                <span class="modal-close" onclick="closeModal('modal-add-order')">&times;</span>
            </div>
            <form action="../controllers/add_order.php" method="POST">
                <div class="form-group">
                    <label for="id_cliente">Cliente</label>
                    <select id="id_cliente" name="id_cliente" class="form-input" required>
                        <?php
                        $clientes = [];
                        try {
                            $stmt = $pdo->query("SELECT id_cliente, nombre, apellido FROM cliente ORDER BY nombre ASC");
                            $clientes = $stmt->fetchAll();
                            foreach ($clientes as $c) {
                                echo '<option value="' . $c['id_cliente'] . '">' . htmlspecialchars($c['nombre'] . ' ' . $c['apellido']) . '</option>';
                            }
                        } catch (Exception $e) {}
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_producto">Producto</label>
                    <select id="id_producto" name="id_producto" class="form-input" required>
                        <?php
                        $productos = [];
                        try {
                            $stmt = $pdo->query("SELECT id_producto, nombre_producto FROM producto_regional ORDER BY nombre_producto ASC");
                            $productos = $stmt->fetchAll();
                            foreach ($productos as $p) {
                                echo '<option value="' . $p['id_producto'] . '">' . htmlspecialchars($p['nombre_producto']) . '</option>';
                            }
                        } catch (Exception $e) {}
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cantidad">Cantidad</label>
                    <input type="number" id="cantidad" name="cantidad" class="form-input" min="1" required>
                </div>
                <div class="form-group">
                    <label for="total">Total (S/)</label>
                    <input type="number" id="total" name="total" step="0.01" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="estado_pedido">Estado</label>
                    <select id="estado_pedido" name="estado_pedido" class="form-input" required>
                        <option value="pendiente">Pendiente</option>
                        <option value="procesando">Procesando</option>
                        <option value="completado">Completado</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Guardar Pedido</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }
        document.querySelector('.btn').onclick = function() {
            openModal('modal-add-order');
        }
    </script>

    <?php include '../partials/mobile_nav.php'; ?>
</body>
</html>
