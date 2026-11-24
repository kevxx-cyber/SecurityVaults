# Estructura del proyecto

Esta es la organización que vamos a seguir para que cada parte de SecurityVaults esté en su sitio. Está basada en lo que tenemos planteado para la aplicación.

| Carpeta | Uso |
| --- | --- |
| `public/` | Páginas y archivos que necesita el navegador. |
| `public/assets/` | Estilos, JavaScript e imágenes. |
| `src/config/` | Configuración y conexión con MariaDB. |
| `src/auth/` | Inicio de sesión, permisos y control de acceso. |
| `src/servicios/` | Funciones para trabajar con Proxmox, retos y sesiones. |
| `src/controladores/` | Reciben las acciones de la web y coordinan lo que debe hacerse. |
| `src/includes/` | Partes comunes de las páginas. |
| `sql/` | Tablas, datos iniciales, funciones, triggers, vistas y procedimientos de MariaDB. |
| `diseño/` | Referencias del diseño, colores y tipografías. |
| `storage/logs/` | Registros internos de la aplicación. |
| `tests/` | Pruebas del proyecto. |

## Una cosa importante

Solo lo que esté dentro de `public/` debe quedar accesible desde el navegador. La configuración privada, las claves y el resto del código se guardarán fuera de esa carpeta.

Por ahora hemos creado las carpetas para dejar el sitio preparado. Los archivos de la aplicación y de la base de datos se añadirán cuando empecemos a desarrollarlos y probarlos.
