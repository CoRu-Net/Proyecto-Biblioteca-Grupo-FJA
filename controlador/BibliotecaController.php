<?php
    declare (strict_types=1);
    require_once __DIR__ . '/../modelo/LibroModel.php';
    use modelo\LibroModel;

    class BibliotecaController {
        private LibroModel $libroModelo;

        public function __construct(LibroModel $libroModelo) {
            $this->libroModelo = $libroModelo;
        }

        public function verBiblioteca() {
            if (empty($_SESSION['usuario_id'])){
                header('Location: index.php?accion=login');
                exit;
            }
             $libros = $this->libroModelo->obtenerLibros((int) $_SESSION['usuario_id']);
            require __DIR__ . '/../vista/bibliotecaView.php';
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