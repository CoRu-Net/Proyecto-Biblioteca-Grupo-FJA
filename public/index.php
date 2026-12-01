<?php
    declare (strict_types=1);
    session_start();

    //Borrad esto cuando tengais el login listo -Alejandro
    $_SESSION['usuario_id'] = 1;


    use Modelo\LibroModel;
    use Modelo\UsuarioModel;
  
    require __DIR__ . '/../config.php';
    require_once __DIR__ . '/../modelo/UsuarioModel.php';
    require_once __DIR__ . '/../modelo/LibroModel.php';
    require_once __DIR__ . '/../controlador/BibliotecaController.php';

    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    } catch (PDOException $e) {
        die("La conexión con la base de datos ha fallado. Por favor, vuelve a intentarlo");
    }

    $libro = new LibroModel($pdo);
    $usuario = new UsuarioModel($pdo);
    $bibliotecaController = new BibliotecaController($libro);

    $accion= $_GET['accion'] ?? 'biblioteca';

    switch($accion){
        case 'anadir':
            $bibliotecaController->añadirLibro();
            break;
        case 'biblioteca':
            default:
            $bibliotecaController->verBiblioteca();
            break;
    }
    


?>