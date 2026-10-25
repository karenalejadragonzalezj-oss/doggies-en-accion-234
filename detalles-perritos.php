<?php
$perritos = [
    "pinto" => [
        "nombre" => "Pinto",
        "imagen" => "img/pinto.jpg",
        "historia" => "Agrega aquí la historia de Pinto.",
        "edad" => "Agrega aquí su edad.",
        "tamaño" => "Agrega aquí su tamaño.",
        "personalidad" => "Describe aquí su personalidad.",
        "salud" => "Agrega aquí información sobre su salud y cuidados.",
        "hogar" => "Describe qué tipo de hogar necesita."
    ],
    "guero" => [
        "nombre" => "Güero",
        "imagen" => "img/guero.jpg",
        "historia" => "Agrega aquí la historia de Güero.",
        "edad" => "Agrega aquí su edad.",
        "tamaño" => "Agrega aquí su tamaño.",
        "personalidad" => "Describe aquí su personalidad.",
        "salud" => "Agrega aquí información sobre su salud y cuidados.",
        "hogar" => "Describe qué tipo de hogar necesita."
    ],
    "cafecito" => [
        "nombre" => "Cafecito",
        "imagen" => "img/cafecito.jpg",
        "historia" => "Agrega aquí la historia de Cafecito.",
        "edad" => "Agrega aquí su edad.",
        "tamaño" => "Agrega aquí su tamaño.",
        "personalidad" => "Describe aquí su personalidad.",
        "salud" => "Agrega aquí información sobre su salud y cuidados.",
        "hogar" => "Describe qué tipo de hogar necesita."
    ],
    "mazapan" => [
        "nombre" => "Mazapán",
        "imagen" => "img/mazapan.jpg",
        "historia" => "Agrega aquí la historia de Mazapán.",
        "edad" => "Agrega aquí su edad.",
        "tamaño" => "Agrega aquí su tamaño.",
        "personalidad" => "Describe aquí su personalidad.",
        "salud" => "Agrega aquí información sobre su salud y cuidados.",
        "hogar" => "Describe qué tipo de hogar necesita."
    ],
    "nose" => [
        "nombre" => "Nose",
        "imagen" => "img/nose.jpg",
        "historia" => "Agrega aquí la historia de Nose.",
        "edad" => "Agrega aquí su edad.",
        "tamaño" => "Agrega aquí su tamaño.",
        "personalidad" => "Describe aquí su personalidad.",
        "salud" => "Agrega aquí información sobre su salud y cuidados.",
        "hogar" => "Describe qué tipo de hogar necesita."
    ]
];

$id = $_GET["perrito"] ?? "";
$perrito = $perritos[$id] ?? null;

function escapar($texto) {
    return htmlspecialchars($texto, ENT_QUOTES, "UTF-8");
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $perrito ? escapar($perrito["nombre"]) : "Perrito no encontrado"; ?>
        · Doggies en Acción 234
    </title>
    <link rel="stylesheet" href="css/estilos.css?v=2">
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="index.php">🐾 Doggies en Acción 234</a>
        <a class="boton" href="index.php#perritos">Volver a los perritos</a>
    </header>

    <main>
        <section class="seccion">
            <?php if ($perrito): ?>
                <p class="etiqueta">Adopción responsable</p>
                <h1>Conoce a <?php echo escapar($perrito["nombre"]); ?></h1>

                <article class="tarjeta">
                    <div class="foto-perrito">
                        <img
                            src="<?php echo escapar($perrito["imagen"]); ?>"
                            alt="<?php echo escapar($perrito["nombre"]); ?>"
                        >
                    </div>

                    <p><strong>Su historia:</strong> <?php echo escapar($perrito["historia"]); ?></p>
                    <p><strong>Edad:</strong> <?php echo escapar($perrito["edad"]); ?></p>
                    <p><strong>Tamaño:</strong> <?php echo escapar($perrito["tamaño"]); ?></p>
                    <p><strong>Personalidad:</strong> <?php echo escapar($perrito["personalidad"]); ?></p>
                    <p><strong>Salud y cuidados:</strong> <?php echo escapar($perrito["salud"]); ?></p>
                    <p><strong>Hogar que necesita:</strong> <?php echo escapar($perrito["hogar"]); ?></p>

                    <a class="boton" href="adopcion.php">Quiero adoptar</a>
                </article>
            <?php else: ?>
                <h1>No encontramos a ese perrito</h1>
                <p>Vuelve a la lista y selecciona uno de nuestros perritos.</p>
                <a class="boton" href="index.php#perritos">Ver perritos</a>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <p>Doggies en Acción 234 · CBTis 234</p>
    </footer>
</body>
</html>