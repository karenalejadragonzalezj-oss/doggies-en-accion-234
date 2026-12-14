<?php
require_once __DIR__ . '/adoptar/datos_validacion.php';
iniciarSesionFormulario();

$flash = $_SESSION['_solicitud_formulario'] ?? [];
unset($_SESSION['_solicitud_formulario']);
$valores = is_array($flash['valores'] ?? null) ? $flash['valores'] : [];
$errores = is_array($flash['errores'] ?? null) ? $flash['errores'] : [];
$mensajeFormulario = is_string($flash['mensaje'] ?? null) ? $flash['mensaje'] : '';
$tokenFormulario = crearTokenFormulario('solicitud-escolar');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de adopción | Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css?v=5">
    <script src="js/validaciones-formularios.js" defer></script>
</head>

<body>

    <header class="encabezado">
        <a class="logo" href="index.php">
            🐾 Doggies en Acción 234
        </a>

        <nav aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="index.php#perritos">Perritos</a>
            <a href="index.php#donar">Donar</a>
        </nav>
    </header>

    <main>
        <section class="seccion formulario formulario-solicitud">

            <div class="solicitud-cabecera">
                <span class="solicitud-icono">🐾</span>
                <p class="etiqueta">ADOPCIÓN RESPONSABLE</p>

                <h1>Solicitud de adopción</h1>

                <p class="descripcion-solicitud">
                    ¡Estás a un paso de darle un hogar a un nuevo amigo!
                    Completa tus datos para que nuestro comité pueda
                    revisar tu solicitud.
                </p>
            </div>

            <?php if ($mensajeFormulario !== ''): ?>
                <p class="mensaje" role="alert" aria-live="polite">
                    <?= htmlspecialchars($mensajeFormulario, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form action="procesar_solicitud.php" method="POST" data-validacion>
                <input type="hidden" name="token_formulario" value="<?= htmlspecialchars($tokenFormulario, ENT_QUOTES, 'UTF-8') ?>">
                <div class="campo-honeypot" aria-hidden="true">
                    <label for="sitio_web">Deja este campo vacío</label>
                    <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
                </div>
                <div class="campo-solicitud">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" maxlength="100" minlength="2"
                        autocomplete="name" data-validar-nombre placeholder="Escribe tu nombre completo"
                        value="<?= htmlspecialchars($valores['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        <?= isset($errores['nombre']) ? 'aria-invalid="true" aria-describedby="nombre-error"' : '' ?> required>
                    <?php if (isset($errores['nombre'])): ?><small class="error-campo" id="nombre-error"><?= htmlspecialchars($errores['nombre'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                </div>

                <div class="campo-solicitud">
                    <label for="grado">Grado</label>
                    <select id="grado" name="grado" <?= isset($errores['grado']) ? 'aria-invalid="true" aria-describedby="grado-error"' : '' ?> required>
                        <option value="">Selecciona tu grado</option>
                        <?php for ($grado = 1; $grado <= 6; $grado++): ?>
                            <option value="<?= $grado ?>" <?= ($valores['grado'] ?? '') === (string) $grado ? 'selected' : '' ?>><?= $grado ?>°</option>
                        <?php endfor; ?>
                    </select>
                    <?php if (isset($errores['grado'])): ?><small class="error-campo" id="grado-error"><?= htmlspecialchars($errores['grado'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                </div>

                <div class="campo-solicitud">
                    <label for="grupo">Grupo</label>
                    <input type="text" id="grupo" name="grupo" maxlength="4" pattern="[A-Za-z0-9]{1,4}"
                        placeholder="Ejemplo: B" value="<?= htmlspecialchars($valores['grupo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        <?= isset($errores['grupo']) ? 'aria-invalid="true" aria-describedby="grupo-error"' : '' ?> required>
                    <?php if (isset($errores['grupo'])): ?><small class="error-campo" id="grupo-error"><?= htmlspecialchars($errores['grupo'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                </div>

                <div class="campo-solicitud">
                    <label for="carrera">Carrera</label>
                    <select id="carrera" name="carrera" <?= isset($errores['carrera']) ? 'aria-invalid="true" aria-describedby="carrera-error"' : '' ?> required>
                        <option value="">Selecciona tu carrera</option>
                        <?php foreach (['Programación', 'Electrónica', 'Ciberseguridad', 'Administración de Recursos Humanos', 'Construcción'] as $carrera): ?>
                            <option value="<?= htmlspecialchars($carrera, ENT_QUOTES, 'UTF-8') ?>" <?= ($valores['carrera'] ?? '') === $carrera ? 'selected' : '' ?>><?= htmlspecialchars($carrera, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errores['carrera'])): ?><small class="error-campo" id="carrera-error"><?= htmlspecialchars($errores['carrera'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                </div>

                <div class="campo-solicitud">
                    <label for="turno">Turno</label>
                    <select id="turno" name="turno" <?= isset($errores['turno']) ? 'aria-invalid="true" aria-describedby="turno-error"' : '' ?> required>
                        <option value="">Selecciona tu turno</option>
                        <option value="Matutino" <?= ($valores['turno'] ?? '') === 'Matutino' ? 'selected' : '' ?>>Matutino</option>
                        <option value="Vespertino" <?= ($valores['turno'] ?? '') === 'Vespertino' ? 'selected' : '' ?>>Vespertino</option>
                    </select>
                    <?php if (isset($errores['turno'])): ?><small class="error-campo" id="turno-error"><?= htmlspecialchars($errores['turno'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                </div>

                <div class="campo-solicitud">
                    <label for="telefono">Número de teléfono</label>
                    <input type="tel" id="telefono" name="telefono" inputmode="numeric" autocomplete="tel" data-telefono-mx
                        placeholder="10 dígitos" pattern="[0-9]{10}" maxlength="10"
                        value="<?= htmlspecialchars($valores['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        <?= isset($errores['telefono']) ? 'aria-invalid="true" aria-describedby="telefono-error"' : '' ?> required>
                    <?php if (isset($errores['telefono'])): ?><small class="error-campo" id="telefono-error"><?= htmlspecialchars($errores['telefono'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                </div>
<div class="campo-solicitud">
    <label for="correo">Correo electrónico</label>
    <input
        type="email"
        id="correo"
        name="correo"
        placeholder="ejemplo@correo.com"
                        maxlength="150"
                        autocomplete="email"
                        value="<?= htmlspecialchars($valores['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        <?= isset($errores['correo']) ? 'aria-invalid="true" aria-describedby="correo-error"' : '' ?>
        required>
    <?php if (isset($errores['correo'])): ?><small class="error-campo" id="correo-error"><?= htmlspecialchars($errores['correo'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
</div>

<div class="campo-solicitud">
    <label for="perrito">Perrito de interés</label>
    <input
        type="text"
        id="perrito"
        name="perrito"
        placeholder="Ejemplo: Pinto"
        maxlength="100"
        value="<?= htmlspecialchars($valores['perrito'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        <?= isset($errores['perrito']) ? 'aria-invalid="true" aria-describedby="perrito-error"' : '' ?>>
    <?php if (isset($errores['perrito'])): ?><small class="error-campo" id="perrito-error"><?= htmlspecialchars($errores['perrito'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
</div>

<div class="campo-solicitud">
    <label for="motivo">Motivo de adopción</label>
    <textarea
        id="motivo"
        name="motivo"
        rows="4"
        minlength="10"
        maxlength="1000"
        data-validar-texto-personal
        <?= isset($errores['motivo']) ? 'aria-invalid="true" aria-describedby="motivo-error"' : '' ?>
        required><?= htmlspecialchars($valores['motivo'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    <?php if (isset($errores['motivo'])): ?><small class="error-campo" id="motivo-error"><?= htmlspecialchars($errores['motivo'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
</div>
                <button class="boton boton-enviar-solicitud" type="submit">
                    Enviar solicitud 🐾
                </button>

            </form>

            <a href="adoptar/como_adoptar.php" class="boton regresar">
                Regresar a Como adoptar 
            </a>

        </section>
    </main>

    <footer>
        <p>Doggies en Acción 234 · CBTis 234</p>
    </footer>

</body>
</html>