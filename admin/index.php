<?php
$cookiePath = '/';
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $cookiePath,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

require_once __DIR__ . '/../conexion.php';
require_once __DIR__ . '/../adoptar/datos_validacion.php';

function adminE($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function adminCampo(array $post, string $key): string
{
    return is_string($post[$key] ?? null) ? trim($post[$key]) : '';
}

function adminLongitudValida(string $value, int $min, int $max): bool
{
    return preg_match('/^.{'.$min.','.$max.'}$/us', $value) === 1;
}

function adminRedirigir(string $ancla = ''): void
{
    header('Location: index.php' . ($ancla !== '' ? '#' . rawurlencode($ancla) : ''), true, 303);
    exit;
}

$mensaje = is_string($_SESSION['admin_flash'] ?? null) ? $_SESSION['admin_flash'] : '';
unset($_SESSION['admin_flash']);
$ahora = time();

$autenticado = false;
if (isset($_SESSION['usuario_id']) && filter_var($_SESSION['usuario_id'], FILTER_VALIDATE_INT) !== false) {
    try {
        $consulta = $pdo->prepare(
            "SELECT id_usuario, nombre, correo
             FROM usuarios
             WHERE id_usuario = :id AND activo = 1 AND LOWER(rol) = 'admin'
             LIMIT 1"
        );
        $consulta->execute([':id' => (int) $_SESSION['usuario_id']]);
        $usuarioAdmin = $consulta->fetch(PDO::FETCH_ASSOC);

        if ($usuarioAdmin) {
            if (
                isset($_SESSION['admin_last_activity'])
                && $ahora - (int) $_SESSION['admin_last_activity'] > 1800
            ) {
                unset($_SESSION['usuario_id'], $_SESSION['usuario_nombre'], $_SESSION['usuario_correo'], $_SESSION['usuario_rol'], $_SESSION['admin_last_activity']);
                session_regenerate_id(true);
                $mensaje = 'La sesión expiró. Inicia sesión nuevamente.';
            } else {
                $autenticado = true;
                $_SESSION['usuario_nombre'] = (string) $usuarioAdmin['nombre'];
                $_SESSION['usuario_correo'] = (string) $usuarioAdmin['correo'];
                $_SESSION['usuario_rol'] = 'admin';
                $_SESSION['admin_last_activity'] = $ahora;
            }
        } elseif (isset($_SESSION['usuario_id'])) {
            unset($_SESSION['admin_last_activity']);
        }
    } catch (PDOException $error) {
        error_log($error->getMessage());
        http_response_code(503);
        $mensaje = 'No se pudo validar tu acceso administrativo. Inténtalo más tarde.';
    }
}

if (!isset($_SESSION['admin_csrf'])) {
    $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['admin_csrf'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    if (!is_string($token) || !hash_equals($csrf, $token)) {
        http_response_code(400);
        $mensaje = 'La sesión del formulario venció. Recarga la página e inténtalo otra vez.';
    } else {
        $accion = adminCampo($_POST, 'accion');

        if ($autenticado && $accion === 'logout') {
            unset($_SESSION['usuario_id'], $_SESSION['usuario_nombre'], $_SESSION['usuario_correo'], $_SESSION['usuario_rol'], $_SESSION['admin_last_activity']);
            session_regenerate_id(true);
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
            $_SESSION['admin_flash'] = 'Sesión cerrada.';
            adminRedirigir();
        } elseif ($autenticado) {
            try {
                if ($accion === 'guardar_perro') {
                    $id = adminCampo($_POST, 'id_perro');
                    $nombre = adminCampo($_POST, 'nombre');
                    $edadTexto = adminCampo($_POST, 'edad');
                    $sexo = adminCampo($_POST, 'sexo');
                    $tamano = adminCampo($_POST, 'tamano');
                    $foto = adminCampo($_POST, 'foto');
                    $historia = adminCampo($_POST, 'historia');
                    $salud = adminCampo($_POST, 'salud');
                    $vacunasAplicadas = adminCampo($_POST, 'vacunas_aplicadas');
                    $vacunasFaltantes = adminCampo($_POST, 'vacunas_faltantes');
                    $necesidades = adminCampo($_POST, 'necesidades');
                    $estado = adminCampo($_POST, 'estado');
                    $edad = $edadTexto === '' ? null : filter_var($edadTexto, FILTER_VALIDATE_INT);
                    $opcionesEstado = ['Disponible', 'En proceso de adopción', 'Adoptado'];
                    $opcionesSexo = ['', 'Hembra', 'Macho'];
                    $opcionesTamano = ['', 'Pequeño', 'Mediano', 'Grande'];
                    $fotoValida = $foto === ''
                        || preg_match('/\A(?:[A-Za-z0-9_-]+\/)*[A-Za-z0-9_.-]+\.(?:jpe?g|png|webp|gif)\z/i', $foto) === 1;

                    if (
                        !validarNombre($nombre)
                        || ($edadTexto !== '' && ($edad === false || $edad < 0 || $edad > 40))
                        || !in_array($sexo, $opcionesSexo, true)
                        || !in_array($tamano, $opcionesTamano, true)
                        || !$fotoValida
                        || !in_array($estado, $opcionesEstado, true)
                        || !adminLongitudValida($historia, 0, 5000)
                        || !adminLongitudValida($salud, 0, 2000)
                        || !adminLongitudValida($vacunasAplicadas, 0, 2000)
                        || !adminLongitudValida($vacunasFaltantes, 0, 2000)
                        || !adminLongitudValida($necesidades, 0, 2000)
                    ) {
                        throw new InvalidArgumentException('Revisa los datos del perrito; algunos valores no son válidos.');
                    }

                    $datos = [
                        ':nombre' => $nombre,
                        ':edad' => $edad,
                        ':sexo' => $sexo !== '' ? $sexo : null,
                        ':tamano' => $tamano !== '' ? $tamano : null,
                        ':foto' => $foto !== '' ? $foto : null,
                        ':historia' => $historia !== '' ? $historia : null,
                        ':salud' => $salud !== '' ? $salud : null,
                        ':vacunas_aplicadas' => $vacunasAplicadas !== '' ? $vacunasAplicadas : null,
                        ':vacunas_faltantes' => $vacunasFaltantes !== '' ? $vacunasFaltantes : null,
                        ':necesidades' => $necesidades !== '' ? $necesidades : null,
                        ':estado' => $estado,
                    ];

                    if ($id === '') {
                        $consulta = $pdo->prepare(
                            'INSERT INTO perros
                                (nombre, edad, sexo, tamano, foto, historia, salud,
                                 vacunas_aplicadas, vacunas_faltantes, necesidades, estado)
                             VALUES
                                (:nombre, :edad, :sexo, :tamano, :foto, :historia, :salud,
                                 :vacunas_aplicadas, :vacunas_faltantes, :necesidades, :estado)'
                        );
                        $consulta->execute($datos);
                        $mensaje = 'Perrito agregado correctamente.';
                    } else {
                        if (!ctype_digit($id) || (int) $id < 1) {
                            throw new InvalidArgumentException('El identificador del perrito no es válido.');
                        }
                        $datos[':id_perro'] = (int) $id;
                        $consulta = $pdo->prepare(
                            'UPDATE perros SET
                                nombre = :nombre, edad = :edad, sexo = :sexo, tamano = :tamano,
                                foto = :foto, historia = :historia, salud = :salud,
                                vacunas_aplicadas = :vacunas_aplicadas,
                                vacunas_faltantes = :vacunas_faltantes,
                                necesidades = :necesidades, estado = :estado
                             WHERE id_perro = :id_perro'
                        );
                        $consulta->execute($datos);
                        $mensaje = 'Ficha y estado del perrito actualizados.';
                    }
                    $_SESSION['admin_flash'] = $mensaje;
                    adminRedirigir('perros');
                }

                if ($accion === 'eliminar_perro') {
                    $id = adminCampo($_POST, 'id_perro');
                    if (!ctype_digit($id) || (int) $id < 1) {
                        throw new InvalidArgumentException('El identificador del perrito no es válido.');
                    }
                    $consulta = $pdo->prepare('DELETE FROM perros WHERE id_perro = :id');
                    $consulta->execute([':id' => (int) $id]);
                    $_SESSION['admin_flash'] = 'Perrito eliminado.';
                    adminRedirigir('perros');
                }

                if ($accion === 'guardar_donativo') {
                    $id = adminCampo($_POST, 'id_donacion');
                    $nombre = adminCampo($_POST, 'nombre');
                    $apellido = adminCampo($_POST, 'apellido');
                    $tipo = adminCampo($_POST, 'tipo');
                    $detalle = adminCampo($_POST, 'detalle');
                    $estado = adminCampo($_POST, 'estado');
                    $tipoInterno = $tipo === 'Apoyo económico' ? 'Apoyo economico' : 'Insumos';

                    if (
                        !validarNombre($nombre)
                        || !validarNombre($apellido)
                        || !in_array($tipo, ['Apoyo económico', 'Insumos'], true)
                        || !in_array($estado, ['Pendiente', 'Recibida', 'Cancelada'], true)
                        || !adminLongitudValida($detalle, 0, 150)
                        || ($tipo === 'Insumos' && $detalle === '')
                    ) {
                        throw new InvalidArgumentException('Revisa los datos del donativo.');
                    }

                    $datos = [
                        ':nombre' => $nombre,
                        ':apellido' => $apellido,
                        ':tipo' => $tipoInterno,
                        ':detalle' => $detalle !== '' ? $detalle : null,
                        ':estado' => $estado,
                    ];

                    if ($id === '') {
                        $consulta = $pdo->prepare(
                            'INSERT INTO donaciones (nombre, apellido, Tipo_donacion, detalle, estado)
                             VALUES (:nombre, :apellido, :tipo, :detalle, :estado)'
                        );
                        $consulta->execute($datos);
                        $mensaje = 'Donativo registrado.';
                    } else {
                        if (!ctype_digit($id) || (int) $id < 1) {
                            throw new InvalidArgumentException('El identificador del donativo no es válido.');
                        }
                        $datos[':id_donacion'] = (int) $id;
                        $consulta = $pdo->prepare(
                            'UPDATE donaciones SET
                                nombre = :nombre, apellido = :apellido,
                                Tipo_donacion = :tipo, detalle = :detalle, estado = :estado
                             WHERE id_donacion = :id_donacion'
                        );
                        $consulta->execute($datos);
                        $mensaje = 'Donativo actualizado.';
                    }
                    $_SESSION['admin_flash'] = $mensaje;
                    adminRedirigir('donativos');
                }

                if ($accion === 'eliminar_donativo') {
                    $id = adminCampo($_POST, 'id_donacion');
                    if (!ctype_digit($id) || (int) $id < 1) {
                        throw new InvalidArgumentException('El identificador del donativo no es válido.');
                    }
                    $consulta = $pdo->prepare('DELETE FROM donaciones WHERE id_donacion = :id');
                    $consulta->execute([':id' => (int) $id]);
                    $_SESSION['admin_flash'] = 'Donativo eliminado.';
                    adminRedirigir('donativos');
                }

                if ($accion === 'guardar_comentario') {
                    $id = adminCampo($_POST, 'id_comentario');
                    $nombre = adminCampo($_POST, 'nombre_autor');
                    $texto = adminCampo($_POST, 'mensaje');
                    $valoracionTexto = adminCampo($_POST, 'valoracion');
                    $aprobadoTexto = adminCampo($_POST, 'aprobado');

                    if (
                        !ctype_digit($id)
                        || (int) $id < 1
                        || !adminLongitudValida($nombre, 1, 80)
                        || !adminLongitudValida($texto, 1, 500)
                        || !in_array($valoracionTexto, ['1', '2', '3', '4', '5'], true)
                        || !in_array($aprobadoTexto, ['0', '1'], true)
                    ) {
                        throw new InvalidArgumentException('Revisa los datos del comentario.');
                    }

                    $consulta = $pdo->prepare(
                        'UPDATE comentarios
                         SET nombre_autor = :nombre, mensaje = :mensaje,
                             valoracion = :valoracion, aprobado = :aprobado
                         WHERE id_comentario = :id'
                    );
                    $consulta->execute([
                        ':nombre' => $nombre,
                        ':mensaje' => $texto,
                        ':valoracion' => (int) $valoracionTexto,
                        ':aprobado' => (int) $aprobadoTexto,
                        ':id' => (int) $id,
                    ]);
                    $_SESSION['admin_flash'] = 'Comentario actualizado.';
                    adminRedirigir('comentarios');
                }

                if ($accion === 'eliminar_comentario') {
                    $id = adminCampo($_POST, 'id_comentario');
                    if (!ctype_digit($id) || (int) $id < 1) {
                        throw new InvalidArgumentException('El identificador del comentario no es válido.');
                    }
                    $consulta = $pdo->prepare('DELETE FROM comentarios WHERE id_comentario = :id');
                    $consulta->execute([':id' => (int) $id]);
                    $_SESSION['admin_flash'] = 'Comentario eliminado.';
                    adminRedirigir('comentarios');
                }

                if ($accion === 'guardar_solicitud') {
                    $id = adminCampo($_POST, 'id_solicitud');
                    $nombre = adminCampo($_POST, 'nombre');
                    $correo = adminCampo($_POST, 'correo');
                    $telefono = adminCampo($_POST, 'telefono');
                    $perrito = adminCampo($_POST, 'perrito');
                    $motivo = adminCampo($_POST, 'motivo');
                    $estado = adminCampo($_POST, 'estado');

                    if (
                        !validarNombre($nombre)
                        || !validarCorreo($correo)
                        || strlen($correo) > 150
                        || !validarTelefono($telefono)
                        || ($perrito !== '' && (!adminLongitudValida($perrito, 1, 100) || contieneSpam($perrito)))
                        || !validarTextoPersonal($motivo)
                        || !in_array($estado, ['Pendiente', 'Aprobada', 'Rechazada'], true)
                    ) {
                        throw new InvalidArgumentException('Revisa los datos de la solicitud; algunos valores no son válidos.');
                    }

                    $datos = [
                        ':nombre' => $nombre,
                        ':correo' => $correo,
                        ':telefono' => $telefono,
                        ':perrito' => $perrito !== '' ? $perrito : null,
                        ':motivo' => $motivo,
                        ':estado' => $estado,
                    ];

                    if ($id === '') {
                        $consulta = $pdo->prepare(
                            'INSERT INTO solicitudes_adopcion
                                (nombre, correo, telefono, perrito, motivo, estado)
                             VALUES
                                (:nombre, :correo, :telefono, :perrito, :motivo, :estado)'
                        );
                        $consulta->execute($datos);
                        $_SESSION['admin_flash'] = 'Solicitud registrada.';
                    } else {
                        if (!ctype_digit($id) || (int) $id < 1) {
                            throw new InvalidArgumentException('El identificador de la solicitud no es válido.');
                        }
                        $datos[':id_solicitud'] = (int) $id;
                        $consulta = $pdo->prepare(
                            'UPDATE solicitudes_adopcion SET
                                nombre = :nombre, correo = :correo, telefono = :telefono,
                                perrito = :perrito, motivo = :motivo, estado = :estado
                             WHERE id_solicitud = :id_solicitud'
                        );
                        $consulta->execute($datos);
                        $_SESSION['admin_flash'] = 'Solicitud actualizada.';
                    }
                    adminRedirigir('solicitudes');
                }

                if ($accion === 'eliminar_solicitud') {
                    $id = adminCampo($_POST, 'id_solicitud');
                    if (!ctype_digit($id) || (int) $id < 1) {
                        throw new InvalidArgumentException('El identificador de la solicitud no es válido.');
                    }
                    $consulta = $pdo->prepare('DELETE FROM solicitudes_adopcion WHERE id_solicitud = :id');
                    $consulta->execute([':id' => (int) $id]);
                    $_SESSION['admin_flash'] = 'Solicitud eliminada.';
                    adminRedirigir('solicitudes');
                }

                throw new InvalidArgumentException('La acción solicitada no es válida.');
            } catch (InvalidArgumentException $error) {
                $mensaje = $error->getMessage();
            } catch (PDOException $error) {
                error_log($error->getMessage());
                $mensaje = 'No se pudo guardar el cambio. Revisa la base de datos e inténtalo de nuevo.';
            }
        } else {
            http_response_code(403);
            $mensaje = 'Inicia sesión con una cuenta activa de administrador para continuar.';
        }
    }
}

$perros = [];
$donaciones = [];
$solicitudes = [];
$comentarios = [];
$errorComentarios = '';
if ($autenticado) {
    try {
        $perros = $pdo->query(
            'SELECT id_perro, nombre, edad, sexo, tamano, foto, historia, salud,
                    vacunas_aplicadas, vacunas_faltantes, necesidades, estado
             FROM perros ORDER BY creado_en DESC LIMIT 200'
        )->fetchAll(PDO::FETCH_ASSOC);
        $donaciones = $pdo->query(
            'SELECT id_donacion, nombre, apellido, Tipo_donacion, detalle, estado, creado_en
             FROM donaciones ORDER BY creado_en DESC LIMIT 200'
        )->fetchAll(PDO::FETCH_ASSOC);
        $solicitudes = $pdo->query(
            'SELECT id_solicitud, nombre, correo, telefono, perrito, motivo, estado, creada_en
             FROM solicitudes_adopcion ORDER BY creada_en DESC LIMIT 200'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $mensaje = 'No se pudieron cargar todos los registros. Revisa la base de datos.';
    }

    try {
        $comentarios = $pdo->query(
            'SELECT id_comentario, nombre_autor, mensaje, valoracion, aprobado, creado_en
             FROM comentarios ORDER BY aprobado ASC, creado_en DESC LIMIT 300'
        )->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        error_log($error->getMessage());
        $errorComentarios = 'No se pudieron cargar los comentarios. Verifica la conexión y la tabla de comentarios.';
    }
}

$opcionesEstadoPerro = ['Disponible', 'En proceso de adopción', 'Adoptado'];
$opcionesEstadoDonativo = ['Pendiente', 'Recibida', 'Cancelada'];
$opcionesEstadoSolicitud = ['Pendiente', 'Aprobada', 'Rechazada'];
$opcionesSexo = ['', 'Hembra', 'Macho'];
$opcionesTamano = ['', 'Pequeño', 'Mediano', 'Grande'];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administración | Doggies en Acción 234</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
<header class="admin-header">
    <a href="../index.php">🐾 Doggies en Acción 234</a>
    <?php if ($autenticado): ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
            <input type="hidden" name="accion" value="logout">
            <button type="submit" class="button button--muted">Cerrar sesión</button>
        </form>
    <?php endif; ?>
</header>

<main class="admin-main">
    <?php if (!$autenticado): ?>
        <section class="login-card">
            <p class="eyebrow">Acceso restringido</p>
            <h1>Administración</h1>
            <p>Para gestionar el panel, inicia sesión con una cuenta activa que tenga rol de administrador.</p>
            <?php if ($mensaje !== ''): ?><p class="notice notice--error" role="alert"><?= adminE($mensaje) ?></p><?php endif; ?>
            <a class="button" href="../login/login.php">Iniciar sesión</a>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <a href="../login/logout.php">Cerrar sesión</a>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="admin-intro">
            <p class="eyebrow">Panel privado</p>
            <h1>Gestión de Doggies en Acción 234</h1>
            <p>Sesión de <?= adminE($_SESSION['usuario_nombre'] ?? 'administrador') ?>. Los cambios se guardan en la base de datos.</p>
        </section>

        <?php if ($mensaje !== ''): ?><p class="notice" role="status"><?= adminE($mensaje) ?></p><?php endif; ?>

        <nav class="admin-nav" aria-label="Secciones de administración">
            <a href="#perros">Perritos</a>
            <a href="#solicitudes">Solicitudes de adopción</a>
            <a href="#comentarios">Comentarios</a>
            <a href="#donativos">Donativos</a>
        </nav>

        <section class="admin-section" id="perros">
            <h2>Perritos</h2>
            <details class="admin-card">
                <summary>Agregar un perrito</summary>
                <form method="post" class="admin-fields">
                    <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                    <input type="hidden" name="accion" value="guardar_perro">
                    <?php require __DIR__ . '/perro_campos.php'; ?>
                    <button class="button" type="submit">Guardar perrito</button>
                </form>
            </details>

            <?php foreach ($perros as $perro): ?>
                <details class="admin-card">
                    <summary><?= adminE($perro['nombre']) ?> · <?= adminE($perro['estado']) ?></summary>
                    <form method="post" class="admin-fields">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="guardar_perro">
                        <input type="hidden" name="id_perro" value="<?= (int) $perro['id_perro'] ?>">
                        <?php require __DIR__ . '/perro_campos.php'; ?>
                        <button class="button" type="submit">Guardar cambios</button>
                    </form>
                    <form method="post" class="inline-form" onsubmit="return confirm('¿Eliminar este perrito? Esta acción no se puede deshacer.');">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="eliminar_perro">
                        <input type="hidden" name="id_perro" value="<?= (int) $perro['id_perro'] ?>">
                        <button class="button button--danger" type="submit">Eliminar perrito</button>
                    </form>
                </details>
            <?php endforeach; ?>
            <?php if ($perros === []): ?><p>Aún no hay perritos registrados.</p><?php endif; ?>
        </section>

        <section class="admin-section" id="solicitudes">
            <h2>Solicitudes de adopción</h2>
            <details class="admin-card">
                <summary>Registrar una solicitud</summary>
                <form method="post" class="admin-fields">
                    <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                    <input type="hidden" name="accion" value="guardar_solicitud">
                    <?php $solicitud = []; ?>
                    <?php require __DIR__ . '/solicitud_campos.php'; ?>
                    <button class="button" type="submit">Guardar solicitud</button>
                </form>
            </details>
            <?php if ($solicitudes === []): ?><p>No hay solicitudes de adopción.</p><?php endif; ?>
            <?php foreach ($solicitudes as $solicitud): ?>
                <details class="admin-card">
                    <summary><?= adminE($solicitud['nombre']) ?> · <?= adminE($solicitud['perrito'] ?: 'Sin perrito especificado') ?> · <?= adminE($solicitud['estado']) ?></summary>
                    <form method="post" class="admin-fields">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="guardar_solicitud">
                        <input type="hidden" name="id_solicitud" value="<?= (int) $solicitud['id_solicitud'] ?>">
                        <?php require __DIR__ . '/solicitud_campos.php'; ?>
                        <button class="button" type="submit">Guardar cambios</button>
                    </form>
                    <form method="post" class="inline-form" onsubmit="return confirm('¿Eliminar esta solicitud? Esta acción no se puede deshacer.');">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="eliminar_solicitud">
                        <input type="hidden" name="id_solicitud" value="<?= (int) $solicitud['id_solicitud'] ?>">
                        <button class="button button--danger" type="submit">Eliminar solicitud</button>
                    </form>
                </details>
            <?php endforeach; ?>
        </section>

        <section class="admin-section" id="comentarios">
            <h2>Comentarios y valoraciones (<?= count($comentarios) ?>)</h2>
            <?php if ($errorComentarios !== ''): ?><p class="notice notice--error" role="alert"><?= adminE($errorComentarios) ?></p><?php endif; ?>
            <?php if ($comentarios === [] && $errorComentarios === ''): ?><p>No hay comentarios recibidos.</p><?php endif; ?>
            <?php foreach ($comentarios as $comentario): ?>
                <details class="admin-card">
                    <summary>
                        <?= adminE($comentario['nombre_autor']) ?> ·
                        <?= str_repeat('★', (int) $comentario['valoracion']) . str_repeat('☆', 5 - (int) $comentario['valoracion']) ?> ·
                        <?= (int) $comentario['aprobado'] === 1 ? 'Publicado' : 'Pendiente de revisión' ?>
                    </summary>
                    <form method="post" class="admin-fields">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="guardar_comentario">
                        <input type="hidden" name="id_comentario" value="<?= (int) $comentario['id_comentario'] ?>">
                        <label>Nombre
                            <input name="nombre_autor" maxlength="80" value="<?= adminE($comentario['nombre_autor']) ?>" required>
                        </label>
                        <label>Valoración
                            <select name="valoracion" required>
                                <?php for ($estrella = 1; $estrella <= 5; $estrella++): ?>
                                    <option value="<?= $estrella ?>"<?= (int) $comentario['valoracion'] === $estrella ? ' selected' : '' ?>><?= $estrella ?> <?= $estrella === 1 ? 'estrella' : 'estrellas' ?></option>
                                <?php endfor; ?>
                            </select>
                        </label>
                        <label>Comentario
                            <textarea name="mensaje" maxlength="500" rows="4" required><?= adminE($comentario['mensaje']) ?></textarea>
                        </label>
                        <label>Visibilidad
                            <select name="aprobado" required>
                                <option value="0"<?= (int) $comentario['aprobado'] === 0 ? ' selected' : '' ?>>Pendiente (oculto)</option>
                                <option value="1"<?= (int) $comentario['aprobado'] === 1 ? ' selected' : '' ?>>Publicado</option>
                            </select>
                        </label>
                        <button class="button" type="submit">Guardar comentario</button>
                    </form>
                    <form method="post" class="inline-form" onsubmit="return confirm('¿Eliminar este comentario? Esta acción no se puede deshacer.');">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="eliminar_comentario">
                        <input type="hidden" name="id_comentario" value="<?= (int) $comentario['id_comentario'] ?>">
                        <button class="button button--danger" type="submit">Eliminar comentario</button>
                    </form>
                </details>
            <?php endforeach; ?>
        </section>

        <section class="admin-section" id="donativos">
            <h2>Donativos</h2>
            <details class="admin-card">
                <summary>Registrar un donativo</summary>
                <form method="post" class="admin-fields">
                    <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                    <input type="hidden" name="accion" value="guardar_donativo">
                    <?php $donativo = ['nombre' => '', 'apellido' => '', 'Tipo_donacion' => 'Insumos', 'detalle' => '', 'estado' => 'Pendiente']; ?>
                    <?php require __DIR__ . '/donativo_campos.php'; ?>
                    <button class="button" type="submit">Guardar donativo</button>
                </form>
            </details>
            <?php if ($donaciones === []): ?><p>No hay donativos registrados todavía.</p><?php endif; ?>
            <?php foreach ($donaciones as $donativo): ?>
                <details class="admin-card">
                    <summary><?= adminE($donativo['nombre'] . ' ' . $donativo['apellido']) ?> · <?= adminE($donativo['estado']) ?></summary>
                    <form method="post" class="admin-fields">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="guardar_donativo">
                        <input type="hidden" name="id_donacion" value="<?= (int) $donativo['id_donacion'] ?>">
                        <?php require __DIR__ . '/donativo_campos.php'; ?>
                        <button class="button" type="submit">Guardar cambios</button>
                    </form>
                    <form method="post" class="inline-form" onsubmit="return confirm('¿Eliminar este registro de donativo?');">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="eliminar_donativo">
                        <input type="hidden" name="id_donacion" value="<?= (int) $donativo['id_donacion'] ?>">
                        <button class="button button--danger" type="submit">Eliminar donativo</button>
                    </form>
                </details>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
