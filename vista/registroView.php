<?php
if (!isset($data)) {
    header('Location: ../public/index.php');
    exit;
}
$errores = $data['errores'] ?? $errores ?? [];
$nombre = $data['nombre'] ?? $nombre ?? '';
$email = $data['email'] ?? $email ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuarios</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h1>Registro de usuarios</h1>

        <?php if (!empty($errores)): ?>
            <ul role="alert" style="color: #c62828;">
                <?php foreach ($errores as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form action="index.php?accion=registro" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>" maxlength="100" pattern=".*\S.*" title="El nombre no puede estar vacío ni superar los 100 caracteres." required>

            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" maxlength="150" required>

            <label for="password">Contraseña:</label>
            <input type="password" id="password" name="password" minlength="8" required>

            <label for="password_confirm">Confirmar contraseña:</label>
            <input type="password" id="password_confirm" name="password_confirm" minlength="8" required>

            <button type="submit">Registrarse</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="index.php?accion=login">Inicia sesión</a></p>
    </main>
</body>
</html>