CREATE DATABASE IF NOT EXISTS doggies234
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE doggies234;

CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL UNIQUE,
  contrasena_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin', 'voluntario', 'usuario') NOT NULL DEFAULT 'usuario',
  activo BOOLEAN NOT NULL DEFAULT TRUE,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS intentos_login (
  ip_address VARCHAR(45) NOT NULL PRIMARY KEY,
  intentos INT UNSIGNED NOT NULL DEFAULT 0,
  ultimo_intento TIMESTAMP NULL DEFAULT NULL,
  bloqueado_hasta TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS perros (
  id_perro INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  edad INT UNSIGNED NULL,
  sexo ENUM('Hembra', 'Macho') NULL,
  tamano ENUM('Pequeño', 'Mediano', 'Grande') NULL,
  foto VARCHAR(255) NULL,
  historia TEXT NULL,
  salud TEXT NULL,
  vacunas_aplicadas TEXT NULL,
  vacunas_faltantes TEXT NULL,
  necesidades TEXT NULL,
  estado ENUM('Disponible', 'En proceso de adopción', 'Adoptado')
    NOT NULL DEFAULT 'Disponible',
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comentarios (
  id_comentario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_autor VARCHAR(80) NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  aprobado BOOLEAN NOT NULL DEFAULT FALSE,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_comentarios_aprobados_fecha (aprobado, creado_en)
) ENGINE=InnoDB;