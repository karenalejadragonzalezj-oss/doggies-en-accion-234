<<<<<<< HEAD
=======
<?php
require_once __DIR__ . '/conexion.php';

$consulta = $pdo->query(
    "SELECT id_perro, nombre, edad, sexo, tamano, foto, historia
     FROM perros
     WHERE estado = 'Disponible'
     ORDER BY creado_en DESC, id_perro DESC"
);
$perrosDisponibles = $consulta->fetchAll(PDO::FETCH_ASSOC);
$mostrarPerritosDestacados = count($perrosDisponibles) === 0;

if ($mostrarPerritosDestacados) {
    $perrosDisponibles = [
        [
            'nombre' => 'Pepe',
            'edad' => null,
            'sexo' => 'Macho',
            'tamano' => 'Grande',
            'foto' => 'img/pinto.jpg',
            'historia' => null,
        ],
        [
            'nombre' => 'Güero',
            'edad' => 1,
            'sexo' => 'Macho',
            'tamano' => 'Grande',
            'foto' => 'img/guero.jpg',
            'historia' => 'Guero es cariñoso y jugueton. Le gusta mucho la compañia de otros perros juguetones, es limpio y noble.',
        ],
        [
            'nombre' => 'Beethoven',
            'edad' => null,
            'sexo' => 'Macho',
            'tamano' => 'Grande',
            'foto' => 'img/cafecito.jpg',
            'historia' => null,
        ],
        [
            'nombre' => 'Mazapán',
            'edad' => null,
            'sexo' => 'Hembra',
            'tamano' => 'Mediano',
            'foto' => 'img/mazapan.jpg',
            'historia' => null,
        ],
        [
            'nombre' => 'Bambi',
            'edad' => null,
            'sexo' => 'Macho',
            'tamano' => 'Mediano',
            'foto' => 'img/nose.jpg',
            'historia' => null,
        ],
    ];
}
?>
>>>>>>> f506985e3a58ec46971f8d6f2f657414164ac514
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css?v=2">
</head>

<body>
    <header class="encabezado">
        <a class="logo" href="#inicio">🐾 Doggies en Acción 234</a>
<<<<<<< HEAD
<nav aria-label="Navegación principal">
    <a href="registro.php">Crear cuenta</a>
    <a href="#perritos">Perritos</a>
    <a href="nuevos_integrantes.php">Nuevos Integrantes</a>
    <a href="#proceso">Proceso</a>
    <a href="#donar">Donar</a>
    <a href="#comentarios">Comentarios</a>
</nav>
=======

        <nav aria-label="Navegación principal">
            <a href="registro.php">Crear cuenta</a>
            <a href="#perritos">Perritos</a>
            <a href="#proceso">Proceso</a>
            <a href="#donar">Donar</a>
            <a href="#comentarios">Comentarios</a>
            <a href="perros.php">Buscar Perritos</a>
        </nav>
>>>>>>> f506985e3a58ec46971f8d6f2f657414164ac514

        <a class="boton" href="adopcion.php">Conoce más</a>
    </header>

    <main>
        <section class="portada" id="inicio">
            <div>
                <p class="etiqueta">Huellitas de Luz · CBTis 234</p>
                <h1>Encuentra a tu compañero de vida</h1>
                <p>
                    Conoce a los perritos que buscan un hogar y descubre
                    cómo puedes ayudar.
                    En Doggies en Accion 234, nos decidimos a crear un espacio para que los perritos que
                    necesitan un hogar puedan encontrarlo y para que la comunidad pueda ayudar a estos
                    pequeños amigos.
                </p>
                <a class="boton" href="#perritos">Ver perritos</a>
                <a class="boton boton-secundario" href="#donar">Quiero donar</a>
            </div>

            <div class="foto-portada">
                <img src="img/portada.jpg" alt="Perrito de Doggies en Acción 234">
            </div>
        </section>

        <section class="seccion" id="perritos">
            <p class="etiqueta">Adopción responsable</p>
            <h2>Perritos que buscan un hogar</h2>

            <?php if ($mostrarPerritosDestacados): ?>
        
            <?php endif; ?>
            <div class="tarjetas">
                    <?php foreach ($perrosDisponibles as $perro): ?>
                        <?php
                        $foto = $perro['foto'] ?? '';
                        $fotoValida = is_string($foto)
                            && preg_match('/\A(?:[A-Za-z0-9_-]+\/)*[A-Za-z0-9_.-]+\.(?:jpe?g|png|webp|gif)\z/i', $foto) === 1;
                        ?>
                        <article class="tarjeta">
                            <?php if ($fotoValida): ?>
                                <div class="foto-perrito">
                                    <img
                                        src="<?= htmlspecialchars($foto, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="Foto de <?= htmlspecialchars($perro['nombre'], ENT_QUOTES, 'UTF-8') ?>"
                                        loading="lazy"
                                    >
                                </div>
                            <?php else: ?>
                                <div class="foto-perrito foto-perrito--sin-foto" aria-label="Sin foto">
                                    🐾
                                </div>
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($perro['nombre'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <?php if (!empty($perro['historia'])): ?>
                                <p><?= nl2br(htmlspecialchars($perro['historia'], ENT_QUOTES, 'UTF-8')) ?></p>
                            <?php else: ?>
                                <p>Conoce a <?= htmlspecialchars($perro['nombre'], ENT_QUOTES, 'UTF-8') ?> y pregunta al comité por su historia.</p>
                            <?php endif; ?>
                            <dl class="detalles-perrito">
                                <dt>Tamaño</dt>
                                <dd><?= htmlspecialchars($perro['tamano'] ?? 'No especificado', ENT_QUOTES, 'UTF-8') ?></dd>
                                <dt>Edad</dt>
                                <dd>
                                    <?= $perro['edad'] !== null
                                        ? htmlspecialchars((string) $perro['edad'], ENT_QUOTES, 'UTF-8') . ' años'
                                        : 'No especificada' ?>
                                </dd>
                                <dt>Sexo</dt>
                                <dd><?= htmlspecialchars($perro['sexo'] ?? 'No especificado', ENT_QUOTES, 'UTF-8') ?></dd>
                            </dl>
                            <a class="boton" href="adopcion.php">Ver más</a>
                        </article>
                    <?php endforeach; ?>
            </div>
            <p><a class="boton boton-secundario" href="perros.php">Ver y buscar perritos</a></p>
        </section>

        <section class="seccion bloque" id="proceso">
            <h2>¿Cómo adoptar?</h2>
            <p>
                1. Completa la solicitud ·
                2. Platicamos contigo ·
                3. Conoce a tu nuevo amigo
            </p>
            <a class="boton" href="adopcion.php">Iniciar solicitud</a>
        </section>

        <section class="seccion bloque" id="donar">
            <h2>También puedes ayudar</h2>
            <p>Apoya con alimento, medicinas o artículos para nuestros perritos.</p>
            <a class="boton" href="mailto:contacto@ejemplo.com">Quiero colaborar</a>
        </section>

        <section class="seccion bloque" id="comentarios">
            <h2>Comentarios de la comunidad</h2>
            <p>Pronto compartiremos aquí historias de adopción y apoyo.</p>
        </section>
    </main>

    <footer>
        <p>Doggies en Acción 234 · CBTis 234</p>
    </footer>
</body>
</html>