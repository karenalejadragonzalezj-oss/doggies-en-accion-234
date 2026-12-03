<?php
$solicitudActual = isset($solicitud) && is_array($solicitud) ? $solicitud : [];
$solicitudActual += [
    'nombre' => '',
    'correo' => '',
    'telefono' => '',
    'perrito' => '',
    'motivo' => '',
    'estado' => 'Pendiente',
];
$opcionesEstadoSolicitud = $opcionesEstadoSolicitud ?? ['Pendiente', 'Aprobada', 'Rechazada'];
?>
<label>Nombre
    <input name="nombre" maxlength="100" value="<?= adminE($solicitudActual['nombre']) ?>" required>
</label>
<label>Correo
    <input name="correo" type="email" maxlength="150" value="<?= adminE($solicitudActual['correo']) ?>" required>
</label>
<label>Teléfono
    <input name="telefono" type="tel" maxlength="20" value="<?= adminE($solicitudActual['telefono']) ?>" required>
</label>
<label>Perrito de interés
    <input name="perrito" maxlength="100" value="<?= adminE($solicitudActual['perrito']) ?>">
</label>
<label>Motivo
    <textarea name="motivo" minlength="10" maxlength="1000" rows="4" required><?= adminE($solicitudActual['motivo']) ?></textarea>
</label>
<label>Estado
    <select name="estado" required>
        <?php foreach ($opcionesEstadoSolicitud as $opcion): ?>
            <option value="<?= adminE($opcion) ?>"<?= $solicitudActual['estado'] === $opcion ? ' selected' : '' ?>><?= adminE($opcion) ?></option>
        <?php endforeach; ?>
    </select>
</label>
