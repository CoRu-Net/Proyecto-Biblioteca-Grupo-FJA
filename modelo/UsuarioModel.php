<?php
declare(strict_types=1);
namespace modelo;
use PDO;
use PDOException;

class UsuarioModel {
    private PDO $pdo 
    public function __construct($pdo){
        $this->pdo = $pdo;

    }
 public function obtenerPorEmail(string $email){
 try {
            $sql = "SELECT id, nombre, email, password FROM usuarios WHERE email = :email LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
            return $usuario ?: null;
        } catch (PDOException $e) {
            error_log("Error en obtenerPorEmail: " . $e->getMessage());
            return null;
        }
 }

     public function agregarUsuario(string $nombre, string $email, string $passwordHash): bool {
           try {
            $sql = "INSERT INTO usuarios (nombre, email, password) VALUES (:nombre, :email, :password)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':password', $passwordHash, PDO::PARAM_STR);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en agregarUsuario: " . $e->getMessage());
            return false;
        }
    }
    }


?>