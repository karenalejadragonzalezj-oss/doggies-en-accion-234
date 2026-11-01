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
