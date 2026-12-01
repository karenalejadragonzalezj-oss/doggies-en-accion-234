/*adopcion.php*/
<?php
require_once __DIR__ . '/datos_validacion.php';
require_once __DIR__ . '/../conexion.php';

iniciarSesionFormulario();

if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

$nombre = '';
$correo = '';
$telefono = '';
$perrito = '';
$motivo = '';
$errores = [];
$mensajeValidacion = '';
$validacionExitosa = false;

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $nombre = isset($_POST['nombre']) && is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) && is_string($_POST['correo']) ? trim($_POST['correo']) : '';
    $telefono = isset($_POST['telefono']) && is_string($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $perrito = isset($_POST['perrito']) && is_string($_POST['perrito']) ? trim($_POST['perrito']) : '';
    $motivo = isset($_POST['motivo']) && is_string($_POST['motivo']) ? trim($_POST['motivo']) : '';
    $errorProteccion = validarProteccionFormulario(
        'solicitud-adopcion-detalle',
        $_POST['token_formulario'] ?? null,
        $_POST['sitio_web'] ?? ''
    );

    if ($errorProteccion !== null) {
        $mensajeValidacion = 'No se pudo validar la solicitud. Recarga el formulario e inténtalo nuevamente.';
    } else {
        if (!validarNombre($nombre)) {
            $errores['nombre'] = 'Escribe un nombre válido de hasta 100 caracteres.';
        }
        if (!validarCorreo($correo) || strlen($correo) > 150) {
            $errores['correo'] = 'Escribe un correo electrónico válido de máximo 150 caracteres.';
        }
        if (!validarTelefono($telefono)) {
            $errores['telefono'] = 'Ingresa un teléfono mexicano de 10 dígitos, con prefijo +52 opcional.';
        }
        if ($perrito !== '' && (!preg_match('/^.{1,100}$/us', $perrito) || contieneSpam($perrito))) {
            $errores['perrito'] = 'El nombre del perrito debe tener hasta 100 caracteres y no incluir enlaces.';
        }
        if (!validarTextoPersonal($motivo)) {
            $errores['motivo'] = 'Escribe entre 10 y 1000 caracteres sin enlaces ni contenido sospechoso.';
        }

        if ($errores === []) {
            try {
                $consulta = $pdo->prepare(
                    'INSERT INTO solicitudes_adopcion
                        (nombre, correo, telefono, perrito, motivo)
                     VALUES
                        (:nombre, :correo, :telefono, :perrito, :motivo)'
                );
                $consulta->execute([
                    ':nombre' => $nombre,
                    ':correo' => $correo,
                    ':telefono' => $telefono,
                    ':perrito' => $perrito !== '' ? $perrito : null,
                    ':motivo' => $motivo,
                ]);

                $mensajeValidacion = 'Solicitud enviada correctamente. El comité revisará tus datos.';
                $validacionExitosa = true;
            } catch (PDOException $error) {
                error_log($error->getMessage());
                $mensajeValidacion = 'No se pudo guardar la solicitud. Inténtalo nuevamente más tarde.';
                $validacionExitosa = false;
            }
        } else {
            $mensajeValidacion = 'Revisa los campos marcados e inténtalo nuevamente.';
            $validacionExitosa = false;
        }
    }
}

