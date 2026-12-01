<?php
    declare (strict_types=1);
    namespace modelo;
    use PDO;
    use PDOException;

    class UsuarioModel {
    private PDO $pdo; 
    
    public function __construct(PDO $pdo){
        $this->pdo = $pdo;

    }

    public function obtenerPorEmail(string $email): array {
        try {
            $sql= "SELECT id, nombre, email, password FROM usuarios WHERE email = :email LIMIT 1";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->execute();

            $usuario = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $usuario = [];
        }

        return $usuario;
    }

     public function agregarUsuario(string $nombre, string $email, string $passwordHash): void {
        try {
            $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";

            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nombre', $nombre);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $passwordHash);
            $stmt->execute();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
?>