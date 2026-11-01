USE doggies234;

ALTER TABLE perros
  ADD COLUMN salud TEXT NULL,
  ADD COLUMN vacunas_aplicadas TEXT NULL,
  ADD COLUMN vacunas_faltantes TEXT NULL;
