<?php
$usuarioRol = strtolower((string) ($usuario['rol'] ?? 'usuario'));
$usuarioActivo = (int) ($usuario['activo'] ?? 1);
?>
<label>Nombre
    <input type="text" value="<?= adminE($usuario['nombre'] ?? '') ?>" disabled>
</label>
<label>Correo
    <input type="email" value="<?= adminE($usuario['correo'] ?? '') ?>" disabled>
</label>
<label>Rol
    <select name="rol" required>
        <option value="usuario"<?= $usuarioRol === 'usuario' ? ' selected' : '' ?>>Usuario</option>
        <option value="voluntario"<?= $usuarioRol === 'voluntario' ? ' selected' : '' ?>>Voluntario</option>
        <option value="admin"<?= $usuarioRol === 'admin' ? ' selected' : '' ?>>Administrador</option>
    </select>
</label>
<label>Estado de la cuenta
    <select name="activo" required>
        <option value="1"<?= $usuarioActivo === 1 ? ' selected' : '' ?>>Activa</option>
        <option value="0"<?= $usuarioActivo === 0 ? ' selected' : '' ?>>Inactiva</option>
    </select>
</label>
