USE doggies234;

CREATE TABLE IF NOT EXISTS comentarios (
  id_comentario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_autor VARCHAR(80) NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  valoracion TINYINT UNSIGNED NOT NULL DEFAULT 5,
  aprobado BOOLEAN NOT NULL DEFAULT FALSE,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_comentarios_aprobados_fecha (aprobado, creado_en)
) ENGINE=InnoDB;

SET @columna_valoracion_existe = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'comentarios'
    AND COLUMN_NAME = 'valoracion'
);
SET @migracion_valoracion = IF(
  @columna_valoracion_existe = 0,
  'ALTER TABLE comentarios ADD valoracion TINYINT UNSIGNED NOT NULL DEFAULT 5',
  'SELECT 1'
);
PREPARE migracion_valoracion FROM @migracion_valoracion;
EXECUTE migracion_valoracion;
DEALLOCATE PREPARE migracion_valoracion;
