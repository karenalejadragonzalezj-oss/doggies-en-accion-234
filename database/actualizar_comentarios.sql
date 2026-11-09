USE doggies234;

CREATE TABLE IF NOT EXISTS comentarios (
  id_comentario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_autor VARCHAR(80) NOT NULL,
  mensaje VARCHAR(500) NOT NULL,
  aprobado BOOLEAN NOT NULL DEFAULT FALSE,
  creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_comentarios_aprobados_fecha (aprobado, creado_en)
) ENGINE=InnoDB;
