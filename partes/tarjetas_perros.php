<?php
$perros = $perros ?? [];
foreach ($perros as $perro):
?>
    <?php
    $foto = (string) ($perro['foto'] ?? '');
    $fotoValida = preg_match('/\A(?:[A-Za-z0-9_-]+\/)*[A-Za-z0-9_.-]+\.(?:jpe?g|png|webp|gif)\z/i', $foto) === 1;
    ?>
    <article class="tarjeta">
        <?php if ($fotoValida): ?>
            <img class="foto-perrito" src="<?= e($foto) ?>" alt="Foto de <?= e($perro['nombre']) ?>" loading="lazy">
        <?php else: ?>
            <div class="foto-perrito foto-perrito--sin-foto" aria-label="Sin fotografía">🐶</div>
        <?php endif; ?>
        <div class="tarjeta__cuerpo">
            <h2><?= e($perro['nombre']) ?></h2>
            <ul class="datos" aria-label="Características">
                <?php if ($perro['edad'] !== null): ?><li><?= e($perro['edad']) ?> años</li><?php endif; ?>
                <?php if (!empty($perro['sexo'])): ?><li><?= e($perro['sexo']) ?></li><?php endif; ?>
                <?php if (!empty($perro['tamano'])): ?><li><?= e($perro['tamano']) ?></li><?php endif; ?>
            </ul>
            <?php if (!empty($perro['historia'])): ?>
                <p class="tarjeta__historia"><?= e($perro['historia']) ?></p>
            <?php endif; ?>
            <a class="boton" href="detalle_perro.php?id=<?= e($perro['id_perro']) ?>">Conocer a <?= e($perro['nombre']) ?></a>
        </div>
    </article>
<?php endforeach; ?>
