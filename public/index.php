<?php
    declare (strict_types=1);
    require __DIR__ . '/../config.php';

    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    } catch (PDOException $e) {
        die("La conexión con la base de datos ha fallado. Por favor, vuelve a intentarlo");
    }
?>