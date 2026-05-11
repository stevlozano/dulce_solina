<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Dulces Solina</title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>SOLINA</h1>
                <p>Dulces Regionales & Artesanías</p>
            </div>
            
            <?php if (isset($_GET['registered'])): ?>
                <div style="background: #f0f0f0; color: #000; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.85rem; border: 1px solid #000;">
                    Registro exitoso. Ahora puede iniciar sesión.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div style="background: #000; color: #fff; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.85rem;">
                    Credenciales incorrectas. Intente de nuevo.
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" class="form-input" placeholder="admin@solina.com" required>
                </div>
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">Acceder</button>
            </form>
            
            <div style="margin-top: 1.5rem; font-size: 0.9rem;">
                ¿No tienes cuenta? <a href="register.php" style="color: #000; font-weight: 600; text-decoration: none;">Regístrate aquí</a>
            </div>
            
            <div style="margin-top: 2rem; opacity: 0.3; font-size: 0.75rem;">
                &copy; 2026 Dulces Regionales Doña Solina. <br> Minimalist Pure System.
            </div>
        </div>
    </div>
</body>
</html>
