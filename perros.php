<?php
require_once __DIR__ . '/conexion.php';

$filtros = [];
$parametros = [];

$tamanosPermitidos = ['Pequeño', 'Mediano', 'Grande'];
$tamano = $_GET['tamano'] ?? '';

if (in_array($tamano, $tamanosPermitidos, true)) {
    $filtros[] = 'tamano = :tamano';
    $parametros[':tamano'] = $tamano;
}

$sexosPermitidos = ['Hembra', 'Macho'];
$sexo = $_GET['sexo'] ?? '';

if (in_array($sexo, $sexosPermitidos, true)) {
    $filtros[] = 'sexo = :sexo';
    $parametros[':sexo'] = $sexo;
}


$edadMinima = filter_input(INPUT_GET, 'edad_min', FILTER_VALIDATE_INT);
$edadMaxima = filter_input(INPUT_GET, 'edad_max', FILTER_VALIDATE_INT);

if ($edadMinima !== null && $edadMinima !== false && $edadMinima >= 0) {
    $filtros[] = 'edad >= :edad_min';
    $parametros[':edad_min'] = $edadMinima;
}

if ($edadMaxima !== null && $edadMaxima !== false && $edadMaxima >= 0) {
    $filtros[] = 'edad <= :edad_max';
    $parametros[':edad_max'] = $edadMaxima;
}

$sql = 'SELECT id_perro, nombre, edad, sexo, tamano
        FROM perros';

if ($filtros) {
    $sql .= ' WHERE ' . implode(' AND ', $filtros);
}

$sql .= ' ORDER BY nombre';

$consulta = $pdo->prepare($sql);

foreach ($parametros as $nombreParametro => $valor) {
    $tipo = is_int($valor) ? PDO::PARAM_INT : PDO::PARAM_STR;
    $consulta->bindValue($nombreParametro, $valor, $tipo);
}

$consulta->execute();
$perros = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perritos | Doggies en Acción 234</title>
    <link rel="stylesheet" href="css/estilos.css?v=2">
</head>
<body>
    <header class="encabezado">
        <a class="logo" href="index.php">🐾 Doggies en Acción 234</a>
        <nav aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="registro.php">Crear cuenta</a>
            <a href="perros.php">Buscar Perritos</a>
        </nav>
    </header>

    <main class="seccion">
        <h1>Perritos que buscan un hogar</h1>

        <form method="get">
            <label for="tamano">Tamaño:</label>
            <select id="tamano" name="tamano">
                <option value="">Todos</option>
                <option value="Pequeño" <?= $tamano === 'Pequeño' ? 'selected' : '' ?>>Pequeño</option>
                <option value="Mediano" <?= $tamano === 'Mediano' ? 'selected' : '' ?>>Mediano</option>
                <option value="Grande" <?= $tamano === 'Grande' ? 'selected' : '' ?>>Grande</option>
            </select>

            <label for="sexo">Sexo:</label>
            <select id="sexo" name="sexo">
                <option value="">Todos</option>
                <option value="Hembra" <?= $sexo === 'Hembra' ? 'selected' : '' ?>>Hembra</option>
                <option value="Macho" <?= $sexo === 'Macho' ? 'selected' : '' ?>>Macho</option>
            </select>

            <label for="edad_min">Edad mínima:</label>
            <input id="edad_min" type="number" name="edad_min" min="0"
                   value="<?= htmlspecialchars($_GET['edad_min'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <label for="edad_max">Edad máxima:</label>
            <input id="edad_max" type="number" name="edad_max" min="0"
                   value="<?= htmlspecialchars($_GET['edad_max'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

            <button class="boton" type="submit">Filtrar</button>
            <a href="perros.php">Limpiar filtros</a>
        </form>

        <?php if (!$perros): ?>
            <p>No se encontraron perritos con esos filtros.</p>
        <?php else: ?>
            <div class="tarjetas">
                <?php foreach ($perros as $perro): ?>
                    <article class="tarjeta">
                        <h2><?= htmlspecialchars($perro['nombre'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p>
                            Edad: <?= htmlspecialchars((string)($perro['edad'] ?? 'No especificada'), ENT_QUOTES, 'UTF-8') ?>
                            · <?= htmlspecialchars((string)($perro['sexo'] ?? 'No especificado'), ENT_QUOTES, 'UTF-8') ?>
                            · <?= htmlspecialchars((string)($perro['tamano'] ?? 'No especificado'), ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>