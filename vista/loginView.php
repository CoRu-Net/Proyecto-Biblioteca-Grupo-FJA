<?php
if (!isset($data)) {
    header('Location: ../public/index.php');
    exit;
}
$error = $data['error'] ?? $error ?? '';
$exito = $data['exito'] ?? $exito ?? '';
$email = $data['email'] ?? $email ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBook — Iniciar sesión</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h1>Iniciar sesión</h1>
        <p>Accede a tus libros personales.</p>

        <?php if ($exito !== ''): ?>
            <p role="status" style="color: #2e7d32;">
                <?= htmlspecialchars($exito, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <p role="alert" style="color: #c62828;">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form action="index.php?accion=login" method="POST">
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" maxlength="150" placeholder="nombre@ejemplo.com" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" placeholder="Introduce tu contraseña" required>

            <button type="submit">Entrar</button>
        </form>

        <p>¿No tienes cuenta? <a href="index.php?accion=registro">Regístrate aquí</a></p>
    </main>
</body>
</html>
