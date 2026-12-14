<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('e')) {
    function e($valor): string
    {
        return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
    }
}

$titulo = isset($titulo) ? $titulo . ' · Doggies en Acción 234' : 'Doggies en Acción 234';
$descripcion = $descripcion ?? 'Doggies en Acción 234: adopta un perrito, dona o ayuda a la comunidad del CBTis 234.';
$rutaScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$rutaBase = strpos($rutaScript, '/adoptar/') !== false ? '../' : '';

$rutaLogo = null;
foreach (['img/logo.png', 'img/logo.jpg', 'img/logo.webp', 'img/logo.svg'] as $candidato) {
    if (is_file(__DIR__ . '/../' . $candidato)) {
        $rutaLogo = $candidato;
        break;
    }
}

$menu = [
    'Adoptar' => [
        ['perros.php', '🐶', 'Ver perritos'],
        ['nuevos_integrantes.php', '🆕', 'Nuevos integrantes'],
        ['adoptar/como_adoptar.php', '📋', 'Cómo adoptar'],
        ['solicitud.php', '✍️', 'Iniciar solicitud'],
    ],
    'Ayudar' => [
        ['voluntariado.php', '🐾', 'Ser voluntario'],
        ['donar.php', '🎁', 'Donar'],
        ['plan-c.php', '🩺', 'Plan C'],
    ],
    'Comunidad' => [
        ['index.php#comentarios', '💬', 'Comentarios'],
        ['login/registro.php', '👤', 'Crear cuenta'],
    ],
];

$paginaActual = $paginaActualOverride ?? basename($_SERVER['SCRIPT_NAME'] ?? '');
$grupoAbierto = array_key_first($menu);

foreach ($menu as $nombreGrupo => $opciones) {
    foreach ($opciones as $opcion) {
        if (basename($opcion[0]) === $paginaActual) {
            $grupoAbierto = $nombreGrupo;
            break 2;
        }
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#292929">
    <meta name="description" content="<?= e($descripcion) ?>">
    <title><?= e($titulo) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($rutaBase) ?>css/estilos.css?v=9">
    <script src="<?= e($rutaBase) ?>js/validaciones-formularios.js" defer></script>
</head>
<body class="inicio">
    <a class="salto" href="#contenido">Saltar al contenido</a>
    <header class="encabezado">
        <div class="encabezado__interior">
            <a class="logo" href="<?= e($rutaBase) ?>index.php">
                <?php if ($rutaLogo !== null): ?>
                    <img class="logo__img" src="<?= e($rutaBase . $rutaLogo) ?>" alt="" width="44" height="44">
                <?php else: ?>
                    <span class="logo__emoji" aria-hidden="true">🐾</span>
                <?php endif; ?>
                <span>Doggies en Acción 234</span>
            </a>
            <div class="encabezado-acciones">
                <?php
                $rutaCuenta = isset($_SESSION['usuario_id'])
                    ? (($_SESSION['usuario_rol'] ?? '') === 'admin' ? $rutaBase . 'admin/index.php' : $rutaBase . 'login/dashboard.php')
                    : $rutaBase . 'login/login.php';
                $textoCuenta = isset($_SESSION['usuario_id']) ? 'Abrir mi cuenta' : 'Iniciar sesión';
                ?>
                <a class="inicio-sesion" href="<?= e($rutaCuenta) ?>" aria-label="<?= e($textoCuenta) ?>" title="<?= e($textoCuenta) ?>">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="8" r="3.5"></circle>
                        <path d="M5.5 20a6.5 6.5 0 0 1 13 0"></path>
                    </svg>
                </a>
                <div class="menu-contenedor">
                    <button class="menu-boton" type="button" aria-expanded="false" aria-controls="menu-principal">
                        <span>Menú</span>
                        <span class="menu-boton__barras" aria-hidden="true"></span>
                    </button>
                    <nav id="menu-principal" class="menu" aria-label="Navegación principal">
                        <?php foreach ($menu as $nombreGrupo => $opciones): ?>
                            <details class="menu__grupo"<?= $nombreGrupo === $grupoAbierto ? ' open' : '' ?>>
                                <summary class="menu__titulo"><?= e($nombreGrupo) ?></summary>
                                <?php foreach ($opciones as [$enlace, $icono, $texto]): ?>
                                    <a href="<?= e($rutaBase . $enlace) ?>"<?= basename($enlace) === $paginaActual ? ' aria-current="page"' : '' ?>>
                                        <span class="menu__icono" aria-hidden="true"><?= e($icono) ?></span>
                                        <?= e($texto) ?>
                                    </a>
                                <?php endforeach; ?>
                            </details>
                        <?php endforeach; ?>
                    </nav>
                </div>
            </div>
        </div>
    </header>