<?php
    declare (strict_types=1);
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    session_start();

    use Modelo\LibroModel;
    use Modelo\UsuarioModel;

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

    $accionesPrivadas = ['biblioteca', 'anadir', 'cambiarEstado', 'eliminar'];
    $sesionValida = isset($_SESSION['usuario_id'])
    && filter_var($_SESSION['usuario_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false;

    if (in_array($accion, $accionesPrivadas, true) && !$sesionValida) {
        header('Location: index.php?accion=login');
        exit;
    }
    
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