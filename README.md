"# Sistema de Gestión - Empresa Pública Municipal de Transito El Guabo"
## Descripción breve
Este sistema web está diseñado para la gestión de usuarios, permitiendo el inicio de sesión, actualización de datos, cambio de contraseña y administración de registros. Fue desarrollado para facilitar el control y la gestión de la información de los usuarios de la entidad.

## Requisitos
- *Lenguaje*: PHP
- *Base de datos*: MySQL
- *Servidor web*: Apache (se usa XAMPP/WAMP para el entorno local)
- *Versiones recomendadas*: PHP 7.4 o superior, MySQL 5.7 o superior

## Estructura de archivos
- index.html: Página principal y formulario de inicio
- login.html: Formulario de acceso al sistema
- conexion.php: Archivo de conexión con la base de datos
- guardar_usuario.php: Lógica para registrar nuevos usuarios
- editar.php: Modificación de datos de usuarios
- actualizar.php: Actualización de información
- cambiar_password.php: Cambio de contraseña
- borrar.php: Eliminación de registros
- mostrar_usuarios.php: Visualización de la lista de usuarios
- logout.php: Cierre de sesión

## Pasos para instalar y probar localmente
1. Descarga e instala *XAMPP* (incluye Apache, MySQL y PHP).
2. Coloca la carpeta del proyecto dentro de la carpeta htdocs de XAMPP (por ejemplo: C:\xampp\htdocs\EmpresaPublicaMunicipaldeTransito).
3. Inicia los servicios *Apache* y *MySQL* desde el panel de control de XAMPP.
4. Crea una base de datos en MySQL con el nombre que definas (ej: bd_transito).
5. Configura los datos de conexión en el archivo conexion.php (cambia el nombre de la base, usuario y contraseña según tu configuración).
6. Importa la estructura de la base de datos (si tienes el archivo SQL) o crea las tablas manualmente según los campos que uses.
7. Abre el navegador y escribe la dirección: http://localhost/EmpresaPublicaMunicipaldeTransito/index.html para acceder al sistema.

## Funcionalidades principales
- Inicio de sesión seguro
- Perfil de usuario: visualización y actualización de datos
- Cambio de contraseña con medidas de seguridad
- Administración de registros (crear, editar, eliminar)
- Manejo de sesiones en PHP para proteger el acceso
- Validaciones de formularios y cifrado de contraseñas
