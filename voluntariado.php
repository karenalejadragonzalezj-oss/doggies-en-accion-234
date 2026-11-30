/*Voluntariado.php*/
<?php
require_once __DIR__ . '/adoptar/datos_validacion.php';
iniciarSesionFormulario();

$titulo = 'Voluntariado';
$descripcion = 'Conoce cómo puedes ayudar a los perritos y regístrate como voluntario de Doggies en Acción 234.';
$estadoRegistro = is_string($_GET['registro'] ?? null) ? $_GET['registro'] : '';
$flash = $_SESSION['_voluntariado_formulario'] ?? [];
unset($_SESSION['_voluntariado_formulario']);
$valores = is_array($flash['valores'] ?? null) ? $flash['valores'] : [];
$errores = is_array($flash['errores'] ?? null) ? $flash['errores'] : [];
$mensajeProteccion = is_string($flash['mensaje'] ?? null) ? $flash['mensaje'] : '';
$tokenFormulario = crearTokenFormulario('registro-voluntariado');

require __DIR__ . '/partes/encabezado.php';
?>
<main id="contenido" class="voluntariado">
    <section class="encabezado-pagina voluntariado__cabecera">
        <p class="etiqueta">CADA AYUDA CUENTA</p>
        <h1>Haz equipo por los perritos</h1>
        <p>
            Comparte un poco de tu tiempo y talento. Elige la actividad que más te guste;
            nuestro equipo se pondrá en contacto contigo para coordinar los detalles.
        </p>
    </section>

    <section class="seccion voluntariado__seccion" aria-labelledby="actividades-titulo">
        <div class="seccion__cabecera">
            <div>
                <p class="etiqueta">ENCUENTRA TU FORMA DE AYUDAR</p>
                <h2 id="actividades-titulo">Actividades de voluntariado</h2>
            </div>
        </div>
        <div class="voluntariado__tabla-contenedor">
            <table class="voluntariado__tabla">
                <caption>Opciones para apoyar el bienestar de los perritos</caption>
                <thead>
                    <tr>
                        <th scope="col">Actividad</th>
                        <th scope="col">¿Qué harás?</th>
                        <th scope="col">Ideal si te gusta...</th>
                        <th scope="col">Disponibilidad sugerida</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">Paseos y convivencia</th>
                        <td>Acompañar a los perritos durante sus paseos y ayudarles a socializar.</td>
                        <td>Estar al aire libre y convivir con animales.</td>
                        <td>1–2 horas por semana</td>
                    </tr>
                    <tr>
                        <th scope="row">Limpieza y bienestar</th>
                        <td>Apoyar con la limpieza de espacios y mantener agua y áreas de descanso en buenas condiciones.</td>
                        <td>Las actividades prácticas y el trabajo en equipo.</td>
                        <td>2 horas por semana</td>
                    </tr>
                    <tr>
                        <th scope="row">Apoyo en eventos</th>
                        <td>Colaborar en jornadas de adopción, colectas y actividades de la comunidad.</td>
                        <td>Organizar, comunicar y conocer personas.</td>
                        <td>Según el calendario de eventos</td>
                    </tr>
                    <tr>
                        <th scope="row">Difusión y creatividad</th>
                        <td>Ayudar a crear publicaciones, compartir historias y difundir a los perritos que buscan hogar.</td>
                        <td>Diseñar, escribir o usar redes sociales.</td>
                        <td>Flexible, desde casa</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="voluntariado__nota">
            Las actividades se coordinan con el equipo para cuidar la seguridad y el bienestar de todos.
        </p>
    </section>

    <section class="seccion voluntariado__seccion voluntariado__registro" id="registro" aria-labelledby="registro-titulo">
        <div class="voluntariado__intro">
            <p class="etiqueta">¡NOS ENCANTARÍA CONOCERTE!</p>
            <h2 id="registro-titulo">Inscríbete como voluntario</h2>
            <p>Déjanos tus datos y dinos cómo te gustaría participar. Nos pondremos en contacto contigo.</p>
        </div>

        <?php if ($estadoRegistro === 'ok'): ?>
            <p class="voluntariado__aviso voluntariado__aviso--ok" role="status">
                ¡Gracias por querer ayudar! Recibimos tu inscripción y pronto nos pondremos en contacto.
            </p>
        <?php elseif ($estadoRegistro === 'error'): ?>
            <p class="voluntariado__aviso voluntariado__aviso--error" role="alert">
                No pudimos guardar tu inscripción. Inténtalo nuevamente más tarde.
            </p>
        <?php elseif ($estadoRegistro === 'datos'): ?>
            <p class="voluntariado__aviso voluntariado__aviso--error" role="alert">
                Revisa tus datos: completa los campos obligatorios con información válida.
            </p>
        <?php endif; ?>
        <?php if ($mensajeProteccion !== ''): ?>
            <p class="voluntariado__aviso voluntariado__aviso--error" role="alert">
                <?= htmlspecialchars($mensajeProteccion, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="voluntariado__formulario" action="procesar_voluntariado.php" method="post" data-validacion>
            <input type="hidden" name="token_formulario" value="<?= htmlspecialchars($tokenFormulario, ENT_QUOTES, 'UTF-8') ?>">
            <div class="campo-honeypot" aria-hidden="true">
                <label for="sitio_web">Deja este campo vacío</label>
                <input id="sitio_web" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
            </div>
            <div class="voluntariado__campo">
                <label for="nombre">Nombre completo</label>
                <input id="nombre" name="nombre" type="text" minlength="2" maxlength="100" autocomplete="name" data-validar-nombre
                    value="<?= htmlspecialchars($valores['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    <?= isset($errores['nombre']) ? 'aria-invalid="true" aria-describedby="nombre-error"' : '' ?> required>
                <?php if (isset($errores['nombre'])): ?><small class="error-campo" id="nombre-error"><?= htmlspecialchars($errores['nombre'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            </div>
            <div class="voluntariado__campo">
                <label for="correo">Correo electrónico</label>
                <input id="correo" name="correo" type="email" maxlength="150" autocomplete="email"
                    value="<?= htmlspecialchars($valores['correo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    <?= isset($errores['correo']) ? 'aria-invalid="true" aria-describedby="correo-error"' : '' ?> required>
                <?php if (isset($errores['correo'])): ?><small class="error-campo" id="correo-error"><?= htmlspecialchars($errores['correo'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            </div>
            <div class="voluntariado__campo">
                <label for="telefono">Teléfono</label>
                <input id="telefono" name="telefono" type="tel" inputmode="numeric" pattern="[0-9]{10}" data-telefono-mx
                    maxlength="10" autocomplete="tel"
                    value="<?= htmlspecialchars($valores['telefono'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    aria-describedby="telefono-ayuda<?= isset($errores['telefono']) ? ' telefono-error' : '' ?>"
                    <?= isset($errores['telefono']) ? 'aria-invalid="true"' : '' ?> required>
                <small id="telefono-ayuda">Escribe 10 dígitos, sin espacios ni guiones.</small>
                <?php if (isset($errores['telefono'])): ?><small class="error-campo" id="telefono-error"><?= htmlspecialchars($errores['telefono'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            </div>
            <div class="voluntariado__campo">
                <label for="area">¿En qué actividad te gustaría ayudar?</label>
                <select id="area" name="area" <?= isset($errores['area']) ? 'aria-invalid="true" aria-describedby="area-error"' : '' ?> required>
                    <option value="">Selecciona una actividad</option>
                    <?php foreach (['Paseos y convivencia', 'Limpieza y bienestar', 'Apoyo en eventos', 'Difusión y creatividad', 'Otra o varias actividades'] as $area): ?>
                        <option value="<?= htmlspecialchars($area, ENT_QUOTES, 'UTF-8') ?>" <?= ($valores['area'] ?? '') === $area ? 'selected' : '' ?>><?= htmlspecialchars($area, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errores['area'])): ?><small class="error-campo" id="area-error"><?= htmlspecialchars($errores['area'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            </div>
            <div class="voluntariado__campo voluntariado__campo--completo">
                <label for="disponibilidad">¿Cuándo tienes disponibilidad?</label>
                <input id="disponibilidad" name="disponibilidad" type="text" minlength="2" maxlength="120" data-texto-sin-spam
                    placeholder="Ejemplo: sábados por la mañana"
                    value="<?= htmlspecialchars($valores['disponibilidad'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    <?= isset($errores['disponibilidad']) ? 'aria-invalid="true" aria-describedby="disponibilidad-error"' : '' ?> required>
                <?php if (isset($errores['disponibilidad'])): ?><small class="error-campo" id="disponibilidad-error"><?= htmlspecialchars($errores['disponibilidad'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            </div>
            <div class="voluntariado__campo voluntariado__campo--completo">
                <label for="experiencia">Cuéntanos un poco más <span>(opcional)</span></label>
                <textarea id="experiencia" name="experiencia" rows="4" minlength="10" maxlength="1000" data-validar-texto-personal
                    placeholder="¿Tienes experiencia, habilidades o algo más que quieras compartir?"
                    <?= isset($errores['experiencia']) ? 'aria-invalid="true" aria-describedby="experiencia-error"' : '' ?>><?= htmlspecialchars($valores['experiencia'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                <?php if (isset($errores['experiencia'])): ?><small class="error-campo" id="experiencia-error"><?= htmlspecialchars($errores['experiencia'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            </div>
            <label class="voluntariado__consentimiento">
                <input id="consentimiento" type="checkbox" name="consentimiento" value="1"
                    <?= ($valores['consentimiento'] ?? '') === '1' ? 'checked' : '' ?>
                    <?= isset($errores['consentimiento']) ? 'aria-invalid="true" aria-describedby="consentimiento-error"' : '' ?> required>
                <span>Autorizo que se comuniquen conmigo para dar seguimiento a mi inscripción.</span>
            </label>
            <?php if (isset($errores['consentimiento'])): ?><small class="error-campo" id="consentimiento-error"><?= htmlspecialchars($errores['consentimiento'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
            <button class="boton voluntariado__enviar" type="submit">Enviar inscripción <span aria-hidden="true">🐾</span></button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
