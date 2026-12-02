<?php
declare(strict_types=1);

// Datos ficticios solo para maquetar las pantallas. No representan el estado real de Proxmox ni de MariaDB.
return [
    'sessions' => [
        ['id' => 1042, 'user' => 'alumno.demo', 'system' => 'Ubuntu Desktop', 'status' => 'Activa', 'status_key' => 'active', 'started' => '15:20', 'remaining' => '42 min', 'progress' => '2 / 5'],
        ['id' => 1043, 'user' => 'usuario.demo', 'system' => 'Kali Linux', 'status' => 'Preparando', 'status_key' => 'pending', 'started' => '15:34', 'remaining' => '—', 'progress' => '0 / 5'],
    ],
    'users' => [
        ['id' => 21, 'name' => 'alumno.demo', 'email' => 'alumno.demo@example.test', 'status' => 'Activo', 'sessions' => 3, 'points' => 120],
        ['id' => 22, 'name' => 'usuario.demo', 'email' => 'usuario.demo@example.test', 'status' => 'Activo', 'sessions' => 1, 'points' => 45],
        ['id' => 23, 'name' => 'prueba.demo', 'email' => 'prueba.demo@example.test', 'status' => 'Bloqueado', 'sessions' => 0, 'points' => 0],
    ],
    'systems' => [
        ['name' => 'Ubuntu Desktop', 'description' => 'Escritorio Ubuntu con fallos', 'icon' => 'UB', 'levels' => 5, 'available' => true, 'template' => 'Pendiente de vincular'],
        ['name' => 'Kali Linux', 'description' => 'Distribución de pentesting', 'icon' => 'KL', 'levels' => 5, 'available' => true, 'template' => 'Pendiente de vincular'],
        ['name' => 'Windows 11', 'description' => 'Equipo Windows vulnerable', 'icon' => 'W11', 'levels' => 3, 'available' => false, 'template' => 'Pendiente de vincular'],
        ['name' => 'Parrot OS', 'description' => 'Distribución de seguridad', 'icon' => 'PO', 'levels' => 5, 'available' => true, 'template' => 'Pendiente de vincular'],
    ],
    'activity' => [
        ['time' => '15:20:04', 'text' => 'Solicitud de sesión registrada (ejemplo)'],
        ['time' => '15:20:18', 'text' => 'Comprobación de disponibilidad (ejemplo)'],
        ['time' => '15:20:31', 'text' => 'Plantilla seleccionada (ejemplo)'],
        ['time' => '15:21:02', 'text' => 'Máquina marcada como activa (ejemplo)'],
    ],
    'ranking' => [
        ['position' => 1, 'user' => 'alumno.demo', 'points' => '120 pts'],
        ['position' => 2, 'user' => 'usuario.demo', 'points' => '85 pts'],
        ['position' => 3, 'user' => 'prueba.demo', 'points' => '45 pts'],
        ['position' => 4, 'user' => 'alumno.test', 'points' => '30 pts'],
        ['position' => 5, 'user' => 'demo.user', 'points' => '15 pts'],
    ],
];
