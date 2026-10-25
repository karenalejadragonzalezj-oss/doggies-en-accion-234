<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css?v=2">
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
            <a href="perros.php">Buscar Perritos</a>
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
                    En Doggies en Accion 234, nos decidimos a crear un espacio para que los perritos que
                    necesitan un hogar puedan encontrarlo y para que la comunidad pueda ayudar a estos
                    pequeños amigos.
                </p>
                <a class="boton" href="#perritos">Ver perritos</a>
                <a class="boton boton-secundario" href="#donar">Quiero donar</a>
            </div>

            <div class="foto-portada">
                <img src="img/portada.jpg" alt="Perrito de Doggies en Acción 234">
            </div>
        </section>

        <section class="seccion" id="perritos">
            <p class="etiqueta">Adopción responsable</p>
            <h2>Perritos que buscan un hogar</h2>

            <div class="tarjetas">
                <article class="tarjeta">
                    <div class="foto-perrito">
                        <img src="img/pinto.jpg" alt="Pepe">
                    </div>
                    <h3>Pepe</h3>
                    <p>Conoce a Pepe y pregunta al comité por su historia.</p>
                    <dl class="detalles-perrito">
                        <dt>Tamaño</dt><dd>Grande</dd>
                        <dt>Edad</dt><dd>Por confirmar</dd>
                        <dt>Sexo</dt><dd>Macho</dd>
                    </dl>
                    <a class="boton" href="detalles-perritos.php?perrito=pinto" target="_blank" rel="noopener">Conocer más</a>
                </article>

                <article class="tarjeta">
                    <div class="foto-perrito">
                        <img src="img/guero.jpg" alt="Güero">
                    </div>
                    <h3>Güero</h3>
                    <p>Conoce a Güero y pregunta al comité por su historia.</p>
                    <dl class="detalles-perrito">
                        <dt>Tamaño</dt><dd>Grande</dd>
                        <dt>Edad</dt><dd>Por confirmar</dd>
                        <dt>Sexo</dt><dd>Macho</dd>
                    </dl>
                    <a class="boton" href="detalles-perritos.php?perrito=guero" target="_blank" rel="noopener">Conocer más</a>
                </article>

                <article class="tarjeta">
                    <div class="foto-perrito">
                        <img src="img/cafecito.jpg" alt="Cafecito">
                    </div>
                    <h3>Cafecito</h3>
                    <p>Conoce a Cafecito y pregunta al comité por su historia.</p>
                    <dl class="detalles-perrito">
                        <dt>Tamaño</dt><dd>Grande</dd>
                        <dt>Edad</dt><dd>Por confirmar</dd>
                        <dt>Sexo</dt><dd>Macho</dd>
                    </dl>
                    <a class="boton" href="detalles-perritos.php?perrito=cafecito" target="_blank" rel="noopener">Conocer más</a>
                </article>

                <article class="tarjeta">
                    <div class="foto-perrito">
                        <img src="img/mazapan.jpg" alt="Mazapán">
                    </div>
                    <h3>Mazapán</h3>
                    <p>Conoce a Mazapán y pregunta al comité por su historia.</p>
                    <dl class="detalles-perrito">
                        <dt>Tamaño</dt><dd>Mediano</dd>
                        <dt>Edad</dt><dd>Por confirmar</dd>
                        <dt>Sexo</dt><dd>Hembra</dd>
                    </dl>
                    <a class="boton" href="detalles-perritos.php?perrito=mazapan" target="_blank" rel="noopener">Conocer más</a>
                </article>

                <article class="tarjeta">
                    <div class="foto-perrito">
                        <img src="img/nose.jpg" alt="Bambi">
                    </div>
                    <h3>Bambi</h3>
                    <p>Conoce a Bambi y pregunta al comité por su historia.</p>
                    <dl class="detalles-perrito">
                        <dt>Tamaño</dt><dd>Mediano</dd>
                        <dt>Edad</dt><dd>Por confirmar</dd>
                        <dt>Sexo</dt><dd>Macho</dd>
                    </dl>
                    <a class="boton" href="detalles-perritos.php?perrito=nose" target="_blank" rel="noopener">Conocer más</a>
                </article>
            </div>
        </section>

        <section class="seccion bloque" id="proceso">
            <h2>¿Cómo adoptar?</h2>
            <p>
                1. Completa la solicitud ·
                2. Platicamos contigo ·
                3. Conoce a tu nuevo amigo
            </p>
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