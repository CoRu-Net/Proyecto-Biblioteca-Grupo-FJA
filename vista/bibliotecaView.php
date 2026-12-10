<?php
if (!isset($data)) {
    header('Location: ../public/index.php');
    exit;
}
$nombre = $data['nombre'] ?? $nombre ?? 'Usuario';
$libros = $data['libros'] ?? $libros ?? [];
$estadisticas = $data['estadisticas'] ?? $estadisticas ?? ['total' => 0, 'leidos' => 0, 'pendientes' => 0, 'porcentaje' => 0];
$error = $data['error'] ?? '';
$exito = $data['exito'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBook — Mi biblioteca</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>MyBook</strong></li>
            </ul>
            <ul>
                <li>Hola, <strong><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></strong></li>
                <li>
                    <form action="index.php?accion=logout" method="POST" style="margin: 0;">
                        <button type="submit" class="secondary">Salir</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Mi biblioteca</h1>

        <?php if ($error !== ''): ?>
            <p role="alert" style="color: #c62828;">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($exito !== ''): ?>
            <p role="status" style="color: #2e7d32;">
                <?= htmlspecialchars($exito, ENT_QUOTES, 'UTF-8') ?>
            </p>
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

        <section aria-label="Estadísticas de lectura">
            <h2>Estadísticas</h2>
            <div class="grid">
                <article>
                    <small>Total</small>
                    <h3><?= (int) $estadisticas['total'] ?></h3>
                </article>
                <article>
                    <small>Leídos</small>
                    <h3><?= (int) $estadisticas['leidos'] ?></h3>
                </article>
                <article>
                    <small>Pendientes</small>
                    <h3><?= (int) $estadisticas['pendientes'] ?></h3>
                </article>
                <article>
                    <small>Progreso</small>
                    <h3><?= htmlspecialchars((string) $estadisticas['porcentaje'], ENT_QUOTES, 'UTF-8') ?>%</h3>
                </article>
            </div>
            <progress value="<?= (int) round((float) $estadisticas['porcentaje']) ?>" max="100"></progress>
        </section>

        <section>
            <h2>Mis libros</h2>
            <?php if (empty($libros)): ?>
                <p>No tienes libros en tu biblioteca todavía.</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($libros as $libro): ?>
                            <tr>
                                <td><?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= !empty($libro['leido']) ? 'Leído' : 'Pendiente' ?></strong></td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <form action="index.php?accion=cambiarEstado" method="POST" style="margin: 0;">
                                            <input type="hidden" name="id" value="<?= (int) $libro['id'] ?>">
                                            <button type="submit" class="outline">
                                                <?= !empty($libro['leido']) ? 'Marcar como pendiente' : 'Marcar como leído' ?>
                                            </button>
                                        </form>
                                        <form action="index.php?accion=eliminar" method="POST" style="margin: 0;">
                                            <input type="hidden" name="id" value="<?= (int) $libro['id'] ?>">
                                            <button type="submit" class="secondary outline">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>