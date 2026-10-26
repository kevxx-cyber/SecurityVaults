# SecurityVaults · Memoria del proyecto (M0379)

Plataforma web de laboratorios con retos: el usuario inicia sesión, elige un sistema (Ubuntu, Kali, Windows, Parrot u otros que añada el admin (miembros del grupo)), usa su máquina desde el navegador (Proxmox + NetBird + MySQL) y supera 5 retos. Estética oscura tipo Hack The Box, con base azul, blanco y negro.

Documentación completa pantalla a pantalla en Notion: https://app.notion.com/p/4023bc2c695a81b4a18ee1bd11fc62ee

## Semana 13-19 octubre · A2 Diseño de la aplicación web

### 1. Funcionalidades (¿Qué? ¿Cuándo? ¿Por qué?)
| Qué | Cuándo | Por qué |
|---|---|---|
| Login único con autodetección de rol | Al entrar | Redirigir a Dashboard (usuario) o Panel admin (admin) |
| Registro | Primera vez | Alta sin depender del admin (rol usuario) |
| Catálogo de sistemas | En el Dashboard | Elegir Ubuntu, Kali, Windows, Parrot u otros activos |
| Una máquina por sesión | Al solicitar | Controlar recursos de Proxmox |
| Acceso remoto con NetBird | Cuando la VM está lista | RDP o SSH desde el navegador, sin Apache ni clientes extra |
| Duración máxima 60 min | Durante la sesión | Cuenta atrás, aviso a 5 min y cierre automático |
| 5 retos por máquina | Al arrancar la VM | Uno por nivel (1 a 5) del sistema elegido |
| Puntuación | Al validar una flag | 10, 15, 20, 25 y 30 pts = 100 pts máx. por sistema |
| Pistas | Si el usuario se atasca | Cuestan 50 pts del saldo; 1 por reto |
| Mi progreso y ranking | Cuando quiera | Puntos por sistema, saldo, historial y top 5 |
| Observar sesión (admin) | Durante las sesiones | Ver retos, pistas y registro de actividad; conexión opcional a la VM por NetBird |
| Forzar cierre, cerrar web, bloquear | Abuso o fallo | Control del admin sobre cualquier usuario |
| Gestión de retos y sistemas (admin) | Antes de abrir | Crear retos (sistema + nivel) y activar sistemas con 5 niveles |

### 2. Reglas de negocio
- Los puntos de un reto salen de su nivel: 1 → 10, 2 → 15, 3 → 20, 4 → 25, 5 → 30. El nivel 5 es el más difícil y el que más puntos da.
- El máximo es 100 puntos por sistema. Repetir un sistema no suma puntos de retos ya resueltos.
- Puntos ganados (ranking) y saldo son distintos: saldo = puntos ganados − 50 por cada pista. Comprar pistas no baja en el ranking.
- Una pista cuesta 50 pts (configurable), se compra con confirmación, solo si el saldo es ≥ 50, y es una por reto.
- Un sistema solo se activa si tiene 5 retos activos, uno por nivel. Si hay varios del mismo nivel, la sesión sortea uno.
- Si el admin cierra la sesión o se agotan los 60 min, el usuario conserva los puntos ya conseguidos.
- Al terminar una sesión se borra la VM y su peer de NetBird, y la contraseña temporal deja de valer.

### 3. Entregables
- Diseño en draw.io (20 páginas): mapa del sitio, mapa de navegabilidad, navegabilidad explicada, funcionalidades y reglas, guía de estilo y medidas, 12 pantallas, estados, plan de pruebas y arquitectura.
- Archivo: `diseno/SecurityVaults_DEFINITIVO_v2.drawio` (subir a mano).
- Documentación en Notion: https://app.notion.com/p/4023bc2c695a81b4a18ee1bd11fc62ee
- Enlace a la herramienta online: _(añadir)_

