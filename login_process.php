<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        header("Location: index.php?error=empty");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE correo = ? AND estado = 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['contrasena'])) {
        $_SESSION['user_id'] = $user['id_usuario'];
        $_SESSION['user_name'] = $user['nombre_usuario'];
        $_SESSION['user_role'] = $user['rol'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        header("Location: index.php?error=invalid");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>
