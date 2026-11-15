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
                <img class="detalle-perrito__foto" src="img/pinto.jpg" alt="Pepe, perrito del Plan C">
                <h2>Pepe</h2>
                <p>Pepe actualmente tiene gripe y necesita apoyo para sus cuidados.</p>
            </div>
            <div class="donar__accion">
                <p>¿Te gustaría apoyar a Pepe? Comunícate con uno de los encargados.</p>
                <a class="boton" href="https://wa.me/528673077218?text=Quiero%20apoyar%20a%20Pepe%20del%20Plan%20C" target="_blank" rel="noopener noreferrer">Quiero apoyar</a>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
