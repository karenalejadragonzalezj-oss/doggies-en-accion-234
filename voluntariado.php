<?php
$titulo = 'Voluntariado';
$descripcion = 'Conoce cómo puedes ayudar a los perritos y regístrate como voluntario de Doggies en Acción 234.';
$estadoRegistro = $_GET['registro'] ?? '';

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

        <form class="voluntariado__formulario" action="procesar_voluntariado.php" method="post">
            <div class="voluntariado__campo">
                <label for="nombre">Nombre completo</label>
                <input id="nombre" name="nombre" type="text" maxlength="100" autocomplete="name" required>
            </div>
            <div class="voluntariado__campo">
                <label for="correo">Correo electrónico</label>
                <input id="correo" name="correo" type="email" maxlength="150" autocomplete="email" required>
            </div>
            <div class="voluntariado__campo">
                <label for="telefono">Teléfono</label>
                <input id="telefono" name="telefono" type="tel" inputmode="numeric" pattern="[0-9]{10}"
                    maxlength="10" autocomplete="tel" aria-describedby="telefono-ayuda" required>
                <small id="telefono-ayuda">Escribe 10 dígitos, sin espacios ni guiones.</small>
            </div>
            <div class="voluntariado__campo">
                <label for="area">¿En qué actividad te gustaría ayudar?</label>
                <select id="area" name="area" required>
                    <option value="">Selecciona una actividad</option>
                    <option value="Paseos y convivencia">Paseos y convivencia</option>
                    <option value="Limpieza y bienestar">Limpieza y bienestar</option>
                    <option value="Apoyo en eventos">Apoyo en eventos</option>
                    <option value="Difusión y creatividad">Difusión y creatividad</option>
                    <option value="Otra o varias actividades">Otra o varias actividades</option>
                </select>
            </div>
            <div class="voluntariado__campo voluntariado__campo--completo">
                <label for="disponibilidad">¿Cuándo tienes disponibilidad?</label>
                <input id="disponibilidad" name="disponibilidad" type="text" maxlength="120"
                    placeholder="Ejemplo: sábados por la mañana" required>
            </div>
            <div class="voluntariado__campo voluntariado__campo--completo">
                <label for="experiencia">Cuéntanos un poco más <span>(opcional)</span></label>
                <textarea id="experiencia" name="experiencia" rows="4" maxlength="1000"
                    placeholder="¿Tienes experiencia, habilidades o algo más que quieras compartir?"></textarea>
            </div>
            <label class="voluntariado__consentimiento">
                <input type="checkbox" name="consentimiento" value="1" required>
                <span>Autorizo que se comuniquen conmigo para dar seguimiento a mi inscripción.</span>
            </label>
            <button class="boton voluntariado__enviar" type="submit">Enviar inscripción <span aria-hidden="true">🐾</span></button>
        </form>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
