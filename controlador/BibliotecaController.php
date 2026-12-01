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

        }

        public function añadirLibro() {

        }

        public function cambiarEstado() {

        }

        public function eliminarLibro() {

        }
    }
?>