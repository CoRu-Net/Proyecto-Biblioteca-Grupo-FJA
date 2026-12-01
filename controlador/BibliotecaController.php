<?php
    declare (strict_types=1);
    require_once __DIR__ . '/../modelo/LibroModel.php';
    require_once __DIR__ . '/../modelo/UsuarioModel.php';
    use modelo\LibroModel;
    use modelo\UsuarioModel;

    class BibliotecaController {
        private LibroModel $libroModelo;
        private UsuarioModel $usuarioModelo;

        public function __construct(LibroModel $libroModelo, UsuarioModel $usuarioModelo) {
            $this->libroModelo = $libroModelo;
            $this->usuarioModelo = $usuarioModelo;
        }

        public function registro() {

        }

        public function login() {

        }

        public function logout() {

        }

        public function verBiblioteca() {

        }

        public function añadirLibro() {
            if(empty($_SESSION['usuario_id'])){
                header('Location: index.php?accion=biblioteca');
                exit;
            }

            if ($_SERVER['REQUEST_METHOD']!=='POST'){
                header('Location: index.php?accion=biblioteca');
                exit;
            }

            $usuarioID = (int) $_SESSION['usuario_id'];
            $titulo = trim($_POST['titulo']?? '');

            if ($titulo === ''){
                    $_SESSION['error'] = 'El titulo no puede estar vacío';
                    header('Location: index.php?accion=biblioteca');
                    exit;

            }
            if (mb_strlen($titulo, 'UTF_8') > 150){
                $_SESSION['error'] = 'El título no puede superar los 150 caracteres';
                header('Location: index.php?accion=biblioteca');
                exit;
            }

            $ok = $this->libroModelo->agregarLibro($usuarioID, $titulo);
            if(!$ok){
                $_SESSION['error'] = 'No se pudo añadir el libro. Intentalo de nuevo';
            }
            header('Location: index.php?accion=biblioteca');
            exit;

        }

        public function cambiarEstado() {

        }

        public function eliminarLibro() {

        }
    }
?>