# SecurityVaults · Memoria del proyecto (M0379)

Plataforma web de laboratorios con retos: el usuario inicia sesión, elige un sistema (Ubuntu, Kali, Windows, Parrot u otros que añada el admin), usa su máquina desde el navegador (Proxmox + Apache Guacamole + MySQL) y supera 5 retos. Estética oscura tipo Hack The Box, con base azul, blanco y negro.

## Semana 13-19 octubre · A2 Diseño de la aplicación web

### 1. Funcionalidades (¿Qué? ¿Cuándo? ¿Por qué?)
| Qué | Cuándo | Por qué |
|---|---|---|
| Login único con autodetección de rol | Al entrar | Redirigir a Dashboard (usuario) o Panel admin (admin) |
| Registro | Primera vez | Alta sin depender del admin (rol usuario) |
| Catálogo de sistemas | En el Dashboard | Elegir Ubuntu, Kali, Windows, Parrot u otros activos |
| Una máquina por sesión | Al solicitar | Controlar recursos de Proxmox |
| Duración máxima 60 min | Durante la sesión | Cuenta atrás, aviso a 5 min y cierre automático |
| 5 retos por máquina | Al arrancar la VM | Uno por nivel (1 a 5) del sistema elegido |
| Puntuación | Al validar una flag | 10, 15, 20, 25 y 30 pts = 100 pts máx. por sistema |
| Pistas | Si el usuario se atasca | Cuestan 50 pts del saldo; 1 por reto |
| Mi progreso y ranking | Cuando quiera | Puntos por sistema, saldo, historial y top 5 |
| Observar sesión (admin) | Durante las sesiones | Ver escritorio, retos, pistas y registro en solo lectura |
| Forzar cierre, cerrar web, bloquear | Abuso o fallo | Control del admin sobre cualquier usuario |
| Gestión de retos y sistemas (admin) | Antes de abrir | Crear retos (sistema + nivel) y activar sistemas con 5 niveles |

### 2. Reglas de negocio
- Los puntos de un reto salen de su nivel: 1 → 10, 2 → 15, 3 → 20, 4 → 25, 5 → 30. El nivel 5 es el más difícil y el que más puntos da.
- El máximo es 100 puntos por sistema. Repetir un sistema no suma puntos de retos ya resueltos.
- Puntos ganados (ranking) y saldo son distintos: saldo = puntos ganados − 50 por cada pista. Comprar pistas no baja en el ranking.
- Una pista cuesta 50 pts (configurable), se compra con confirmación, solo si el saldo es ≥ 50, y es una por reto.
- Un sistema solo se activa si tiene 5 retos activos, uno por nivel. Si hay varios del mismo nivel, la sesión sortea uno.
- Si el admin cierra la sesión o se agotan los 60 min, el usuario conserva los puntos ya conseguidos.

### 3. Entregables
- Diseño en draw.io: mapa del sitio, mapa de navegabilidad, navegabilidad explicada, funcionalidades y reglas, guía de estilo y medidas, 12 pantallas, estados, plan de pruebas y arquitectura.
- Archivos: `diseno/SecurityVaults_HTB_mockup.drawio`, `diseno/SecurityVaults_guia_estilo.drawio`, `diseno/SecurityVaults_arquitectura.drawio` (subir a mano).
- Enlace a la herramienta online: _(añadir)_

### 4. Estilo y medidas
Tipografía única: Helvetica (alternativa web: Arial). Lienzo 1440 × 900 px.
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

Escala de fuentes: 26 título de página, 22 título de pantalla, 20 valor de tarjeta, 14 bloque, 13 botón, 12 cuerpo, 11 auxiliar, 10 chips. Las variables CSS están en `diseno/tokens.css`.

### 5. Arquitectura de infraestructura
- PVE-01 (Proxmox VE) con tres redes: vmbr0 (externa), vmbr1 (servicios) y vmbr2 (laboratorio).
- FW-01: VM Linux mínima como firewall/router; reenvía el 443 hacia nginx.
- SRV-01 (vmbr1): nginx + backend, MySQL (solo local) y guacd.
- TEMP-01 … TEMP-0N (vmbr2): una VM temporal por sesión, clonada de TPL-UBUNTU, TPL-KALI, TPL-WIN11 o TPL-PARROT. Cupo inicial: 1 sesión (dimensionamiento pendiente).
- Política: el laboratorio no inicia conexiones hacia servicios, administración ni red del aula; Internet bloqueado. Los retos viven dentro de cada VM.

### 6. Rutas
Usuario: /login · /registro · /dashboard · /progreso · /sesion/preparando · /sesion/activa · /sesion/finalizada
Admin: /admin · /admin/usuarios · /admin/observar · /admin/retos · /admin/retos/nuevo · /admin/sistemas

### 7. Plan de pruebas
1. Anónimo abre /dashboard → Login.
2. Anónimo se registra → rol usuario.
3. Usuario entra → Dashboard con 4 sistemas y duración máxima 60 min.
4. Elige Kali → sesión con los 5 retos de Kali.
5. Pide 2.ª máquina → aviso.
6. Resuelve los 5 retos → 100 pts, sin pasar de 100.
7. Flag incorrecta → error y registro.
8. Pista con saldo ≥ 50 y con saldo < 50.
9. Pasan 60 min → cierre automático.
10. Usuario abre /admin → denegado.
11. Admin entra → Panel admin directo.
12. Admin observa la sesión (solo lectura).
13. Admin fuerza cierre → el usuario ve el aviso.
14. Admin crea reto y activa sistema con 5 niveles.
15. Admin bloquea usuario.

## Estructura del repositorio
- `memoria/` documentación semanal
- `diseno/` drawio y tokens.css
- `codigo/` aplicación web
- `bd/` esquema SQL
