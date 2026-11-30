-- ============================================================
-- Proyecto: MyBook (Mi biblioteca personal)
-- Base de datos: mybook_clase
-- ============================================================

CREATE DATABASE IF NOT EXISTS mybook_clase
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mybook_clase;

-- 1. Tabla usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabla libros (Relación 1:N con usuarios)
CREATE TABLE IF NOT EXISTS libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    leido BOOLEAN NOT NULL DEFAULT 0,
    CONSTRAINT fk_libros_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;