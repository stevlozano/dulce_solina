<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $apellido = $_POST['apellido'] ?? '';
    $dni = $_POST['dni'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $correo = $_POST['correo'] ?? '';

    try {
        $stmt = $pdo->prepare("INSERT INTO cliente (nombre, apellido, dni, telefono, direccion, correo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellido, $dni, $telefono, $direccion, $correo]);
        header("Location: ../views/clientes.php?success=added");
        exit();
    } catch (Exception $e) {
        header("Location: ../views/clientes.php?error=failed");
        exit();
    }
}
