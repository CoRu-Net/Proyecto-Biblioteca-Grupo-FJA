<?php
    declare (strict_types=1);

    use Modelo\LibroModel;
    use Modelo\UsuarioModel;
  
    require __DIR__ . '/../config.php';
    require_once __DIR__ . '/../modelo/UsuarioModel.php';
    require_once __DIR__ . '/../modelo/LibroModel.php';

    try {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
    } catch (PDOException $e) {
        die("La conexión con la base de datos ha fallado. Por favor, vuelve a intentarlo");
    }

    $libro = new LibroModel($pdo);
    $usuario = new UsuarioModel($pdo);

   // $usuario->agregarUsuario("usuario", "usuario@usuario.com", "usuario" );
    // $usuario->obtenerPorEmail("usuario@usuario.com");
    
    //$libro->agregarLibro(1, "nombreLibro");
    //$libro->obtenerLibros(1);
 
    


?>