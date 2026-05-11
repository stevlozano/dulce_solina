<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email) || empty($password)) {
        header("Location: register.php?error=empty");
        exit();
    }

    // Check if user exists
    $stmt = $pdo->prepare("SELECT id_usuario FROM usuario WHERE correo = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header("Location: register.php?error=exists");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO usuario (nombre_usuario, correo, contrasena, rol) VALUES (?, ?, ?, 'admin')");
        $stmt->execute([$name, $email, $hashed_password]);
        
        header("Location: index.php?registered=success");
        exit();
    } catch (PDOException $e) {
        header("Location: register.php?error=db");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>
