-- database.sql
-- Esquema de base de datos para EVENTIFY

CREATE DATABASE IF NOT EXISTS eventify_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eventify_db;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255),
    google_id VARCHAR(255) UNIQUE,
    tipo_usuario ENUM('cliente', 'artista', 'administrador') NOT NULL DEFAULT 'cliente',
    activo TINYINT(1) DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
    ultimo_acceso DATETIME,
    INDEX idx_email (email),
    INDEX idx_google_id (google_id),
    INDEX idx_tipo_usuario (tipo_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de direcciones
CREATE TABLE IF NOT EXISTS direcciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    calle VARCHAR(255) NOT NULL,
    numero_exterior VARCHAR(20) NOT NULL,
    numero_interior VARCHAR(20),
    colonia VARCHAR(100) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    municipio VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    pais VARCHAR(100) NOT NULL DEFAULT 'México',
    principal TINYINT(1) DEFAULT 0,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_usuario_id (usuario_id),
    INDEX idx_principal (principal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar usuario administrador por defecto
-- Password: password123
INSERT INTO usuarios (nombre, email, password, tipo_usuario) 
VALUES (
    'Administrador Prueba', 
    'admin@eventify.com', 
    'AdminPrueba123&.',
    'administrador'
) ON DUPLICATE KEY UPDATE id=id;

-- Insertar usuario de prueba (cliente)
-- Password: test123
INSERT INTO usuarios (nombre, email, password, tipo_usuario) 
VALUES (
    'Usuario Prueba', 
    'test@eventify.com', 
    'UsuPrueba123&.',
    'cliente'
) ON DUPLICATE KEY UPDATE id=id;