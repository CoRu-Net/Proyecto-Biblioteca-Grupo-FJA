<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBook — Mi biblioteca</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <main class="container">
        <h1>Mi biblioteca</h1>

        <?php if (!empty($_SESSION['error'])): ?>
            <p role="alert" style="color: #c62828;">
                <?= htmlspecialchars($_SESSION['error'], ENT_QUOTES, 'UTF-8') ?>
            </p>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <form action="index.php?accion=anadir" method="POST">
            <label for="titulo">Añadir libro</label>
            <fieldset role="group">
                <input
                    type="text"
                    id="titulo"
                    name="titulo"
                    maxlength="150"
                    required
                    pattern=".*\S.*"
                    title="El título no puede estar vacío ni superar los 150 caracteres."
                    placeholder="Título del libro (máx. 150 caracteres)"
                >
                <button type="submit">Añadir</button>
            </fieldset>
        </form>

        <section>
            <h2>Mis libros</h2>
            <?php if (empty($libros)): ?>
                <p>No tienes libros en tu biblioteca todavía.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($libros as $libro): ?>
                        <li>
                            <?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?>
                            — <strong><?= $libro['leido'] ? 'Leído' : 'Pendiente' ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>