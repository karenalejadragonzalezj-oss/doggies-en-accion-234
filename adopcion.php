<?php
require_once __DIR__ . '/datos_validacion.php';
require_once __DIR__ . '/conexion.php';

$nombre = '';
$correo = '';
$telefono = '';
$perrito = '';
$motivo = '';
$mensajeValidacion = '';
$validacionExitosa = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) && is_string($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $correo = isset($_POST['correo']) && is_string($_POST['correo']) ? trim($_POST['correo']) : '';
    $telefono = isset($_POST['telefono']) && is_string($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $perrito = isset($_POST['perrito']) && is_string($_POST['perrito']) ? trim($_POST['perrito']) : '';
    $motivo = isset($_POST['motivo']) && is_string($_POST['motivo']) ? trim($_POST['motivo']) : '';

    if (!empty($_POST['sitio_web'])) {
        $mensajeValidacion = 'Solicitud enviada de forma incorrecta.';
        $validacionExitosa = false;
    } else {
        $validarNombre = validarNombre($nombre);
        $validarCorreo = validarCorreo($correo);
        $validarTelefono = validarTelefono($telefono);
        $validarMotivo = validarTextoPersonal($motivo);
    if ($validarNombre && $validarCorreo && $validarTelefono && $validarMotivo) {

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
            ':perrito' => $perrito,
         ':motivo' => $motivo
        ]);

          $mensajeValidacion = 'Solicitud enviada correctamente.';
          $validacionExitosa = true;

        } catch (PDOException $error) {

           error_log($error->getMessage());

           $mensajeValidacion = $error->getMessage();
           $validacionExitosa = false;
        }
        }else {
            $mensajeValidacion = 'Revisá los datos ingresados: nombre, correo, teléfono y motivo deben ser válidos.';
            $validacionExitosa = false;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adopción responsable | Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="index.php">🐾 Doggies en Acción 234</a>
        <nav aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="index.php#perritos">Perritos</a>
            <a href="index.php#donar">Donar</a>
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

            <form method="post">
                <div aria-hidden="true" style="position: absolute; left: -10000px;">
                    <label for="sitio_web">Deja este campo vacío</label>
                    <input id="sitio_web" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
                </div>

                <label for="nombre">Nombre completo</label>
                <input id="nombre" name="nombre" type="text" minlength="2" maxlength="100" autocomplete="name" value="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="correo">Correo electrónico</label>
                <input id="correo" name="correo" type="email" maxlength="254" autocomplete="email" value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="telefono">Teléfono de contacto</label>
                <input id="telefono" name="telefono" type="tel" pattern="[\+0-9\s().-]{10,20}" title="Ingresa un teléfono mexicano de 10 dígitos, con prefijo +52 opcional." maxlength="20" autocomplete="tel" value="<?= htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8') ?>" required>

                <label for="perrito">¿Qué perrito te interesa?</label>
                <input id="perrito" name="perrito" type="text" maxlength="100" value="<?= htmlspecialchars($perrito, ENT_QUOTES, 'UTF-8') ?>">

                <label for="motivo">¿Por qué te gustaría adoptar?</label>
                <textarea id="motivo" name="motivo" rows="5" minlength="10" maxlength="1000" required><?= htmlspecialchars($motivo, ENT_QUOTES, 'UTF-8') ?></textarea>

                <button class="boton" type="submit">Validar datos</button>
            </form>

            <?php if ($mensajeValidacion !== ''): ?>
                <p class="mensaje" role="<?= $validacionExitosa ? 'status' : 'alert' ?>" aria-live="polite">
                    <?= htmlspecialchars($mensajeValidacion, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>
        </section>
    </main>
<?php require __DIR__ . '/partes/pie.php'; ?>