<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/db.php';

$clients = [];
try {
    $stmt = $pdo->query("SELECT * FROM cliente ORDER BY created_at DESC");
    $clients = $stmt->fetchAll();
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | Dulces Solina</title>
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
                    <a href="clientes.php" class="nav-link active">
                        <i class="fa-solid fa-users"></i> Clientes
                    </a>
                </div>
                <div class="nav-item">
                    <a href="productos.php" class="nav-link">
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
                    <h2 style="font-size: 1.8rem;">Clientes</h2>
                    <p style="opacity: 0.5; font-size: 0.9rem;">Registro ordenado de clientes y contactos.</p>
                </div>
                <button class="btn">+ Nuevo Cliente</button>
            </header>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre Completo</th>
                            <th>DNI</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($clients)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 3rem; opacity: 0.3;">No hay clientes registrados.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($clients as $c): ?>
                            <tr>
                                <td data-label="Nombre"><strong><?php echo htmlspecialchars($c['nombre'] . ' ' . $c['apellido']); ?></strong></td>
                                <td data-label="DNI"><?php echo htmlspecialchars($c['dni']); ?></td>
                                <td data-label="Teléfono"><?php echo htmlspecialchars($c['telefono']); ?></td>
                                <td data-label="Dirección"><?php echo htmlspecialchars($c['direccion']); ?></td>
                                <td data-label="Correo"><?php echo htmlspecialchars($c['correo']); ?></td>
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

    <!-- Modal para agregar cliente -->
    <div id="modal-add-client" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Nuevo Cliente</h3>
                <span class="modal-close" onclick="closeModal('modal-add-client')">&times;</span>
            </div>
            <form action="../controllers/add_client.php" method="POST">
                <div class="form-group">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="dni">DNI</label>
                    <input type="text" id="dni" name="dni" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="text" id="telefono" name="telefono" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="direccion">Dirección</label>
                    <input type="text" id="direccion" name="direccion" class="form-input" required>
                </div>
                <div class="form-group">
                    <label for="correo">Correo</label>
                    <input type="email" id="correo" name="correo" class="form-input" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Guardar Cliente</button>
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
            openModal('modal-add-client');
        }
    </script>

    <?php include '../partials/mobile_nav.php'; ?>
</body>
</html>
