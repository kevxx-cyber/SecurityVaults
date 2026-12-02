# Implementación de pantallas y seguridad — SecurityVaults

## Referencia funcional

La implementación toma como referencia la página de Notion **«Diseño de la aplicación y explicación de las pantallas - mokup»** y la arquitectura documentada. El archivo `diseño/tokens.css` del proyecto se reutiliza sin modificar sus valores.

La integración de Figma no ha permitido leer las capas del archivo desde esta sesión por permisos de acceso. Por tanto, las páginas reproducen el recorrido, los textos funcionales y los elementos descritos en Notion, pero no se certifica una coincidencia píxel a píxel con el lienzo Figma.

## Mapa de las 20 pantallas

| N.º | Pantalla de Notion | Archivo / componente |
|---:|---|---|
| 1 | Landing del proyecto | `public/index.php` |
| 2 | Login | `public/login.php` |
| 3 | Registro | `public/registro.php` |
| 4 | Recuperar contraseña | `public/recuperar.php` |
| 5 | Dashboard administrador | `public/admin/dashboard.php` |
| 6 | Observar sesión | `public/admin/sesion.php` |
| 7 | Usuarios | `public/admin/usuarios.php` |
| 8 | Retos | `public/admin/retos.php` |
| 9 | Formulario de retos | `public/admin/reto-form.php` |
| 10 | Sistemas | `public/admin/sistemas.php` |
| 11 | Dashboard alumno | `public/alumno/dashboard.php` |
| 12 | Preparando máquina | `public/alumno/preparando.php` |
| 13 | Sesión activa | `public/alumno/sesion.php` |
| 14 | Sesión finalizada | `public/alumno/finalizada.php` |
| 15 | Mi progreso | `public/alumno/progreso.php` |
| 16 | Forzar cierre de máquina | Modal compartido, invocado desde el panel de administración |
| 17 | Bloquear usuario | Modal compartido, invocado desde usuarios |
| 18 | Comprar pista | Modal compartido, invocado desde sesión del alumno |
| 19 | Saldo insuficiente | Modal compartido, invocado desde sesión del alumno |
| 20 | Finalizar sesión | Modal compartido, invocado desde sesión del alumno |

## Qué está implementado ahora

- Las 15 pantallas principales tienen rutas PHP propias.
- Las cinco ventanas emergentes usan un componente modal común.
- El CSS reutiliza las variables del archivo `diseño/tokens.css`.
- JavaScript gestiona selección de sistemas, filtro de usuarios, indicador de contraseña, puntos por nivel, temporizador visual y ventanas emergentes.
- PHP dispone de carga de configuración privada, conexión PDO preparada, escape de salida, token CSRF, sesiones endurecidas y control de rol preparado.
- Los ejemplos de usuarios, sesiones, retos y sistemas están centralizados en `src/includes/demo-data.php`.

## Límites deliberados de esta entrega

Esta entrega es una **interfaz de demostración con base técnica preparada**, no la plataforma completa conectada. No realiza autenticación real, registro real, correo de recuperación, consultas MariaDB, compras de pistas, evaluación de flags ni operaciones en Proxmox. Las acciones se identifican como demostración y no deben presentarse como operaciones realizadas.

Los datos de `demo-data.php` son ficticios. Los estados de cobertura o disponibilidad no describen el estado real de las VMs.

## Seguridad aplicada en la base

1. `src/` y `storage/` quedan fuera de `public/`.
2. Las salidas dinámicas pasan por `sv_e()` para escapar HTML.
3. Se genera un token CSRF para formularios y se valida al recibir POST.
4. La sesión usa cookies HttpOnly, SameSite=Lax, modo estricto y Secure cuando la petición ya está bajo HTTPS.
5. Se añaden cabeceras CSP, X-Content-Type-Options, X-Frame-Options, Referrer-Policy y Permissions-Policy.
6. PDO está preparado para excepciones y consultas preparadas nativas (`ATTR_EMULATE_PREPARES=false`).
7. Los roles se comprueban en servidor mediante `sv_require_role()` cuando se desactiva el modo demo.
8. No se devuelven flags, contraseñas, credenciales ni direcciones de acceso ficticias.
9. No se incluyen secretos ni claves reales en el código.

## Trabajo obligatorio antes de publicar

- Desactivar `APP_DEMO_MODE` y finalizar login/registro/recuperación en PHP.
- Conectar cada pantalla a MariaDB respetando el esquema aprobado en Notion.
- Validar en servidor puntos, niveles, propiedad de sesión, saldo, permisos y estados; JavaScript solo mejora la interfaz.
- Aplicar limitación de intentos en login y recuperación, expiración y regeneración de sesión, y política de contraseñas.
- Proteger las flags con un mecanismo criptográfico de servidor y una clave fuera del repositorio; nunca enviar flags correctas al navegador ni a logs.
- Implementar auditoría de las acciones administrativas sin guardar secretos.
- Integrar Proxmox mediante token con privilegios mínimos, nunca desde el navegador.
- Probar eliminación de VMs, límites de concurrencia, errores y recuperación antes de habilitar sesiones reales.
- Revisar cabeceras, HTTPS, cookies y CSP con el dominio definitivo.

## Comprobación local

Desde la raíz del repositorio:

```powershell
& "D:\xampp\php\php.exe" -S localhost:8000 -t public
```

Abrir `http://localhost:8000/` y recorrer las rutas de la tabla anterior. El servidor local no necesita MariaDB para visualizar esta versión.
