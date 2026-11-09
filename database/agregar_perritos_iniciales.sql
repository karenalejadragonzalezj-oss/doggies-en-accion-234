USE doggies234;

INSERT INTO perros (
  nombre,
  edad,
  sexo,
  tamano,
  foto,
  historia,
  necesidades,
  estado
)
SELECT
  nuevos.nombre,
  nuevos.edad,
  nuevos.sexo,
  nuevos.tamano,
  nuevos.foto,
  nuevos.historia,
  nuevos.necesidades,
  nuevos.estado
FROM (
  SELECT
    'Pepe' AS nombre,
    3 AS edad,
    'Macho' AS sexo,
    'Grande' AS tamano,
    'img/pinto.jpg' AS foto,
    NULL AS historia,
    'Ninguna' AS necesidades,
    'Disponible' AS estado
  UNION ALL SELECT
    'Güero', 1, 'Macho', 'Grande', 'img/guero.jpg', NULL,
    'Ninguna', 'Disponible'
  UNION ALL SELECT
    'Beethoven', 6, 'Macho', 'Grande', 'img/cafecito.jpg', NULL,
    'Esterelización, y pastillas para la erliquia', 'Disponible'
  UNION ALL SELECT
    'Mazapán', 2, 'Hembra', 'Mediano', 'img/mazapan.jpg', NULL,
    'Ninguna', 'Disponible'
  UNION ALL SELECT
    'Bambi', 1, 'Macho', 'Mediano', 'img/nose.jpg', NULL,
    'Esterelización, y pastillas para la erliquia', 'Disponible'
) AS nuevos
WHERE NOT EXISTS (
  SELECT 1
  FROM perros AS existente
  WHERE existente.nombre = nuevos.nombre
);
