<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="#inicio">🐾 Doggies en Acción 234</a>

        <nav aria-label="Navegación principal">
            <a href="registro.php">Crear cuenta</a>
            <a href="#perritos">Perritos</a>
            <a href="#proceso">Proceso</a>
            <a href="#donar">Donar</a>
            <a href="#comentarios">Comentarios</a>
        </nav>

        <a class="boton" href="adopcion.php">Quiero adoptar</a>
    </header>

    <main>
        <section class="portada" id="inicio">
            <div>
                <p class="etiqueta">Huellitas de Luz · CBTis 234</p>
                <h1>Encuentra a tu compañero de vida</h1>
                <p>
                    Conoce a los perritos que buscan un hogar y descubre
                    cómo puedes ayudar.
                </p>
                <a class="boton" href="#perritos">Ver perritos</a>
                <a class="boton boton-secundario" href="#donar">Quiero donar</a>
            </div>

            <div class="foto-portada" role="img" aria-label="Espacio para foto de un perrito">
                Aquí irá la foto principal
            </div>
        </section>

        <section class="seccion" id="perritos">
            <p class="etiqueta">Adopción responsable</p>
            <h2>Perritos que buscan un hogar</h2>

            <div class="tarjetas">
                <article class="tarjeta">
                    <div class="foto-perrito">Foto de Kira</div>
                    <h3>Kira</h3>
                    <p>Cachorra · Hembra · Juguetona</p>
                    <a href="adopcion.php">Conocer más</a>
                </article>

                <article class="tarjeta">
                    <div class="foto-perrito">Foto de Bruno</div>
                    <h3>Bruno</h3>
                    <p>Adulto · Macho · Tranquilo</p>
                    <a href="adopcion.php">Conocer más</a>
                </article>

                <article class="tarjeta">
                    <div class="foto-perrito">Foto de Rocco</div>
                    <h3>Rocco</h3>
                    <p>Joven · Macho · Cariñoso</p>
                    <a href="adopcion.php">Conocer más</a>
                </article>
            </div>
        </section>

        <section class="seccion bloque" id="proceso">
            <h2>¿Cómo adoptar?</h2>
            <p>1. Completa la solicitud · 2. Platicamos contigo · 3. Conoce a tu nuevo amigo</p>
            <a class="boton" href="adopcion.php">Iniciar solicitud</a>
        </section>

        <section class="seccion bloque" id="donar">
            <h2>También puedes ayudar</h2>
            <p>Apoya con alimento, medicinas o artículos para nuestros perritos.</p>
            <a class="boton" href="mailto:contacto@ejemplo.com">Quiero colaborar</a>
        </section>

        <section class="seccion bloque" id="comentarios">
            <h2>Comentarios de la comunidad</h2>
            <p>Pronto compartiremos aquí historias de adopción y apoyo.</p>
        </section>
    </main>

    <footer>
        <p>Doggies en Acción 234 · CBTis 234</p>
    </footer>
</body>
</html>