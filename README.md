# Doggies en Acción 234

Sitio web responsivo para el refugio escolar Huellitas de Luz: catálogo de perritos, adopciones, donaciones y voluntariado.

## Iniciar el proyecto con XAMPP

1. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
2. Abre `http://localhost/phpmyadmin`.
3. En phpMyAdmin, selecciona **Importar**, elige `database/schema.sql` y pulsa **Importar**. El script crea la base `doggies234` y las tablas que utiliza el sitio, incluida `perros`.
4. Abre `http://localhost/doggies-en-accion-234/`.

En **Ayudar → Ser voluntario** puedes consultar las actividades disponibles e inscribirte. Las solicitudes se guardan en `solicitudes_voluntariado`; la tabla se crea automáticamente al conectar el sitio con la base de datos. También está incluida en `database/schema.sql` para instalaciones nuevas.

Si la base de datos ya existía antes de habilitar los comentarios, importa también `database/actualizar_comentarios.sql` desde phpMyAdmin. La página puede abrirse sin esa tabla, pero no podrá guardar comentarios hasta crearla.

La conexión predeterminada está configurada en `conexion.php` para MySQL local con el usuario `root` y contraseña vacía. Si tu configuración de MySQL es distinta, actualiza esos valores en ese archivo.

Si ya tenías instalada la base antes de agregar la ficha detallada de cada perrito, importa una sola vez `database/actualizar_detalles_perros.sql` desde phpMyAdmin. Los datos de salud y vacunación se muestran como no especificados hasta que los registres en la tabla `perros`.
