<?php
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/admin/index.php')), '/');
$cookiePath = ($basePath === '' ? '' : $basePath) . '/';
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
$adminPassword = getenv('DOGGIES_ADMIN_PASSWORD');
$configuracionLista = is_string($adminPassword) && $adminPassword !== '';
$ahora = time();

if (
    !empty($_SESSION['admin_authenticated'])
    && isset($_SESSION['admin_last_activity'])
    && $ahora - (int) $_SESSION['admin_last_activity'] > 1800
) {
    unset($_SESSION['admin_authenticated'], $_SESSION['admin_last_activity']);
    $mensaje = 'La sesión administrativa expiró. Inicia sesión nuevamente.';
}
if (!empty($_SESSION['admin_authenticated'])) {
    $_SESSION['admin_last_activity'] = $ahora;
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

        if ($accion === 'login' && empty($_SESSION['admin_authenticated'])) {
            $ip = $_SERVER['REMOTE_ADDR'] ?? '';
            if (!$configuracionLista) {
                $mensaje = 'El acceso administrativo aún no está configurado en el servidor.';
            } elseif (!is_string($ip) || filter_var($ip, FILTER_VALIDATE_IP) === false) {
                $mensaje = 'No se pudo verificar la conexión. Inténtalo más tarde.';
            } else {
                $consulta = $pdo->prepare(
                    'SELECT intentos, ultimo_intento, bloqueado_hasta
                     FROM intentos_login
                     WHERE ip_address = :ip'
                );
                $consulta->execute([':ip' => $ip]);
                $registro = $consulta->fetch(PDO::FETCH_ASSOC) ?: null;
                $bloqueadoHasta = $registro && !empty($registro['bloqueado_hasta'])
                    ? strtotime((string) $registro['bloqueado_hasta'])
                    : false;

                if ($bloqueadoHasta !== false && $bloqueadoHasta > $ahora) {
                    http_response_code(429);
                    $mensaje = 'Demasiados intentos. Espera 15 minutos antes de volver a intentarlo.';
                } else {
                    $ultimaActividad = $registro && !empty($registro['ultimo_intento'])
                        ? strtotime((string) $registro['ultimo_intento'])
                        : false;
                    $intentos = $registro && $ultimaActividad !== false && $ahora - $ultimaActividad < 900
                        ? (int) $registro['intentos']
                        : 0;
                    $contrasenaIngresada = $_POST['contrasena'] ?? null;
                    $valida = is_string($contrasenaIngresada)
                        && strlen($contrasenaIngresada) <= 255
                        && hash_equals($adminPassword, $contrasenaIngresada);

                    if ($valida) {
                        $consulta = $pdo->prepare('DELETE FROM intentos_login WHERE ip_address = :ip');
                        $consulta->execute([':ip' => $ip]);
                        session_regenerate_id(true);
                        $_SESSION['admin_authenticated'] = true;
                        $_SESSION['admin_last_activity'] = $ahora;
                        $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
                        adminRedirigir('perros');
                    }

                    $intentos++;
                    $bloqueo = $intentos >= 5
                        ? date('Y-m-d H:i:s', $ahora + 900)
                        : null;
                    $consulta = $pdo->prepare(
                        'INSERT INTO intentos_login
                            (ip_address, intentos, ultimo_intento, bloqueado_hasta)
                         VALUES (:ip, :intentos, NOW(), :bloqueo)
                         ON DUPLICATE KEY UPDATE
                            intentos = :intentos_actualizados,
                            ultimo_intento = NOW(),
                            bloqueado_hasta = :bloqueo_actualizado'
                    );
                    $consulta->execute([
                        ':ip' => $ip,
                        ':intentos' => $intentos,
                        ':bloqueo' => $bloqueo,
                        ':intentos_actualizados' => $intentos,
                        ':bloqueo_actualizado' => $bloqueo,
                    ]);
                    http_response_code($intentos >= 5 ? 429 : 401);
                    $mensaje = $intentos >= 5
                        ? 'Demasiados intentos. Espera 15 minutos antes de volver a intentarlo.'
                        : 'La contraseña no es correcta.';
                }
            }
        } elseif (!empty($_SESSION['admin_authenticated']) && $accion === 'logout') {
            unset($_SESSION['admin_authenticated'], $_SESSION['admin_last_activity']);
            session_regenerate_id(true);
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
            $_SESSION['admin_flash'] = 'Sesión administrativa cerrada.';
            adminRedirigir();
        } elseif (!empty($_SESSION['admin_authenticated'])) {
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

                if ($accion === 'estado_solicitud') {
                    $id = adminCampo($_POST, 'id_solicitud');
                    $estado = adminCampo($_POST, 'estado');
                    if (
                        !ctype_digit($id)
                        || (int) $id < 1
                        || !in_array($estado, ['Pendiente', 'Aprobada', 'Rechazada'], true)
                    ) {
                        throw new InvalidArgumentException('El estado de la solicitud no es válido.');
                    }
                    $consulta = $pdo->prepare(
                        'UPDATE solicitudes_adopcion SET estado = :estado WHERE id_solicitud = :id'
                    );
                    $consulta->execute([':estado' => $estado, ':id' => (int) $id]);
                    $_SESSION['admin_flash'] = 'Estado de solicitud actualizado.';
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
            $mensaje = 'Inicia sesión como administrador para continuar.';
        }
    }
}

