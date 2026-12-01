<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelo/UsuarioModel.php';
use Modelo\UsuarioModel;

class UsuarioController {
    private UsuarioModel $usuarioModelo;

    public function __construct(UsuarioModel $usuarioModelo) {
        $this->usuarioModelo = $usuarioModelo;
    }
    
    public function registro(): array {
        return ['vista' => 'registroView', 'error' => ''];
    }

    public function login(): array {
        return ['vista' => 'loginView', 'error' => '', 'email' => ''];
    }

    public function logout(): void {
        header('Location: index.php?accion=login');
        exit;
    }
}