### 4. Estilo y medidas
Tipografía: familia IBM Plex (Sans para títulos y texto, Mono para datos técnicos), con Arial como alternativa. Lienzo 1440 × 900 px.
| Uso | HEX |
|---|---|
| Fondo | #000000 |
| Paneles | #0B1220 |
| Paneles elevados | #121C30 |
| Bordes | #24324D |
| Azul acento | #2563EB |
| Texto | #FFFFFF |
| Texto secundario | #9AA7BD |
| Azul claro (admin) | #93C5FD |
| Error / cierre | #DC3C3C |

| Elemento | Medida |
|---|---|
| Ventana de pantalla | 900 × 700 |
| Panel de notas | 420 × 700 |
| Barra superior | 900 × 56 |
| Tarjeta de estado | 200 × 76 (o 270 × 76) |
| Tarjeta de sistema | 200 × 200 |
| Campo de texto | 360 × 40 |
| Botón principal | 360 × 44 |
| Fila de tabla | 820 × 50 |

Escala de fuentes (en el diseño en px y en la web en rem): título de página 26 px o 1,625 rem en Bold, título de pantalla 22 px o 1,375 rem en SemiBold, valor de tarjeta 20 px o 1,25 rem en SemiBold, bloque 14 px o 0,875 rem en SemiBold, botón 13 px o 0,8125 rem en SemiBold, cuerpo 12 px o 0,75 rem en Regular, auxiliar 11 px o 0,6875 rem en Regular, etiquetas 10 px o 0,625 rem en SemiBold. Los datos técnicos (flags, IP, contraseña temporal) van en IBM Plex Mono Regular. Las variables CSS están en `diseno/tokens.css`.

### 5. Arquitectura de infraestructura
- PVE-01 (Proxmox VE) con tres redes: vmbr0 (externa), vmbr1 (servicios) y vmbr2 (laboratorio).
- FW-01: VM Linux mínima como firewall/router; reenvía el 443 hacia nginx.
- SRV-01 (vmbr1): nginx + backend, MySQL (solo local) y servidor de control de NetBird (Management, Signal y Relay), autohospedado o NetBird Cloud (por decidir).
- TEMP-01 … TEMP-0N (vmbr2): una VM temporal por sesión, clonada de TPL-UBUNTU, TPL-KALI, TPL-WIN11 o TPL-PARROT, con agente NetBird y RDP/SSH activados. Cupo inicial: 1 sesión (dimensionamiento pendiente).
- Acceso del usuario: el backend crea en NetBird una clave de un solo uso y una política usuario → su VM; el usuario abre RDP o SSH con el cliente de navegador de NetBird.
- Política: el laboratorio solo habla con SRV-01 y solo para NetBird; el resto hacia servicios, administración y red del aula, bloqueado. Internet bloqueado. Los retos viven dentro de cada VM.
- Sin Apache: Guacamole se sustituye por NetBird.

### 6. Rutas
Usuario: /login · /registro · /dashboard · /progreso · /sesion/preparando · /sesion/activa · /sesion/finalizada
Admin: /admin · /admin/usuarios · /admin/observar · /admin/retos · /admin/retos/nuevo · /admin/sistemas

### 7. Plan de pruebas
1. Anónimo abre /dashboard → Login.
2. Anónimo se registra → rol usuario.
3. Usuario entra → Dashboard con 4 sistemas y duración máxima 60 min.
4. Elige Kali → sesión con los 5 retos de Kali y datos de conexión de NetBird.
5. Abre el escritorio (RDP) y la terminal (SSH) desde el navegador.
6. Pide 2.ª máquina → aviso.
7. Resuelve los 5 retos → 100 pts, sin pasar de 100.
8. Flag incorrecta → error y registro.
9. Pista con saldo ≥ 50 y con saldo < 50.
10. Pasan 60 min → cierre automático; la VM y su peer de NetBird desaparecen.
11. Usuario abre /admin → denegado.
12. Admin entra → Panel admin directo.
13. Admin supervisa la sesión (retos y registro) y se conecta por NetBird.
14. Admin fuerza cierre → el usuario ve el aviso.
15. Admin crea reto y activa sistema con 5 niveles.
16. Admin bloquea usuario.

## Estructura del repositorio
- `memoria/` documentación semanal
- `diseno/` drawio y tokens.css
- `codigo/` aplicación web
- `bd/` esquema SQL
