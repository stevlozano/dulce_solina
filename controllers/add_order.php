<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cliente = $_POST['id_cliente'] ?? '';
    $id_producto = $_POST['id_producto'] ?? '';
    $cantidad = $_POST['cantidad'] ?? 1;
    $total = $_POST['total'] ?? 0;
    $estado_pedido = $_POST['estado_pedido'] ?? 'pendiente';

    try {
        $stmt = $pdo->prepare("INSERT INTO pedido (id_cliente, id_producto, cantidad, total, estado_pedido) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$id_cliente, $id_producto, $cantidad, $total, $estado_pedido]);
        header("Location: ../views/pedidos.php?success=added");
        exit();
    } catch (Exception $e) {
        header("Location: ../views/pedidos.php?error=failed");
        exit();
    }
}
