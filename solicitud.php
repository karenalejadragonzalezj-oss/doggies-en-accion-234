<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de adopción | Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css?v=4">
</head>

<body>

    <header class="encabezado">
        <a class="logo" href="index.php">
            🐾 Doggies en Acción 234
        </a>

        <nav aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="index.php#perritos">Perritos</a>
            <a href="index.php#donar">Donar</a>
        </nav>
    </header>

    <main>
        <section class="seccion formulario formulario-solicitud">

            <div class="solicitud-cabecera">
                <span class="solicitud-icono">🐾</span>
                <p class="etiqueta">ADOPCIÓN RESPONSABLE</p>

                <h1>Solicitud de adopción</h1>

                <p class="descripcion-solicitud">
                    ¡Estás a un paso de darle un hogar a un nuevo amigo!
                    Completa tus datos para que nuestro comité pueda
                    revisar tu solicitud.
                </p>
            </div>

            <form action="procesar_solicitud.php" method="POST">

                <div class="campo-solicitud">
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre"
                        placeholder="Escribe tu nombre completo" required>
                </div>

                <div class="campo-solicitud">
                    <label for="grado">Grado</label>
                    <select id="grado" name="grado" required>
                        <option value="">Selecciona tu grado</option>
                        <option value="1">1°</option>
                        <option value="2">2°</option>
                        <option value="3">3°</option>
                        <option value="4">4°</option>
                        <option value="5">5°</option>
                        <option value="6">6°</option>
                    </select>
                </div>

                <div class="campo-solicitud">
                    <label for="grupo">Grupo</label>
                    <input type="text" id="grupo" name="grupo"
                        placeholder="Ejemplo: B" required>
                </div>

                <div class="campo-solicitud">
                    <label for="carrera">Carrera</label>
                    <select id="carrera" name="carrera" required>
                        <option value="">Selecciona tu carrera</option>
                        <option value="Programación">Programación</option>
                        <option value="Electrónica">Electrónica</option>
                        <option value="Ciberseguridad">Ciberseguridad</option>
                        <option value="Administración de Recursos Humanos">
                            Administración de Recursos Humanos
                        </option>
                        <option value="Construcción">Construcción</option>
                    </select>
                </div>

                <div class="campo-solicitud">
                    <label for="turno">Turno</label>
                    <select id="turno" name="turno" required>
                        <option value="">Selecciona tu turno</option>
                        <option value="Matutino">Matutino</option>
                        <option value="Vespertino">Vespertino</option>
                    </select>
                </div>

                <div class="campo-solicitud">
                    <label for="telefono">Número de teléfono</label>
                    <input type="tel" id="telefono" name="telefono"
                        placeholder="10 dígitos"
                        pattern="[0-9]{10}" maxlength="10" required>
                </div>

                <button class="boton boton-enviar-solicitud" type="submit">
                    Enviar solicitud 🐾
                </button>

            </form>

            <a href="adoptar/como_adoptar.php" class="boton regresar">
                Regresar a Como adoptar 
            </a>

        </section>
    </main>

    <footer>
        <p>Doggies en Acción 234 · CBTis 234</p>
    </footer>

</body>
</html>