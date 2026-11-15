<?php
$titulo = 'Donar';
$descripcion = 'Apoya a los perritos de Doggies en Acción 234 con alimento, medicinas, artículos o tu tiempo.';
require __DIR__ . '/partes/encabezado.php';
?>
<main id="contenido">
    <section class="encabezado-pagina">
        <h1>También puedes ayudar</h1>
        <p>No necesitas adoptar para hacer la diferencia.</p>
    </section>

    <section class="seccion">
        <div class="donar">
            <div>
                <h2>Lo que más usamos</h2>
                <ul class="lista-donar">
                    <li>Alimento para cachorros y adultos</li>
                    <li>Medicinas, vacunas y desparasitantes</li>
                    <li>Cobijas, camas y collares</li>
                    <li>Tiempo como voluntario para paseos y limpieza</li>
                </ul>
            </div>
            <div class="donar__accion">
                <p>Escríbenos y coordinamos la entrega.</p>
                <a class="boton" href="mailto:contacto@ejemplo.com?subject=Quiero%20colaborar">Quiero colaborar</a>
            </div>
        </div>
    </section>
</main>
<?php require __DIR__ . '/partes/pie.php'; ?>
