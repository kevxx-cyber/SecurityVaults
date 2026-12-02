# Seguridad de la aplicación — SecurityVaults

Este documento separa las protecciones ya preparadas de las que deben terminarse antes de publicar.

## Ya preparado en el código

- Web pública separada de lógica privada: el document root debe ser únicamente `public/`.
- Escape de texto HTML con `htmlspecialchars` mediante `sv_e()`.
- Token CSRF generado con `random_bytes()` y comparación con `hash_equals()`.
- Cookies de sesión `HttpOnly`, `SameSite=Lax`, `Secure` bajo HTTPS y modo estricto de sesión.
- Regeneración del identificador de sesión disponible en `sv_establish_authenticated_session()`.
- Control de rol en servidor mediante `sv_require_role()`.
- Cabeceras CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` y `Permissions-Policy`.
- PDO con excepciones, `utf8mb4` y consultas preparadas nativas.
- Los formularios de demo no almacenan datos ni transmiten contraseñas o flags.
- Las pantallas administrativas no muestran flags correctas ni contraseñas.

## Pendiente antes de producción

- La autenticación todavía no está conectada. No habilitar usuarios reales ni publicar páginas privadas mientras `APP_DEMO_MODE=true`.
- Implementar límites de intentos y pausas progresivas para login y recuperación.
- Validar todos los campos en PHP aunque exista validación HTML/JavaScript.
- Comprobar autorización por objeto: un alumno solo puede consultar y operar sobre sus propias sesiones y retos.
- Verificar CSRF en cada POST que cambie estado.
- Usar `password_hash()` y `password_verify()`; no almacenar contraseñas en texto claro.
- Guardar flags con cifrado autenticado del lado servidor y clave separada de GitHub y de la base de datos. No mostrar ni registrar flags correctas.
- Guardar credenciales de Proxmox fuera de `public/`, con un token limitado a las operaciones necesarias.
- No registrar contraseñas, cookies, tokens, flags ni datos sensibles en logs.
- Limitar tipo/tamaño de archivos si en el futuro se permiten subidas.
- Configurar HTTPS, renovación de certificados, copias de seguridad y monitorización.
- Revisar dependencias y actualizar PHP/MariaDB/Nginx antes de publicar.

## Regla de producción

En el `.env` privado del servidor:

```ini
APP_ENV=production
APP_DEBUG=false
APP_DEMO_MODE=false
```

No se debe cambiar a producción hasta que el login y los controles de autorización reales estén terminados y probados. Con el modo demo desactivado, las páginas privadas requieren una sesión con rol válido.
