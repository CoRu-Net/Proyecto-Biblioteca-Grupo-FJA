<?php
 feature/usuario-model
class UsuarioModel {
    private $pdo 
    public function __construct($pdo){
        $this->pdo = $pdo;

    }
 public function obtenerPorEmail(string $email){
    $sql= "SELECT id, nombre, email, password FROM usuarios WHERE email = :email LIMIT 1";
    $stmt = $this-$pdo->prepare($sql);
    $stmt->execute(['email => $email'])
     return $stmt->fetchAll(PDO::FETCH_ASSOC);
 }

     public function agregarUsuario(string $nombre, string $email, string $passwordHash): bool {
        $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
         $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR);
        return $stmt->execute();
    }

}

    declare (strict_types=1);
    namespace modelo;
    
    class UsuarioModel {

    }
 main
?>