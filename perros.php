<?php
require_once __DIR__ . '/conexion.php';

$titulo = 'Perritos';
$descripcion = 'Conoce a los perritos disponibles para adopción en Doggies en Acción 234.';
$perros = [];

try {
    $consulta = $pdo->query(
        "SELECT id_perro, nombre, edad, sexo, tamano, foto, historia
         FROM perros
         WHERE estado = 'Disponible'
         ORDER BY creado_en DESC"
    );
    $perros = $consulta->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {
    error_log($ex->getMessage());
}

if (!$perros) {
    $perros = [
        [
            'id_perro' => 'demo-pepe',
            'nombre' => 'Pepe',
            'edad' => 3,
            'sexo' => 'Macho',
            'tamano' => 'Grande',
            'foto' => 'img/pinto.jpg',
            'historia' => '',
        ],
        [
            'id_perro' => 'demo-guero',
            'nombre' => 'Güero',
            'edad' => 1,
            'sexo' => 'Macho',
            'tamano' => 'Grande',
            'foto' => 'img/guero.jpg',
            'historia' => '',
        ],
        [
            'id_perro' => 'demo-beethoven',
            'nombre' => 'Beethoven',
            'edad' => 6,
            'sexo' => 'Macho',
            'tamano' => 'Grande',
            'foto' => 'img/cafecito.jpg',
            'historia' => '',
        ],
        [
            'id_perro' => 'demo-mazapan',
            'nombre' => 'Mazapán',
            'edad' => 2,
            'sexo' => 'Hembra',
            'tamano' => 'Mediano',
            'foto' => 'img/mazapan.jpg',
            'historia' => '',
        ],
        [
            'id_perro' => 'demo-bambi',
            'nombre' => 'Bambi',
            'edad' => 1,
            'sexo' => 'Macho',
            'tamano' => 'Mediano',
            'foto' => 'img/nose.jpg',
            'historia' => '',
        ],
    ];
}

require __DIR__ . '/partes/encabezado.php';
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <h1>Perritos que buscan hogar</h1>
        <p>Conoce sus historias y descubre quién podría convertirse en tu compañero de vida.</p>
    </section>
    <section class="seccion">
        <?php if ($perros): ?>
            <div class="tarjetas">
                <?php require __DIR__ . '/partes/tarjetas_perros.php'; ?>
            </div>
        <?php else: ?>
            <p class="vacio">Por ahora no hay perritos disponibles en el catálogo. Vuelve pronto para conocer a los nuevos integrantes.</p>
        <?php endif; ?>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
