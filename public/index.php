<?php
    declare (strict_types=1);
    session_start();

    //Borrad esto cuando tengais el login listo -Alejandro
    $_SESSION['usuario_id'] = 1;


    use Modelo\LibroModel;
    use Modelo\UsuarioModel;
    
    if(session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    require __DIR__ . '/../config.php';
    require_once __DIR__ . '/../modelo/UsuarioModel.php';
    require_once __DIR__ . '/../modelo/LibroModel.php';
    require_once __DIR__ . '/../controlador/UsuarioController.php';
    require_once __DIR__ . '/../controlador/BibliotecaController.php';

    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    } catch (PDOException $e) {
        die("La conexión con la base de datos ha fallado. Por favor, vuelve a intentarlo");
    }

    $libroModel = new LibroModel($pdo);
    $bibliotecaController = new BibliotecaController($libroModel);
    $usuarioModel = new UsuarioModel($pdo);
    $usuarioController = new UsuarioController($usuarioModel);
 
    if (isset($_SESSION['usuario_id'])) {
        $paginaPorDefecto = 'biblioteca';
    } else {
        $paginaPorDefecto = 'login';
    }

    $accion = $_GET['accion'] ?? $paginaPorDefecto;
    $data = [];

    switch ($accion) {
        case 'registro':
            $data = $usuarioController->registro();
            break;
        case 'logout':
            $usuarioController->logout();
            break;
        case 'biblioteca':
            $data = $bibliotecaController->verBiblioteca();
            break;
        case 'anadir':
            $bibliotecaController->añadirLibro();
            break;
        case 'cambiarEstado':
            $bibliotecaController->cambiarEstado();
            break;
        case 'eliminar':
            $bibliotecaController->eliminarLibro();
            break;
        default:                                    
            $data = $usuarioController->login();
    }

    require __DIR__ . '/../vista/' . $data['vista'] . '.php';
?>