$tokenFormulario = crearTokenFormulario('solicitud-adopcion-detalle');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopción responsable | Doggies en Acción 234</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <script src="../js/validaciones-formularios.js" defer></script>
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="../index.php">🐾 Doggies en Acción 234</a>
        <nav aria-label="Navegación principal">
            <a href="../index.php">Inicio</a>
            <a href="como_adoptar.php">Cómo adoptar</a>
            <a href="../perros.php">Perritos</a>
        </nav>
    </header>

    <main>
        <section class="seccion">
            <p class="etiqueta">Adopción responsable</p>
            <h1>Antes de adoptar</h1>
            <p>Adoptar es un compromiso. Considera estos puntos antes de iniciar tu solicitud:</p>

            <div class="requisitos">
                <article class="tarjeta">
                    <h2>Edad y responsabilidad</h2>
                    <p>La persona solicitante debe ser mayor de edad y poder hacerse responsable del cuidado del perrito.</p>
                </article>

                <article class="tarjeta">
                    <h2>Espacio y vivienda</h2>
                    <p>Debes contar con un espacio seguro y confirmar que las personas con quienes vives estén de acuerdo.</p>
                </article>

                <article class="tarjeta">
                    <h2>Tiempo y cuidados</h2>
                    <p>Los perros necesitan atención, alimento, ejercicio y cuidados veterinarios.</p>
                </article>

                <article class="tarjeta">
                    <h2>Compromiso a largo plazo</h2>
                    <p>La adopción implica cuidar al perrito durante toda su vida.</p>
                </article>
            </div>
        </section>

        <section class="seccion formulario" id="solicitud">
            <h2>Solicitud de adopción</h2>
            <p>Completa estos datos para que el comité pueda ponerse en contacto contigo.</p>

            <form method="post" data-validacion>
                <input type="hidden" name="token_formulario" value="<?= e($tokenFormulario) ?>">
                <div class="campo-honeypot" aria-hidden="true">
                    <label for="sitio_web">Deja este campo vacío</label>
                    <input id="sitio_web" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
                </div>

                <label for="nombre">Nombre completo</label>
                <input id="nombre" name="nombre" type="text" minlength="2" maxlength="100" autocomplete="name" data-validar-nombre value="<?= e($nombre) ?>" <?= isset($errores['nombre']) ? 'aria-invalid="true" aria-describedby="nombre-error"' : '' ?> required>
                <?php if (isset($errores['nombre'])): ?><small class="error-campo" id="nombre-error"><?= e($errores['nombre']) ?></small><?php endif; ?>

                <label for="correo">Correo electrónico</label>
                <input id="correo" name="correo" type="email" maxlength="150" autocomplete="email" value="<?= e($correo) ?>" <?= isset($errores['correo']) ? 'aria-invalid="true" aria-describedby="correo-error"' : '' ?> required>
                <?php if (isset($errores['correo'])): ?><small class="error-campo" id="correo-error"><?= e($errores['correo']) ?></small><?php endif; ?>

                <label for="telefono">Teléfono de contacto</label>
                <input id="telefono" name="telefono" type="tel" inputmode="tel" maxlength="20" autocomplete="tel" data-telefono-mx value="<?= e($telefono) ?>" <?= isset($errores['telefono']) ? 'aria-invalid="true" aria-describedby="telefono-error"' : '' ?> required>
                <?php if (isset($errores['telefono'])): ?><small class="error-campo" id="telefono-error"><?= e($errores['telefono']) ?></small><?php endif; ?>

                <label for="perrito">¿Qué perrito te interesa?</label>
                <input id="perrito" name="perrito" type="text" maxlength="100" data-texto-sin-spam value="<?= e($perrito) ?>" <?= isset($errores['perrito']) ? 'aria-invalid="true" aria-describedby="perrito-error"' : '' ?>>
                <?php if (isset($errores['perrito'])): ?><small class="error-campo" id="perrito-error"><?= e($errores['perrito']) ?></small><?php endif; ?>

                <label for="motivo">¿Por qué te gustaría adoptar?</label>
                <textarea id="motivo" name="motivo" rows="5" minlength="10" maxlength="1000" data-validar-texto-personal <?= isset($errores['motivo']) ? 'aria-invalid="true" aria-describedby="motivo-error"' : '' ?> required><?= e($motivo) ?></textarea>
                <?php if (isset($errores['motivo'])): ?><small class="error-campo" id="motivo-error"><?= e($errores['motivo']) ?></small><?php endif; ?>

                <button class="boton" type="submit">Validar datos</button>
            </form>

            <?php if ($mensajeValidacion !== ''): ?>
                <p class="mensaje" role="<?= $validacionExitosa ? 'status' : 'alert' ?>" aria-live="polite">
                    <?= htmlspecialchars($mensajeValidacion, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </section>
    </main>
<?php $rutaBase = '../'; require __DIR__ . '/../partes/pie.php'; ?>