$autenticado = !empty($_SESSION['admin_authenticated']);
$perros = [];
$donaciones = [];
$solicitudes = [];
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
            <p>Ingresa la contraseña administrativa para gestionar perros, solicitudes y donativos.</p>
            <?php if ($mensaje !== ''): ?><p class="notice notice--error" role="alert"><?= adminE($mensaje) ?></p><?php endif; ?>
            <?php if (!$configuracionLista): ?>
                <p class="notice notice--error" role="alert">
                    El administrador debe configurar <code>DOGGIES_ADMIN_PASSWORD</code> en el entorno del servidor y reiniciar Apache.
                </p>
            <?php else: ?>
                <form method="post" class="stack-form">
                    <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                    <input type="hidden" name="accion" value="login">
                    <label for="contrasena">Contraseña de administrador</label>
                    <input id="contrasena" name="contrasena" type="password" maxlength="255" autocomplete="current-password" required>
                    <button class="button" type="submit">Entrar al panel</button>
                </form>
            <?php endif; ?>
        </section>
    <?php else: ?>
        <section class="admin-intro">
            <p class="eyebrow">Panel privado</p>
            <h1>Gestión de Doggies en Acción 234</h1>
            <p>Los cambios se guardan en la base de datos y se reflejan en el sitio.</p>
        </section>

        <?php if ($mensaje !== ''): ?><p class="notice" role="status"><?= adminE($mensaje) ?></p><?php endif; ?>

        <nav class="admin-nav" aria-label="Secciones de administración">
            <a href="#perros">Perritos</a>
            <a href="#solicitudes">Solicitudes de adopción</a>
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
            <?php if ($solicitudes === []): ?><p>No hay solicitudes de adopción.</p><?php endif; ?>
            <?php foreach ($solicitudes as $solicitud): ?>
                <article class="admin-card">
                    <h3><?= adminE($solicitud['nombre']) ?> · <?= adminE($solicitud['perrito'] ?: 'Sin perrito especificado') ?></h3>
                    <p><?= adminE($solicitud['correo']) ?> · <?= adminE($solicitud['telefono']) ?></p>
                    <p><?= nl2br(adminE($solicitud['motivo'])) ?></p>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="csrf_token" value="<?= adminE($csrf) ?>">
                        <input type="hidden" name="accion" value="estado_solicitud">
                        <input type="hidden" name="id_solicitud" value="<?= (int) $solicitud['id_solicitud'] ?>">
                        <label for="estado-solicitud-<?= (int) $solicitud['id_solicitud'] ?>">Estado</label>
                        <select id="estado-solicitud-<?= (int) $solicitud['id_solicitud'] ?>" name="estado">
                            <?php foreach ($opcionesEstadoSolicitud as $estado): ?>
                                <option value="<?= adminE($estado) ?>"<?= $solicitud['estado'] === $estado ? ' selected' : '' ?>><?= adminE($estado) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button class="button" type="submit">Actualizar estado</button>
                    </form>
                </article>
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
