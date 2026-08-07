# Librería Horizonte

Portal académico de librería desarrollado con PHP, MySQL, PDO, HTML, CSS, JavaScript y Bootstrap 5. Permite consultar el catálogo completo, revisar el directorio de autores y almacenar mensajes enviados desde un formulario de contacto.

## Tecnologías

- PHP 8.1 o superior con `PDO` y `pdo_mysql`.
- MySQL 5.7, MySQL 8.x o una versión compatible de MariaDB.
- Bootstrap 5, CSS y JavaScript propios.
- Servidor web Apache, Nginx o el servidor integrado de PHP para desarrollo.

## Estructura

```text
assets/       Estilos y JavaScript del portal
config/       Conexión PDO y ejemplo de configuración local
database/     Dump original y migración de la tabla contacto
includes/     Funciones y estructura visual compartida
tests/        Pruebas unitarias e integración con MySQL
*.php         Páginas públicas del portal
```

## Instalación local

1. Crea la base de datos:

   ```sql
   CREATE DATABASE dblibreria;
   ```

2. Importa, en este orden:

   ```bash
   mysql -u TU_USUARIO -p dblibreria < "database/Base Datos Libreria.sql"
   mysql -u TU_USUARIO -p dblibreria < database/contacto.sql
   ```

   El dump original crea 22 autores y 18 títulos. `database/contacto.sql` agrega, sin modificar el dump, la tabla `contacto` con los campos `id`, `fecha`, `correo`, `nombre`, `asunto` y `comentario`.

3. Copia `config/database.local.example.php` como `config/database.local.php` y completa los datos de tu MySQL. El archivo local está excluido mediante `.gitignore`.

   También puedes configurar la conexión con las variables `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_CHARSET`, `DB_USER` y `DB_PASSWORD`.

4. Inicia el servidor desde la raíz del proyecto:

   ```bash
   php -S 127.0.0.1:8000
   ```

5. Abre `http://127.0.0.1:8000` en el navegador.

## Páginas y funciones

- `index.php`: presentación de la librería y estadísticas obtenidas mediante PDO.
- `libros.php`: 18 títulos ordenados alfabéticamente, con autoría, editorial, categoría, fecha y precio.
- `autores.php`: 22 autores ordenados por apellido y nombre.
- `contacto.php`: validación HTML, JavaScript y PHP; inserción preparada con PDO y redirección posterior al envío.
- Filtros instantáneos de libros y autores, contador de resultados y contador de caracteres.
- Diseño responsive, navegación por teclado, foco visible, estados vacíos y mensajes en español.

## Pruebas

Ejecuta las pruebas unitarias con:

```bash
php tests/run.php
```

Para incluir la integración MySQL, importa ambos archivos SQL en una base aislada llamada `dblibreria_test` y define estas variables antes de ejecutar el mismo comando:

```text
TEST_DB_DSN=mysql:host=127.0.0.1;port=3306;dbname=dblibreria_test;charset=utf8mb4
TEST_DB_USER=TU_USUARIO
TEST_DB_PASSWORD=TU_CONTRASENA
```

Las pruebas de integración insertan un contacto temporal y lo eliminan al finalizar. No las ejecutes contra una base de producción.

## Publicación en InfinityFree

1. Coloca las páginas PHP, `assets/`, `includes/`, `.user.ini` y `config/` directamente dentro de `htdocs`, sin una carpeta de proyecto adicional.
2. Conserva en `htdocs/config/` los archivos `database.php`, `database.local.php` y `.htaccess`. El archivo local contiene la configuración del deployment, está excluido de Git y no debe publicarse en GitHub. La regla de `.htaccess` bloquea el acceso HTTP directo a la carpeta sin impedir que PHP cargue su configuración internamente.
3. No vuelvas a importar la base de producción si el dump original y `database/contacto.sql` ya fueron cargados y validados.
4. Comprueba Inicio, Libros, Autores y Contacto; envía un mensaje de prueba y confirma el registro en MySQL.
5. Publica posteriormente el código fuente en GitHub sin `config/database.local.php` ni otras credenciales.

El portal no incluye autenticación, compras ni administración de contactos porque esas funciones no forman parte del alcance académico. El dump original contiene algunas relaciones de autor legacy con identificadores que no existen en `autores`; la consulta conserva esos libros y muestra “Sin autor asociado” cuando corresponde, sin modificar los datos suministrados. Las URL públicas del hosting y del código fuente deben obtenerse al publicar el proyecto en las cuentas elegidas.

El archivo `.user.ini` desactiva la visualización pública de errores y mantiene su registro cuando el hosting admite configuración PHP por directorio. Confirma estos valores desde el panel del proveedor antes de publicar.
