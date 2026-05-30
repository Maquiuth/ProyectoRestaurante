<?php
session_start();

if (isset($_SESSION['admin_logueado']) && $_SESSION['admin_logueado'] === true) {
    header('Location: /TrabajoProfe/admin/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($usuario === 'admin' && $password === '1234') {
        $_SESSION['admin_logueado'] = true;
        header('Location: /TrabajoProfe/admin/index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Foodie</title>
    <link rel="stylesheet" href="/TrabajoProfe/assets/css/app.css">
</head>
<body>
    <section class="admin-container-admin">
        <main class="admin-card">
            <h1>🍴 Foodie</h1>
            <h2>Administrador</h2>

            <?php if ($error): ?>
                <p style="padding:12px; background:#f8d7da; color:#721c24; border-radius:6px;">
                    <?= $error ?>
                </p>
            <?php endif; ?>

            <form class="admin-form" method="POST">
                <label for="usuario">Usuario</label>
                <input type="text" id="usuario" name="usuario" required>

                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>

                <input type="submit" value="Ingresar" class="admin-btn btn-crear">
            </form>
        </main>
    </section>
</body>
</html>