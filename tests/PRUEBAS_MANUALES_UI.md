# Pruebas manuales de interfaz

## Rutas de las pantallas

- [ ] `/` — landing
- [ ] `/login.php` — login
- [ ] `/registro.php` — registro y medidor visual de contraseña
- [ ] `/recuperar.php` — recuperación
- [ ] `/admin/dashboard.php` — panel administrador
- [ ] `/admin/sesion.php?id=1042` — observar sesión
- [ ] `/admin/usuarios.php` — búsqueda y bloqueo de ejemplo
- [ ] `/admin/retos.php` — cobertura de retos
- [ ] `/admin/reto-form.php` — formulario y puntos por nivel
- [ ] `/admin/sistemas.php` — catálogo de sistemas
- [ ] `/alumno/dashboard.php` — panel alumno y selección de sistema
- [ ] `/alumno/preparando.php` — preparación simulada
- [ ] `/alumno/sesion.php` — temporizador y retos
- [ ] `/alumno/finalizada.php` — resultado simulado
- [ ] `/alumno/progreso.php` — progreso e historial

## Ventanas emergentes

- [ ] Pantalla 16: forzar cierre desde el panel admin o detalle de sesión.
- [ ] Pantalla 17: bloquear usuario desde la lista.
- [ ] Pantalla 18: comprar pista desde la sesión.
- [ ] Pantalla 19: saldo insuficiente desde la sesión.
- [ ] Pantalla 20: finalizar sesión desde la sesión.
- [ ] Cerrar con Escape, botón cerrar y clic fuera.
- [ ] Navegar por modal con teclado.

## Seguridad y comportamiento

- [ ] Ver banner de demostración en modo local.
- [ ] Verificar que ningún botón afirma que ha creado/cerrado una VM o guardado datos.
- [ ] Comprobar que los formularios no guardan credenciales ni flags.
- [ ] Comprobar que `src/`, `storage/`, `.env` y `sql/` no son parte del document root.
- [ ] Confirmar que `diseño/tokens.css` no ha sido modificado.
- [ ] Confirmar que no se han sobrescrito README, SQL ni documentos existentes.
- [ ] Antes de producción: desactivar demo y completar login, permisos, CSRF, rate limiting, base de datos y Proxmox.
