-- Ejecutar este archivo dentro de la base de datos seleccionada en Railway.
-- La base debe existir previamente; este script crea las tablas de la aplicación.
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

CREATE TABLE IF NOT EXISTS solicitudes_adopcion (
	id_solicitud INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(100) NOT NULL,
	correo VARCHAR(150) NOT NULL,
	telefono VARCHAR(20) NOT NULL,
	perrito VARCHAR(100) NULL,
	motivo TEXT NOT NULL,
	grado TINYINT UNSIGNED NULL,
	grupo VARCHAR(4) NULL,
	carrera VARCHAR(100) NULL,
	turno VARCHAR(20) NULL,
	estado ENUM('Pendiente', 'Aprobada', 'Rechazada')
		NOT NULL DEFAULT 'Pendiente',
	creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comentarios (
	id_comentario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre_autor VARCHAR(80) NOT NULL,
	mensaje VARCHAR(500) NOT NULL,
	valoracion TINYINT UNSIGNED NOT NULL DEFAULT 5,
	aprobado BOOLEAN NOT NULL DEFAULT FALSE,
	creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
	INDEX idx_comentarios_aprobados_fecha (aprobado, creado_en)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS solicitudes_voluntariado (
	id_solicitud INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(100) NOT NULL,
	correo VARCHAR(150) NOT NULL,
	telefono VARCHAR(10) NOT NULL,
	area VARCHAR(60) NOT NULL,
	disponibilidad VARCHAR(120) NOT NULL,
	experiencia TEXT NULL,
	estado ENUM('Pendiente', 'Contactado', 'Aceptado', 'No aceptado')
		NOT NULL DEFAULT 'Pendiente',
	creada_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donaciones (
	id_donacion INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(100) NOT NULL,
	apellido VARCHAR(150) NOT NULL,
	Tipo_donacion ENUM('Apoyo economico', 'Insumos')
		NOT NULL DEFAULT 'Apoyo economico',
	detalle VARCHAR(150) NULL,
	estado ENUM('Pendiente', 'Recibida', 'Cancelada')
		NOT NULL DEFAULT 'Pendiente',
	creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
