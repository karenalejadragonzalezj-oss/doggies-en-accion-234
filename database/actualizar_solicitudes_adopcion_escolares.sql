-- Ejecutar una sola vez en la base de Railway para habilitar los datos escolares.
ALTER TABLE solicitudes_adopcion
  ADD COLUMN grado TINYINT UNSIGNED NULL,
  ADD COLUMN grupo VARCHAR(4) NULL,
  ADD COLUMN carrera VARCHAR(100) NULL,
  ADD COLUMN turno VARCHAR(20) NULL;