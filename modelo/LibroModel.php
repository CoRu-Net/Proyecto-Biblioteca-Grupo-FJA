<?php
namespace ModeloLibro;
use PDO;
class LibroModel{
private PDO $pdo;

 public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function obtenerLibros(int $usuario_id)
    {
        $sql = "SELECT * FROM libros WHERE usuario_id = :usuario_id;";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function agregarLibro(int $usuario_id,string $texto)
    {
        $sql = "INSERT INTO libros (usuario_id,titulo, leido) VALUES (:usuario_id,:libro, 0)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':usuario_id', $usuario_id);
        $stmt->bindParam(':libro', $texto);
        return $stmt->execute();
    }

}