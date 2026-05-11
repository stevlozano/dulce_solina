<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_producto = $_POST['nombre_producto'] ?? '';
    $categoria = $_POST['categoria'] ?? '';
    $region_origin = $_POST['region_origin'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $stock = $_POST['stock'] ?? 0;

    try {
        $stmt = $pdo->prepare("INSERT INTO producto_regional (nombre_producto, categoria, region_origin, precio, stock) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre_producto, $categoria, $region_origin, $precio, $stock]);
        header("Location: ../views/productos.php?success=added");
        exit();
    } catch (Exception $e) {
        header("Location: ../views/productos.php?error=failed");
        exit();
    }
}
