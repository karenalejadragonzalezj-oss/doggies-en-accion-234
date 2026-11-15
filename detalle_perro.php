<?php
require_once __DIR__ . '/conexion.php';

$id = $_GET['id'] ?? '';
$perro = null;

if (is_string($id) && ctype_digit($id) && (int) $id > 0) {
    $consulta = $pdo->prepare(
        'SELECT id_perro, nombre, edad, sexo, tamano, foto, historia, necesidades
         FROM perros
         WHERE id_perro = :id_perro
         LIMIT 1'
    );
    $consulta->execute(['id_perro' => (int) $id]);
    $perro = $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
} elseif (is_string($id)) {
    $perritosDestacados = [
        'demo-pepe' => ['nombre' => 'Pepe', 'foto' => 'img/pinto.jpg', 'edad' => 3, 'sexo' => 'Macho', 'tamano' => 'Grande', 'salud' => 'Estable', 'vacunas_aplicadas' => 'Moquillo canino, Parvovirus, Adenovirus', 'vacunas_faltantes' => 'Rabia', 'necesidades' => 'Ninguna'],
        'demo-guero' => ['nombre' => 'Güero', 'foto' => 'img/guero.jpg', 'edad' => 1, 'sexo' => 'Macho', 'tamano' => 'Grande', 'salud' => 'Estable', 'vacunas_aplicadas' => 'Moquillo canino, Parvovirus, Adenovirus', 'vacunas_faltantes' => 'Rabia', 'necesidades' => 'Ninguna'],
        'demo-beethoven' => ['nombre' => 'Beethoven', 'foto' => 'img/cafecito.jpg', 'edad' => 6, 'sexo' => 'Macho', 'tamano' => 'Grande', 'salud' => 'Estable', 'vacunas_aplicadas' => 'Moquillo canino, Parvovirus, Adenovirus', 'vacunas_faltantes' => 'Rabia', 'necesidades' => 'Esterelización, y pastillas para la erliquia'],
        'demo-mazapan' => ['nombre' => 'Mazapán', 'foto' => 'img/mazapan.jpg', 'edad' => 2, 'sexo' => 'Hembra', 'tamano' => 'Mediano', 'salud' => 'Estable', 'vacunas_aplicadas' => 'Moquillo canino, Parvovirus, Adenovirus', 'vacunas_faltantes' => 'Rabia', 'necesidades' => 'Ninguna'],
        'demo-bambi' => ['nombre' => 'Bambi', 'foto' => 'img/nose.jpg', 'edad' => 1, 'sexo' => 'Macho', 'tamano' => 'Mediano', 'salud' => 'Estable', 'vacunas_aplicadas' => 'Moquillo canino, Parvovirus, Adenovirus', 'vacunas_faltantes' => 'Rabia', 'necesidades' => 'Esterelización, y pastillas para la erliquia'],
    ];

    if (isset($perritosDestacados[$id])) {
        $perro = $perritosDestacados[$id] + [
            'edad' => null,
            'sexo' => null,
            'tamano' => null,
            'historia' => null,
            'salud' => null,
            'vacunas_aplicadas' => null,
            'vacunas_faltantes' => null,
            'necesidades' => null,
        ];
    }
}

if ($perro === null) {
    http_response_code(404);
}

/* Vacunas de los perfiles anteriores; se mantienen en PHP para no agregar
 * columnas a la tabla. Verifica estos datos con el comité antes de publicarlos. */
$vacunasPorNombre = [
    'Pepe' => 'Moquillo canino, Parvovirus y Adenovirus',
    'Güero' => 'Moquillo canino, Parvovirus y Adenovirus',
    'Beethoven' => 'Moquillo canino, Parvovirus y Adenovirus',
    'Mazapán' => 'Moquillo canino, Parvovirus y Adenovirus',
    'Bambi' => 'Moquillo canino, Parvovirus y Adenovirus',
];
$vacunasAplicadas = $perro
    ? ($perro['vacunas_aplicadas'] ?? $vacunasPorNombre[$perro['nombre']] ?? null)
    : null;

$titulo = $perro ? 'Conoce a ' . $perro['nombre'] : 'Perrito no encontrado';
$descripcion = $perro
    ? 'Conoce la historia y los cuidados de ' . $perro['nombre'] . ', un perrito de Doggies en Acción 234.'
    : 'No encontramos esa ficha de perrito.';
$paginaActualOverride = 'perros.php';
require __DIR__ . '/partes/encabezado.php';

$foto = $perro['foto'] ?? '';
$fotoValida = is_string($foto)
    && preg_match('/\A(?:[A-Za-z0-9_-]+\/)*[A-Za-z0-9_.-]+\.(?:jpe?g|png|webp|gif)\z/i', $foto) === 1;
$datoNoDisponible = 'Información no especificada. Consulta al comité para conocer más.';
?>
    <main id="contenido">
        <section class="seccion">
            <p><a class="enlace" href="index.php#perritos">← Volver a los perritos</a></p>

            <?php if ($perro): ?>
                <h1>Conoce a <?= htmlspecialchars($perro['nombre'], ENT_QUOTES, 'UTF-8') ?></h1>
                <article class="detalle-perrito">
                    <?php if ($fotoValida): ?>
                        <img
                            class="detalle-perrito__foto"
                            src="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>"
                            alt="Foto de <?= htmlspecialchars($perro['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                    <?php endif; ?>

                    <div class="detalle-perrito__contenido">
                        <?php if (!empty($perro['historia'])): ?>
                            <h2>Su historia</h2>
                            <p><?= nl2br(htmlspecialchars($perro['historia'], ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php endif; ?>

                        <h2>Información general</h2>
                        <dl class="detalles-perrito">
                            <dt>Edad</dt>
                            <dd><?= $perro['edad'] !== null ? htmlspecialchars((string) $perro['edad'], ENT_QUOTES, 'UTF-8') . ' años' : 'No especificada' ?></dd>
                            <dt>Sexo</dt>
                            <dd><?= htmlspecialchars($perro['sexo'] ?? 'No especificado', ENT_QUOTES, 'UTF-8') ?></dd>
                            <dt>Tamaño</dt>
                            <dd><?= htmlspecialchars($perro['tamano'] ?? 'No especificado', ENT_QUOTES, 'UTF-8') ?></dd>
                        </dl>

                        <h2>Vacunas aplicadas</h2>
                        <p><?= !empty($vacunasAplicadas) ? nl2br(htmlspecialchars($vacunasAplicadas, ENT_QUOTES, 'UTF-8')) : $datoNoDisponible ?></p>

                        <h2>Cuidados y necesidades</h2>
                        <p><?= !empty($perro['necesidades']) ? nl2br(htmlspecialchars($perro['necesidades'], ENT_QUOTES, 'UTF-8')) : $datoNoDisponible ?></p>

                        <a class="boton" href="adoptar/adopcion.php">Iniciar solicitud de adopción</a>
                    </div>
                </article>
            <?php else: ?>
                <h1>Perrito no encontrado</h1>
                <p>No encontramos esa ficha. Regresa al catálogo para elegir otro perrito.</p>
            <?php endif; ?>
        </section>
    </main>
<?php require __DIR__ . '/partes/pie.php'; ?>
