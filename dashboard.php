<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
require_once 'config/db.php';

// Fetch some dummy stats for the dashboard
// In a real app, these would be COUNT queries
$total_clients = 0;
$total_products = 0;
$total_orders = 0;

try {
    $total_clients = $pdo->query("SELECT COUNT(*) FROM cliente")->fetchColumn();
    $total_products = $pdo->query("SELECT COUNT(*) FROM producto_regional")->fetchColumn();
    $total_orders = $pdo->query("SELECT COUNT(*) FROM pedido")->fetchColumn();
} catch (Exception $e) {
    // Database might not be initialized yet
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Dulces Solina</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">SOLINA</div>
            <nav class="nav-links">
                <div class="nav-item">
                    <a href="dashboard.php" class="nav-link active">
                        <i class="fa-solid fa-house"></i> Dashboard
                    </a>
                </div>
                <div class="nav-item">
                    <a href="views/clientes.php" class="nav-link">
                        <i class="fa-solid fa-users"></i> Clientes
                    </a>
                </div>
                <div class="nav-item">
                    <a href="views/productos.php" class="nav-link">
                        <i class="fa-solid fa-box"></i> Productos
                    </a>
                </div>
                <div class="nav-item">
                    <a href="views/pedidos.php" class="nav-link">
                        <i class="fa-solid fa-cart-shopping"></i> Pedidos
                    </a>
                </div>
            </nav>
            <div class="sidebar-footer">
                <a href="logout.php" class="nav-link" style="color: #ff4444; opacity: 1;">
                    <i class="fa-solid fa-right-from-bracket"></i> Salir
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header style="margin-bottom: 3rem; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <h2 style="font-size: 1.8rem;">Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>
                    <p style="opacity: 0.5; font-size: 0.9rem;">Resumen general de Dulces Regionales Doña Solina.</p>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 0.8rem; font-weight: 600; opacity: 0.3;"><?php echo date('d M, Y'); ?></span>
                </div>
            </header>

            <div class="card-grid">
                <div class="card">
                    <div class="card-title">Clientes Registrados</div>
                    <div class="card-value"><?php echo $total_clients; ?></div>
                </div>
                <div class="card">
                    <div class="card-title">Productos en Inventario</div>
                    <div class="card-value"><?php echo $total_products; ?></div>
                </div>
                <div class="card">
                    <div class="card-title">Pedidos Totales</div>
                    <div class="card-value"><?php echo $total_orders; ?></div>
                </div>
            </div>

            <div class="table-container">
                <div style="padding: 1.5rem; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="font-size: 1.1rem;">Pedidos Recientes</h3>
                    <a href="views/pedidos.php" class="btn-outline btn" style="font-size: 0.75rem; padding: 0.5rem 1rem;">Ver todos</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Producto</th>
                            <th>Total</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $recent_orders = [];
                        try {
                            $query = "SELECT p.*, c.nombre as cliente_nombre, pr.nombre_producto 
                                      FROM pedido p
                                      JOIN cliente c ON p.id_cliente = c.id_cliente
                                      JOIN producto_regional pr ON p.id_producto = pr.id_producto
                                      ORDER BY p.fecha_pedido DESC LIMIT 5";
                            $recent_orders = $pdo->query($query)->fetchAll();
                        } catch (Exception $e) {}

                        if (empty($recent_orders)): 
                        ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 3rem; opacity: 0.3;">No hay pedidos registrados.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($recent_orders as $ro): ?>
                            <tr>
                                <td data-label="ID">#<?php echo $ro['id_pedido']; ?></td>
                                <td data-label="Cliente"><?php echo htmlspecialchars($ro['cliente_nombre']); ?></td>
                                <td data-label="Producto"><?php echo htmlspecialchars($ro['nombre_producto']); ?></td>
                                <td data-label="Total">S/ <?php echo number_format($ro['total'], 2); ?></td>
                                <td data-label="Estado">
                                    <span style="font-size: 0.7rem; font-weight: 600; text-transform: uppercase;">
                                        <?php echo htmlspecialchars($ro['estado_pedido']); ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <?php 
    // Fix paths for partial
    $path_prefix = "";
    include 'partials/mobile_nav.php'; 
    ?>
</body>
</html>
