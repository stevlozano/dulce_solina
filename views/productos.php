<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/db.php';

$products = [];
try {
    $stmt = $pdo->query("SELECT * FROM producto_regional ORDER BY created_at DESC");
    $products = $stmt->fetchAll();
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos | Dulces Solina</title>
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
                    <a href="productos.php" class="nav-link active">
                        <i class="fa-solid fa-box"></i> Productos
                    </a>
                </div>
                <div class="nav-item">
                    <a href="pedidos.php" class="nav-link">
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
                    <h2 style="font-size: 1.8rem;">Productos Regionales</h2>
                    <p style="opacity: 0.5; font-size: 0.9rem;">Gestión de inventario de dulces y artesanías.</p>
                </div>
                <button class="btn">+ Nuevo Producto</button>
            </header>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Región</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 3rem; opacity: 0.3;">No hay productos registrados.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                            <tr>
                                <td data-label="Nombre"><strong><?php echo htmlspecialchars($p['nombre_producto']); ?></strong></td>
                                <td data-label="Categoría"><?php echo htmlspecialchars($p['categoria']); ?></td>
                                <td data-label="Región"><?php echo htmlspecialchars($p['region_origin']); ?></td>
                                <td data-label="Precio">S/ <?php echo number_format($p['precio'], 2); ?></td>
                                <td data-label="Stock"><?php echo $p['stock']; ?></td>
                                <td data-label="Acciones">
                                    <button class="btn-outline btn" style="padding: 0.3rem 0.6rem; font-size: 0.7rem;">Editar</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Modal para agregar producto -->
    <div id="modal-add-product" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nuevo Producto</h3>
                <span class="modal-close" onclick="closeModal('modal-add-product')">&times;</span>
            </div>
            <form action="../controllers/add_product.php" method="POST">
                <div class="form-group">
                    <label for="nombre_producto">Nombre del Producto</label>
                    <input type="text" id="nombre_producto" name="nombre_producto" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="categoria">Categoría</label>
                    <input type="text" id="categoria" name="categoria" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="region_origin">Región de Origen</label>
                    <input type="text" id="region_origin" name="region_origin" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="precio">Precio (S/)</label>
                    <input type="number" id="precio" name="precio" step="0.01" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" name="stock" class="form-input" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Guardar Producto</button>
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
            openModal('modal-add-product');
        }
    </script>

    <?php include '../partials/mobile_nav.php'; ?>
</body>
</html>
