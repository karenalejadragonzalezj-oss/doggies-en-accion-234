<?php
$titulo = 'Plan C';
$descripcion = 'Conoce el Plan C de Doggies en Acción 234, enfocado en apoyar a perritos con un estado de salud delicado.';
require __DIR__ . '/partes/encabezado.php';
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <h1>Plan C</h1>
        <p>Un espacio para apoyar a perritos que necesitan cuidados especiales.</p>
    </section>

    <section class="seccion">
        <div class="donar">
            <div>
                <h2>Ayuda para quienes más lo necesitan</h2>
                <p>Cuando un perrito atraviesa un estado de salud delicado, la atención y el acompañamiento pueden hacer una gran diferencia.</p>
                <p>Con el Plan C buscamos reunir apoyo para contribuir a sus cuidados, como consultas veterinarias, medicamentos y recuperación, de acuerdo con las necesidades de cada caso.</p>
            </div>
            <div class="donar__accion">
                <p>¿Te gustaría apoyar o conocer cómo ayudar? Escríbenos para coordinarnos.</p>
                <a class="boton" href="mailto:contacto@ejemplo.com?subject=Quiero%20apoyar%20el%20Plan%20C">Quiero apoyar</a>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
