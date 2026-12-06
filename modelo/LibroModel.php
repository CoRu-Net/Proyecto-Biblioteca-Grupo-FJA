<?php
    declare (strict_types=1);
    namespace Modelo;
    use PDO;
    use PDOException;

    class LibroModel{
        private PDO $pdo;

    public function __construct(PDO $pdo) {
            $this->pdo = $pdo;
    }

    public function obtenerLibros(int $usuario_id): array {
        try {
            $sql = "SELECT * FROM libros WHERE usuario_id = :usuario_id;";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->execute();
            $libros = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $libros = [];
        }
        return $libros;
    }

    public function agregarLibro(int $usuario_id,string $texto): bool {
        try {
           $sql = "INSERT INTO libros (usuario_id, titulo, leido) VALUES (:usuario_id, :libro, 0)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmt->bindValue(':libro', $texto, PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            return false;
        }
    }

    public function eliminarLibro(int $usuario_id, int $libro_id): bool {
        try {
            $sql = "DELETE FROM libros WHERE id = :id AND usuario_id = :usuario_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':id', $libro_id);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function cambiarEstado(int $usuario_id, int $libro_id): bool {
        try{
            $sql = "UPDATE libros SET leido = CASE WHEN leido = 1 THEN 0 ELSE 1 END WHERE id = :id AND usuario_id = :usuario_id";
            $stmnt = $this->pdo->prepare($sql);
            $stmnt->bindValue(':id', $libro_id, PDO::PARAM_INT);
            $stmnt->bindValue(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmnt->execute();
            return $stmnt->rowCount() > 0;
        }catch(PDOException $e){
            return false;
        }
    }

    public function obtenerEstadisticas(int $usuario_id): array{
        try{
            $sql = "SELECT COUNT(*) AS total,
            COALESCE(SUM(CASE WHEN leido = 1 THEN 1 ELSE 0 END), 0) AS leidos
            FROM libros
            WHERE usuario_id = :usuario_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':usuario_id', $usuario_id, PDO::PARAM_INT);
            $stmt->execute();
            $fila=$stmt->fetch(PDO::FETCH_ASSOC);

            $total = (int) ($fila['total'] ?? 0);
            $leidos = (int) ($fila['leidos'] ?? 0);
            $pendientes = $total - $leidos;
            $porcentaje = $total > 0? round(($leidos/$total) * 100, 1) : 0;

            return[
                'total' => $total,
                'leidos' => $leidos,
                'pendientes' => $pendientes,
                'porcentaje' => $porcentaje,

            ];
        }catch(PDOException $e){
        return [
                'total' => 0,
                'leidos' => 0,
                'pendientes' => 0,
                'porcentaje' => 0,
            ];
        }
    }

}