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

        }

        public function cambiarEstado() {

        }

        public function eliminarLibro() {

        }
    }
?>