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

## Administración

El panel privado está en `http://localhost/doggies-en-accion-234/admin/`. El enlace discreto también está en el pie del sitio. Permite crear, editar y eliminar fichas de perritos y donativos registrados, además de cambiar el estado de las solicitudes de adopción.

Configura la variable de entorno `DOGGIES_ADMIN_PASSWORD` en Windows con una contraseña larga y única (no la guardes en el repositorio) y reinicia Apache desde XAMPP para que la lea. Por ejemplo, puedes crear una variable de usuario desde PowerShell con `setx DOGGIES_ADMIN_PASSWORD "elige-una-clave-larga-y-unica"`; abre de nuevo el panel de XAMPP después de definirla. El acceso limita intentos fallidos por IP y la sesión administrativa expira tras 30 minutos de inactividad.

El formulario público registra una **intención de donación** para que el equipo pueda darle seguimiento; no procesa pagos ni confirma la recepción de dinero o artículos. Al abrir el sitio con la base existente, `conexion.php` añade las columnas de estado y detalle que necesita la gestión administrativa.
