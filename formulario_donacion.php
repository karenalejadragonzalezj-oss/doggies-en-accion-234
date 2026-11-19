<?php
$titulo = 'Formulario de donación';
$descripcion = 'Registra una donación para apoyar a los perritos de Doggies en Acción 234.';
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
    $nombre = trim((string) ($_POST['nombre'] ?? ''));
    $apellidos = trim((string) ($_POST['apellidos'] ?? ''));
    $tipoDonacion = trim((string) ($_POST['tipo_donacion'] ?? ''));
    $otroInsumo = trim((string) ($_POST['otro_insumo'] ?? ''));

    if (
        $nombre === '' ||
        mb_strlen($nombre) > 100 ||
        $apellidos === '' ||
        mb_strlen($apellidos) > 100 ||
        !in_array($tipoDonacion, $tipoValido, true) ||
        ($tipoDonacion === 'Otros insumos' && ($otroInsumo === '' || mb_strlen($otroInsumo) > 150))
    ) {
        $mensaje = 'Por favor, completa todos los campos obligatorios con información válida.';
        $esError = true;
    } else {
        $mensaje = '¡Gracias, ' . e($nombre) . '! Hemos registrado tu intención de donar.';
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

        <form class="donacion-formulario__campos" method="post" action="formulario_donacion.php">
            <div class="donacion-formulario__campo">
                <label for="nombre">Nombre <span aria-hidden="true">*</span></label>
                <input type="text" id="nombre" name="nombre" maxlength="100"
                    autocomplete="given-name" placeholder="Escribe tu nombre"
                    value="<?= e($nombre) ?>" required>
            </div>

            <div class="donacion-formulario__campo">
                <label for="apellidos">Apellidos <span aria-hidden="true">*</span></label>
                <input type="text" id="apellidos" name="apellidos" maxlength="100"
                    autocomplete="family-name" placeholder="Escribe tus apellidos"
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