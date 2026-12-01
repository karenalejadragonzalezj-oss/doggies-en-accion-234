<?php
$titulo = 'Formulario de donación';
$descripcion = 'Registra una donación para apoyar a los perritos de Doggies en Acción 234.';
require_once __DIR__ . '/adoptar/datos_validacion.php';
require_once __DIR__ . '/conexion.php';
iniciarSesionFormulario();

$tokenFormulario = crearTokenFormulario('donacion-publica');
require __DIR__ . '/partes/encabezado.php';

$mensaje = '';
$nombre = '';
$apellidos = '';
$tipoDonacion = '';
$otroInsumo = '';
$esError = false;
$tipoValido = [
    'Apoyo económico',
    'Alimento',
    'Medicinas',
    'Cobijas',
    'Jaulas',
    'Otros insumos',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = is_string($_POST['nombre'] ?? null) ? trim($_POST['nombre']) : '';
    $apellidos = is_string($_POST['apellidos'] ?? null) ? trim($_POST['apellidos']) : '';
    $tipoDonacion = is_string($_POST['tipo_donacion'] ?? null) ? trim($_POST['tipo_donacion']) : '';
    $otroInsumo = is_string($_POST['otro_insumo'] ?? null) ? trim($_POST['otro_insumo']) : '';
    $errorProteccion = validarProteccionFormulario(
        'donacion-publica',
        $_POST['token_formulario'] ?? null,
        $_POST['sitio_web'] ?? ''
    );

    if ($errorProteccion !== null) {
        $mensaje = 'No se pudo validar el formulario. Recárgalo e inténtalo nuevamente.';
        $esError = true;
    } elseif (
        !validarNombre($nombre)
        || !validarNombre($apellidos)
        || !in_array($tipoDonacion, $tipoValido, true)
        || ($tipoDonacion === 'Otros insumos'
            && ($otroInsumo === '' || !preg_match('/^.{1,150}$/us', $otroInsumo) || contieneSpam($otroInsumo)))
    ) {
        $mensaje = 'Por favor, completa todos los campos obligatorios con información válida.';
        $esError = true;
    } else {
        $tipoBase = $tipoDonacion === 'Apoyo económico' ? 'Apoyo economico' : 'Insumos';
        $detalle = $tipoDonacion === 'Otros insumos' ? $otroInsumo : $tipoDonacion;

        try {
            $consulta = $pdo->prepare(
                'INSERT INTO donaciones (nombre, apellido, Tipo_donacion, detalle)
                 VALUES (:nombre, :apellido, :tipo, :detalle)'
            );
            $consulta->execute([
                ':nombre' => $nombre,
                ':apellido' => $apellidos,
                ':tipo' => $tipoBase,
                ':detalle' => $detalle,
            ]);

            $mensaje = '¡Gracias, ' . e($nombre) . '! Registramos tu intención de donar.';
        } catch (PDOException $error) {
            error_log($error->getMessage());
            $mensaje = 'No pudimos registrar tu intención de donar. Inténtalo más tarde.';
            $esError = true;
        }
    }
}
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <p class="donaciones__etiqueta">Dona con amor</p>
        <h1>Formulario de donación</h1>
        <p>Ayuda a nuestros perritos compartiendo tus datos y el tipo de apoyo que deseas brindar.</p>
    </section>

    <section class="donacion-formulario" aria-labelledby="donacion-formulario-titulo">
        <div class="donacion-formulario__cabecera">
            <span class="donacion-formulario__icono" aria-hidden="true">🐾</span>
            <h2 id="donacion-formulario-titulo">Tus datos de donación</h2>
            <p>Los campos marcados con <span aria-hidden="true">*</span> son obligatorios.</p>
        </div>

        <?php if ($mensaje !== ''): ?>
            <p class="donacion-formulario__mensaje<?= $esError ? ' donacion-formulario__mensaje--error' : '' ?>"
                role="<?= $esError ? 'alert' : 'status' ?>"><?= $mensaje ?></p>
        <?php endif; ?>

        <form class="donacion-formulario__campos" method="post" action="formulario_donacion.php" data-validacion>
            <input type="hidden" name="token_formulario" value="<?= e($tokenFormulario) ?>">
            <div class="campo-honeypot" aria-hidden="true">
                <label for="sitio_web">Deja este campo vacío</label>
                <input type="text" id="sitio_web" name="sitio_web" tabindex="-1" autocomplete="off">
            </div>
            <div class="donacion-formulario__campo">
                <label for="nombre">Nombre <span aria-hidden="true">*</span></label>
                <input type="text" id="nombre" name="nombre" maxlength="100"
                    autocomplete="given-name" data-validar-nombre placeholder="Escribe tu nombre"
                    value="<?= e($nombre) ?>" required>
            </div>

            <div class="donacion-formulario__campo">
                <label for="apellidos">Apellidos <span aria-hidden="true">*</span></label>
                <input type="text" id="apellidos" name="apellidos" maxlength="100"
                    autocomplete="family-name" data-validar-nombre placeholder="Escribe tus apellidos"
                    value="<?= e($apellidos) ?>" required>
            </div>

            <div class="donacion-formulario__campo donacion-formulario__campo--completo">
                <label for="tipo_donacion">Tipo de donación <span aria-hidden="true">*</span></label>
                <select id="tipo_donacion" name="tipo_donacion" required>
                    <option value="">Selecciona una opción</option>
                    <?php foreach ($tipoValido as $tipo): ?>
                        <option value="<?= e($tipo) ?>"<?= $tipoDonacion === $tipo ? ' selected' : '' ?>>
                            <?= e($tipo) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="donacion-formulario__campo donacion-formulario__campo--completo"
                id="otro-insumo-campo"<?= $tipoDonacion === 'Otros insumos' ? '' : ' hidden' ?>>
                <label for="otro_insumo">Especifica el insumo <span aria-hidden="true">*</span></label>
                <input type="text" id="otro_insumo" name="otro_insumo" maxlength="150"
                    placeholder="Escribe qué insumo deseas donar"
                    value="<?= e($otroInsumo) ?>"<?= $tipoDonacion === 'Otros insumos' ? ' required' : '' ?>>
            </div>

            <button class="boton donacion-formulario__enviar" type="submit">
                Enviar donación <span aria-hidden="true">🎁</span>
            </button>
        </form>

        <script>
            (function () {
                var tipoDonacion = document.getElementById('tipo_donacion');
                var campoOtroInsumo = document.getElementById('otro-insumo-campo');
                var otroInsumo = document.getElementById('otro_insumo');

                function actualizarCampoOtroInsumo() {
                    var mostrar = tipoDonacion.value === 'Otros insumos';
                    campoOtroInsumo.hidden = !mostrar;
                    otroInsumo.required = mostrar;
                }

                tipoDonacion.addEventListener('change', actualizarCampoOtroInsumo);
                actualizarCampoOtroInsumo();
            })();
        </script>

        <a class="boton boton-secundario donacion-formulario__regresar" href="donar.php">
            Regresar a donaciones
        </a>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>