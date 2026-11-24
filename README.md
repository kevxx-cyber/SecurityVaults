# SecurityVaults

SecurityVaults es una plataforma para practicar ciberseguridad con máquinas virtuales preparadas para cada usuario. La idea es que cada persona pueda elegir un laboratorio, resolver cinco retos y practicar sin tocar las máquinas de los demás.

El proyecto está pensado para funcionar sobre nuestra infraestructura de Proxmox. Cuando termina una sesión, la máquina temporal se elimina para dejar libres los recursos.

## Cómo funcionará la plataforma

- Cada usuario podrá registrarse e iniciar sesión.
- Al entrar verá los laboratorios que estén disponibles.
- Podrá pedir una máquina virtual para practicar. Cada usuario tendrá como máximo una sesión activa.
- Cada laboratorio tendrá cinco retos, de dificultad creciente.
- Los retos darán 10, 15, 20, 25 y 30 puntos. En total se podrán conseguir 100 puntos por sistema.
- La duración prevista de una sesión es de 60 minutos. El sistema avisará cuando queden cinco minutos.
- Las pistas tendrán un coste de 50 puntos del saldo y habrá una por reto.
- Al acabar la sesión, la máquina temporal se eliminará. Los puntos conseguidos se guardarán.
- El administrador podrá gestionar usuarios, sistemas y retos, además de revisar las sesiones y cerrarlas cuando haga falta.

Un sistema solo se podrá ofrecer cuando tenga sus cinco niveles de retos preparados. La posibilidad de ampliar el tiempo de una sesión todavía está pendiente de concretar.

## Diseño de la web

El diseño de las pantallas está documentado en Notion. Allí tenemos el mockup, los colores, los apartados de la web y el recorrido que seguirá el usuario.

[Consultar el mockup y su explicación en Notion](https://app.notion.com/p/4223bc2c695a80a29559d65197c155d8)

En este repositorio guardamos también los estilos que usaremos como referencia: `diseno/tokens.css`.

## Tecnologías

- **PHP:** parte de la web que procesa los datos y las acciones.
- **HTML, CSS y JavaScript:** pantallas y elementos con los que interactúa el usuario.
- **Nginx:** servidor que publicará la web.
- **MariaDB:** base de datos donde guardaremos usuarios, retos, sesiones y puntuaciones.
- **PDO:** forma de conectar PHP con MariaDB y ejecutar consultas de forma segura.
- **Proxmox VE:** plataforma donde se crearán y eliminarán las máquinas de laboratorio.
- **Git y GitHub:** para guardar el código y poder continuar el trabajo desde distintos ordenadores.

## Nuestra infraestructura

Proxmox está instalado en un ordenador del instituto. La red está separada en varias partes para que los servicios, la administración y los laboratorios no estén todos mezclados.

| Puente | Uso | Red |
| --- | --- | --- |
| vmbr0 | Red física del instituto y conexión del host | 192.168.135.0/24 |
| vmbr1 | Administración | 10.77.10.0/24 |
| vmbr2 | Servicios internos | 10.77.20.0/24 |
| vmbr3 | DMZ, donde irá el servicio web | 10.77.30.0/24 |
| vmbr4 | Laboratorios temporales | 10.77.40.0/24 |

El host Proxmox tiene la dirección 192.168.135.169. Las redes internas se comunican a través de una máquina Debian que hace de router.

### Máquinas y servicios

| Máquina o servicio | Dirección | Para qué sirve | Estado |
| --- | --- | --- | --- |
| SV-Router-IPTables (VM 102) | 10.77.10.1, 10.77.20.1, 10.77.30.1 y 10.77.40.1 en sus redes | Comunica las redes y aplica las reglas de tráfico | Router creado; reglas de iptables a cargo de un compañero |
| SV-DNS-DHCP (VM 103) | 10.77.20.20 | DNS y DHCP de la red interna | Máquina creada; configuración pendiente de terminar |
| UbuntuServer (VM 100) | Por definir en la red de servicios/DMZ | Nginx y API de la aplicación | Máquina creada; configuración a cargo de un compañero |
| MariaDB | 10.77.20.10 | Guardar los datos de la plataforma | Pendiente |
| Backups | 10.77.20.30 | Copias de seguridad | Pendiente |
| Wazuh | 10.77.20.40 | Revisar la seguridad y los eventos | Previsto, no instalado |
| Prometheus / Grafana | 10.77.20.50 / 10.77.20.60 | Ver el estado y los recursos de los servicios | Pendiente |
| Gestor de laboratorios | 10.77.20.70 | Coordinar la creación de máquinas temporales | Pendiente |

Las direcciones de la tabla son las previstas para cada servicio. Que aparezcan aquí no significa que ya estén instalados o funcionando.

### Acceso y separación de redes

NetBird se utilizará para que los administradores puedan acceder de forma remota a la infraestructura. Los usuarios de la plataforma no tendrán acceso directo a Proxmox ni a la red de administración.

La forma definitiva en la que los usuarios se conectarán a sus máquinas de prácticas todavía está pendiente de cerrar. No vamos a dar por válida la antigua propuesta de acceso directo mediante NetBird sin revisarla primero.

## Tecnologías y estado del trabajo

La infraestructura se está preparando por partes. El router Debian y las máquinas base ya están creados, pero varios servicios internos siguen pendientes. La web y su API también están por desarrollar.

Por eso, este repositorio es ahora mismo la base del proyecto y su documentación de diseño. Iremos añadiendo el código a medida que lo implementemos y probemos.

## Trabajar desde casa y desde el instituto

El ordenador de casa será nuestro entorno principal porque conserva los archivos y las instalaciones. En el ordenador del instituto podremos continuar cuando lo necesitemos, descargando los últimos cambios desde GitHub.

Antes de apagar o cambiar de ordenador, guardaremos los cambios y los subiremos al repositorio. No se deben subir contraseñas, claves ni archivos con datos privados.

## Estado actual

- Diseño de la aplicación: documentado en Notion.
- Estilos visuales: guardados en `diseno/tokens.css`.
- Infraestructura de Proxmox: en preparación.
- Servicios internos: algunos creados y otros pendientes.
- Aplicación web y API: pendientes de desarrollo.
- Base de datos MariaDB: pendiente de instalación e integración.

Este README se irá actualizando cuando avancemos y comprobemos nuevas partes del proyecto.
