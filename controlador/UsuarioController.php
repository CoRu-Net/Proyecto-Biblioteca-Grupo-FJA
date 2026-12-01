<?php
    declare (strict_types=1);
    require_once __DIR__ . '/../modelo/UsuarioModel.php';
    use modelo\UsuarioModel;

    class UsuarioController {
        private UsuarioModel $usuarioModelo;

        public function __construct(UsuarioModel $usuarioModelo) {
            $this->usuarioModelo = $usuarioModelo;
        }

        public function registro() {

        }

        public function login() {

        }

        public function logout() {

        }
    }
?>