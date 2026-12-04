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
        $errores = [];
        $nombre = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = trim($_POST['nombre'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $passwordConfirm = $_POST['password_confirm'] ?? '';

            if ($nombre === '') {
                $errores[] = 'El nombre es obligatorio.';
            } elseif (mb_strlen($nombre, 'UTF-8') > 100) {
                $errores[] = 'El nombre no puede superar los 100 caracteres.';
            }

            if ($email === '') {
                $errores[] = 'El correo electrónico es obligatorio.';
            } elseif (mb_strlen($email, 'UTF-8') > 150) {
                $errores[] = 'El correo electrónico no puede superar los 150 caracteres.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'El formato del correo electrónico no es válido.';
            }

            if ($password === '') {
                $errores[] = 'La contraseña es obligatoria.';
            } elseif (mb_strlen($password, 'UTF-8') < 8) {
                $errores[] = 'La contraseña debe tener al menos 8 caracteres.';
            }

            if ($password !== $passwordConfirm) {
                $errores[] = 'Las contraseñas no coinciden.';
            }

            if (empty($errores)) {
                if ($this->usuarioModelo->obtenerPorEmail($email) !== null) {
                    $errores[] = 'Ese correo electrónico ya está registrado.';
                }
            }

            if (empty($errores)) {
                $ok = $this->usuarioModelo->agregarUsuario($nombre, $email, $password);

                if ($ok) {
                    header('Location: index.php?accion=login');
                    exit;
                }

                $errores[] = 'No se pudo completar el registro. Inténtalo de nuevo.';
            }
        }

        return [
            'vista' => 'registroView',
            'errores' => $errores,
            'nombre' => $nombre,
            'email' => $email,
        ];
    }

    public function login(): array {
        if (!empty($_SESSION['usuario_id'])) {
            header('Location: index.php?accion=biblioteca');
            exit;
        }

        $error = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'Introduce tu correo electrónico y tu contraseña.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'El formato del correo electrónico no es válido.';
            } else {
                $usuario = $this->usuarioModelo->obtenerPorEmail($email);

                if ($usuario !== null && password_verify($password, $usuario['password'])) {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = (int) $usuario['id'];
                    $_SESSION['nombre'] = $usuario['nombre'];

                    header('Location: index.php?accion=biblioteca');
                    exit;
                }

                $error = 'Correo electrónico o contraseña incorrectos.';
            }
        }

        return [
            'vista' => 'loginView',
            'error' => $error,
            'email' => $email,
        ];
    }

    public function logout(): void {
        unset($_SESSION);

        setcookie(session_name(), "", time() - 3600, "/");

        session_destroy();

        header("Location: index.php?accion=login");
        exit;
    }
}