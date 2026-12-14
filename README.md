# Doggies en Acción 234

Sitio web responsivo para el refugio escolar Huellitas de Luz: catálogo de perritos, adopciones, donaciones y voluntariado.

## Iniciar el proyecto con XAMPP

1. Inicia **Apache** y **MySQL** desde el panel de XAMPP.
2. Abre `http://localhost/phpmyadmin`.
3. En phpMyAdmin, crea y selecciona la base `doggies234` con cotejamiento `utf8mb4_unicode_ci`; luego selecciona **Importar**, elige `database/schema.sql` y pulsa **Importar**.
4. Abre `http://localhost/doggies-en-accion-234/`.

En **Ayudar → Ser voluntario** puedes consultar las actividades disponibles e inscribirte. Las solicitudes se guardan en `solicitudes_voluntariado`; la tabla se crea automáticamente al conectar el sitio con la base de datos. También está incluida en `database/schema.sql` para instalaciones nuevas.

Los comentarios y su columna de valoración se crean o actualizan automáticamente al conectar el sitio con la base existente; no necesitas importarlos manualmente desde phpMyAdmin.

La conexión local predeterminada usa MySQL en `localhost`, base `doggies234`, usuario `root` y contraseña vacía. Puedes cambiarla con las variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASSWORD`; en Render se configuran en **Environment**, no se guardan en el repositorio. `APP_ENV=production` evita que la aplicación intente crear o modificar tablas en cada visita.

Si ya tenías instalada la base antes de agregar la ficha detallada de cada perrito, importa una sola vez `database/actualizar_detalles_perros.sql` desde phpMyAdmin. Los datos de salud y vacunación se muestran como no especificados hasta que los registres en la tabla `perros`.

## Administración

El panel privado está en `http://localhost/doggies-en-accion-234/admin/`. Permite crear, editar y eliminar fichas de perritos, solicitudes de adopción y donativos registrados, además de actualizar sus estados. En **Comentarios** puedes revisar lo que envía la comunidad, editarlo, publicarlo u ocultarlo, y eliminarlo.

El panel requiere una cuenta activa con rol `admin`. Registra una cuenta desde `login/registro.php` y, desde phpMyAdmin como responsable de la base de datos, asígnale el rol (sustituye el correo por el de esa cuenta):

```sql
UPDATE usuarios
SET rol = 'admin', activo = 1
WHERE correo = 'admin@ejemplo.com';
```

Después inicia sesión desde `login/login.php`; las cuentas nuevas tienen rol `usuario` y no obtienen acceso administrativo automáticamente. El panel vuelve a comprobar en cada solicitud que la cuenta exista, esté activa y conserve el rol `admin`; la sesión administrativa expira tras 30 minutos de inactividad.

Los comentarios públicos incluyen una valoración de una a cinco estrellas y quedan pendientes hasta que el equipo los publique desde el panel. Al abrir el sitio con una base existente, `conexion.php` crea o actualiza automáticamente las tablas y columnas que requiere la aplicación; no hace falta editar la base de datos a mano.

El formulario público registra una **intención de donación** para que el equipo pueda darle seguimiento; no procesa pagos ni confirma la recepción de dinero o artículos. Al abrir el sitio con la base existente, `conexion.php` añade las columnas de estado y detalle que necesita la gestión administrativa.

## Preparación para Render

El proyecto incluye un `Dockerfile` para ejecutar PHP con Apache y PDO MySQL, y un `render.yaml` como punto de partida para crear el servicio web. Antes de desplegar, se necesita una base MySQL externa accesible desde Render. Crea la base en ese proveedor, importa `database/schema.sql` dentro de ella y configura en Render las variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` y `DB_PASSWORD`. No publiques esas credenciales en GitHub. Las tablas deben estar importadas antes de iniciar la aplicación en producción.

Las fotos actuales son archivos incluidos en `img/` o rutas guardadas en la base de datos; este proyecto no tiene carga de fotos desde el panel. Si luego se agrega esa función, se necesitará almacenamiento persistente externo para los archivos.

Para bases creadas antes de agregar los datos escolares al formulario de adopción, ejecuta una sola vez `database/actualizar_solicitudes_adopcion_escolares.sql` en la base seleccionada. Las instalaciones nuevas pueden importar `database/schema.sql` actualizado.
