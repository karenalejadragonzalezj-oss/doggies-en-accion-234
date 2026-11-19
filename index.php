<?php
require_once __DIR__ . '/conexion.php';

$totalDisponibles = 0;
$totalAdoptados = 0;
try {
    $totalDisponibles = (int) $pdo->query("SELECT COUNT(*) FROM perros WHERE estado = 'Disponible'")->fetchColumn();
    $totalAdoptados   = (int) $pdo->query("SELECT COUNT(*) FROM perros WHERE estado = 'Adoptado'")->fetchColumn();
} catch (PDOException $ex) {
}

$comentarios = [];
try {
    $comentarios = $pdo->query(
        "SELECT nombre_autor, mensaje, creado_en
         FROM comentarios
         WHERE aprobado = 1
         ORDER BY creado_en DESC
         LIMIT 3"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $ex) {

}

$mensajeComentario = $_GET['comentario'] ?? '';

require __DIR__ . '/partes/encabezado.php';
?>

    <main id="contenido">
        <section class="portada" id="inicio">
            <div class="portada__texto">
                <p class="portada__origen">Proyecto Huellitas de Luz del CBTis 234</p>
                <h1>Encuentra a tu compañero de vida</h1>
                <p class="portada__descripcion">
                    Somos un espacio para que los perritos sin hogar encuentren familia
                    y para que la comunidad pueda ayudarlos. Conoce a quienes esperan,
                    adopta o colabora.
                </p>
                <div class="acciones">
                    <a class="boton" href="perros.php">Ver perritos</a>
                    <a class="boton boton-secundario" href="donar.php">Quiero donar</a>
                    <a class="boton boton-secundario" href="voluntariado.php">Quiero ser voluntario</a>
                </div>
            </div>

            <div class="portada__foto">
                <img src="img/portada.jpg" alt="Perrito de Doggies en Acción 234" width="640" height="720" fetchpriority="high">
                <p class="placa" aria-hidden="true"><span>234</span></p>
            </div>
        </section>

        <?php if ($totalDisponibles > 0 || $totalAdoptados > 0): ?>
        <ul class="cifras" aria-label="Resumen">
            <?php if ($totalDisponibles > 0): ?>
                <li><strong><?= e($totalDisponibles) ?></strong> <?= $totalDisponibles === 1 ? 'perrito espera' : 'perritos esperan' ?> un hogar</li>
            <?php endif; ?>
            <?php if ($totalAdoptados > 0): ?>
                <li><strong><?= e($totalAdoptados) ?></strong> <?= $totalAdoptados === 1 ? 'ya encontró familia' : 'ya encontraron familia' ?></li>
            <?php endif; ?>
        </ul>
        <?php endif; ?>

        <section class="seccion seccion--suave" id="comentarios">
            <h2>Comentarios de la comunidad</h2>

            <?php if ($mensajeComentario === 'ok'): ?>
                <p class="aviso aviso--ok" role="status">Gracias. Tu comentario se publicará cuando el comité lo revise.</p>
            <?php elseif ($mensajeComentario === 'error'): ?>
                <p class="aviso aviso--error" role="alert">No pudimos enviar tu comentario. Revisa que tengas nombre y mensaje (máximo 500 caracteres).</p>
            <?php endif; ?>

            <?php if ($comentarios): ?>
                <div class="comentarios">
                    <?php foreach ($comentarios as $c): ?>
                        <blockquote class="comentario">
                            <p><?= nl2br(e($c['mensaje'])) ?></p>
                            <footer><?= e($c['nombre_autor']) ?></footer>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="vacio">Aún no hay comentarios. Cuéntanos tu historia de adopción o cómo has ayudado.</p>
            <?php endif; ?>

            <form class="formulario" action="comentar.php" method="post">
                <h3>Deja tu comentario</h3>
                <label for="nombre_autor">Tu nombre</label>
                <input id="nombre_autor" name="nombre_autor" type="text" maxlength="80" required autocomplete="name">

                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="4" maxlength="500" required></textarea>

                <button class="boton" type="submit">Enviar comentario</button>
            </form>
        </section>
    </main>

<?php require __DIR__ . '/partes/pie.php'; ?>