# SecurityVaults

SecurityVaults es una plataforma para practicar ciberseguridad en laboratorios aislados. Cada usuario podrá elegir un sistema, iniciar una sesión y resolver cinco retos sin afectar al trabajo de los demás.

La plataforma se apoyará en nuestra infraestructura de Proxmox. Las máquinas de prácticas serán temporales y se eliminarán al terminar la sesión para dejar libres los recursos.

## Cómo funcionará

- Cada usuario podrá registrarse e iniciar sesión.
- Desde la web podrá elegir un laboratorio disponible y solicitar su máquina.
- Cada laboratorio tendrá cinco retos.
- La duración prevista de una sesión será de 60 minutos.
- Al terminar, la máquina temporal se eliminará y se guardará el progreso del usuario.
- El administrador podrá gestionar usuarios, sistemas, retos y sesiones.

La forma en la que se mostrará el laboratorio desde la web todavía está pendiente de decidir y probar.

## Con qué lo estamos preparando

- **PHP** para la parte interna de la web.
- **HTML, CSS y JavaScript** para las pantallas.
- **Nginx** para publicar la aplicación.
- **MariaDB** para guardar usuarios, retos, sesiones y puntuaciones.
- **PDO** para conectar PHP con MariaDB.
- **Proxmox VE** para gestionar las máquinas de prácticas.
- **Git y GitHub** para guardar los cambios y continuar desde distintos ordenadores.

## Cómo está organizado

| Carpeta | Qué guardaremos aquí |
| --- | --- |
| `public/` | Las páginas y archivos que se pueden abrir desde el navegador. |
| `src/` | La parte interna de PHP: configuración, sesiones, servicios y controladores. |
| `sql/` | Los archivos para preparar y actualizar la base de datos MariaDB. |
| `diseño/` | Colores, tipografías y otros detalles del diseño. |
| `docs/` | Explicaciones y decisiones importantes del proyecto. |
| `storage/` | Archivos internos, como los registros de la aplicación. |
| `tests/` | Pruebas que vayamos creando. |

La estructura está preparada, pero todavía no significa que esas partes estén programadas.

## Diseño

El mockup y la explicación de las pantallas están en Notion. En GitHub guardamos los valores de diseño que reutilizaremos en la web, como los colores, las tipografías y algunas medidas.

- [Archivo de estilos: diseño/tokens.css](dise%C3%B1o/tokens.css)
- [Arquitectura del proyecto en Notion](https://app.notion.com/p/4223bc2c695a80a29559d65197c155d8)
- [Diseño y explicación de las pantallas](https://app.notion.com/p/d5a3bc2c695a82399ae1013cfaab249d)

## Estado del proyecto

Ahora estamos preparando el repositorio y la infraestructura. El router Debian y algunas máquinas base de Proxmox ya están creados; otros servicios siguen pendientes de configuración.

La web, la API y la integración con MariaDB todavía no están desarrolladas. Iremos añadiendo cada parte cuando esté preparada y comprobada.

## Trabajar desde distintos ordenadores

El repositorio es el punto común para continuar el proyecto desde casa o desde el instituto. Antes de empezar en otro ordenador, descargaremos los últimos cambios; cuando terminemos, guardaremos los nuestros y los subiremos a GitHub.

Para empezar, se puede clonar el repositorio con:

```bash
git clone https://github.com/kevxx-cyber/SecurityVaults.git
cd SecurityVaults
```

El archivo `.env.example` sirve como modelo de configuración. Las contraseñas, claves y archivos `.env` reales no se deben subir a GitHub.

---

Este README irá cambiando a medida que avancemos y comprobemos nuevas partes de SecurityVaults.
