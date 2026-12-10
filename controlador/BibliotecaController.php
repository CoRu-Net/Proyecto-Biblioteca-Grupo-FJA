<?php
declare(strict_types=1);

require_once __DIR__ . '/../modelo/LibroModel.php';
use Modelo\LibroModel;

class BibliotecaController {
    private LibroModel $libroModelo;

    public function __construct(LibroModel $libroModelo) {
        $this->libroModelo = $libroModelo;
    }

      private function comprobarSesion(): void {
        $usuarioId = $_SESSION['usuario_id'] ?? null;

        if (
            session_status() !== PHP_SESSION_ACTIVE ||
            filter_var($usuarioId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false
        ) {
            header('Location: index.php?accion=login');
            exit;
        }
    }   

    public function verBiblioteca(): array {
        $this->comprobarSesion();

        $usuarioId = (int) $_SESSION['usuario_id'];
        $nombre = $_SESSION['usuario_nombre'] ?? $_SESSION['nombre'] ?? 'Usuario';
        $libros = $this->libroModelo->obtenerLibros($usuarioId);
        $estadisticas = $this->libroModelo->obtenerEstadisticas($usuarioId);

        $error = $_SESSION['error'] ?? '';
        $exito = $_SESSION['exito'] ?? '';
        unset($_SESSION['error'], $_SESSION['exito']);

        return [
            'vista' => 'bibliotecaView',
            'nombre' => $nombre,
            'libros' => $libros,
            'estadisticas' => $estadisticas,
            'error' => $error,
            'exito' => $exito,
        ];
    }

    public function añadirLibro(): void {
        $this->comprobarSesion();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?accion=biblioteca');
            exit;
        }
        $usuarioID = (int) $_SESSION['usuario_id'];
        $titulo = trim($_POST['titulo'] ?? '');
        if ($titulo === '') {
            $_SESSION['error'] = 'El título no puede estar vacío.';
            header('Location: index.php?accion=biblioteca');
            exit;
        }
        if (mb_strlen($titulo, 'UTF-8') > 150) {
            $_SESSION['error'] = 'El título no puede superar los 150 caracteres.';
            header('Location: index.php?accion=biblioteca');
            exit;
        }
        $ok = $this->libroModelo->agregarLibro($usuarioID, $titulo);
        if (!$ok) {
            $_SESSION['error'] = 'No se pudo añadir el libro. Inténtalo de nuevo.';
        } else {
            $_SESSION['exito'] = 'Libro añadido correctamente.';
        }
        header('Location: index.php?accion=biblioteca');
        exit;
    }

    public function cambiarEstado(): void {
        $this->comprobarSesion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuarioId = (int) $_SESSION['usuario_id'];
            $libroId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            if ($libroId === false || $libroId === null || !$this->libroModelo->cambiarEstado($usuarioId, $libroId)) {
                $_SESSION['error'] = 'No se pudo cambiar el estado del libro.';
            } else {
                $_SESSION['exito'] = 'Estado del libro actualizado.';
            }
        }

        header('Location: index.php?accion=biblioteca');
        exit;
    }

    public function eliminarLibro(): void {
        $this->comprobarSesion();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usuarioId = (int) $_SESSION['usuario_id'];
            $libroId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

            if ($libroId === false || $libroId === null || !$this->libroModelo->eliminarLibro($usuarioId, $libroId)) {
                $_SESSION['error'] = 'No se pudo eliminar el libro.';
            } else {
                $_SESSION['exito'] = 'Libro eliminado correctamente.';
            }
        }

        header('Location: index.php?accion=biblioteca');
        exit;
    }
}