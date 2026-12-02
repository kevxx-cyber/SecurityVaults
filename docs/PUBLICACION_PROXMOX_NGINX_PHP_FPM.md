# Preparación para publicar en Proxmox

## Arquitectura acordada

- VM 100 Ubuntu Server aloja Nginx, PHP/API y MariaDB en la misma máquina.
- PHP se conectará a MariaDB por `localhost`; no hace falta exponer 3306 a otras redes.
- Proxmox se utilizará para gestionar las máquinas temporales de laboratorio.
- El navegador no tendrá acceso directo a MariaDB ni a la API de Proxmox.
- Las tareas de configuración de Nginx y reglas de IPTables las realiza el compañero responsable.

## Requisitos para el servidor web

- El `root` de Nginx debe apuntar a la carpeta `public/`, nunca a la raíz del repositorio.
- Los archivos `src/`, `storage/`, `.env` y `sql/` no deben ser accesibles desde HTTP.
- Nginx debe enviar los `.php` a PHP-FPM mediante un socket o upstream local.
- Desactivar listado de directorios y denegar acceso a archivos ocultos, `.env`, copias, logs y ficheros SQL.
- Activar HTTPS para el dominio y redirigir HTTP a HTTPS.
- Configurar límites de petición y cabeceras de seguridad, revisando que no dupliquen las enviadas por PHP.
- Mantener PHP-FPM, Nginx y MariaDB actualizados.

## Configuración privada

Crear `.env` en la raíz del proyecto, fuera de `public/`, con valores reales del servidor. No subirlo a GitHub.

Para VM 100, la conexión prevista en Notion es local:

```ini
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=proyecto
DB_USERNAME=usuario_de_aplicacion
DB_PASSWORD=contraseña_privada
```

Los valores anteriores son nombres de ejemplo, no credenciales reales. El usuario de aplicación debe tener solo los permisos necesarios.

## Comprobaciones antes de abrir el dominio

- `APP_ENV=production`, `APP_DEBUG=false` y `APP_DEMO_MODE=false`.
- Login y recuperación terminados y probados.
- No existen rutas privadas sin autenticación y autorización.
- `public/` es el único directorio publicado.
- PDO conecta con la MariaDB local.
- Las operaciones Proxmox se ejecutan desde backend con token limitado.
- DNS del dominio, certificado HTTPS y reglas de red comprobados por el compañero responsable.
- Pruebas de copia de seguridad y restauración realizadas.

Este documento es una lista de requisitos para la integración. No contiene ni sustituye la configuración de Nginx o IPTables del compañero.
