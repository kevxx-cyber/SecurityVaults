<?php
declare(strict_types=1);

/**
 * Las pantallas privadas solo se abren sin autenticar cuando APP_DEMO_MODE=true.
 * En producción debe estar desactivado y la sesión debe establecerse tras verificar credenciales en servidor.
 */
function sv_require_role(string $requiredRole): void
{
    if (SV_DEMO_MODE) {
        return;
    }

    $userId = $_SESSION['user_id'] ?? null;
    $role = $_SESSION['role'] ?? null;
    if (!is_int($userId) && !(is_string($userId) && ctype_digit($userId))) {
        sv_redirect('login.php');
    }
    if (!is_string($role) || !hash_equals($requiredRole, $role)) {
        http_response_code(403);
        echo 'Acceso denegado';
        exit;
    }
}

/**
 * Punto de uso futuro tras comprobar password_verify() contra la BD.
 * No se llama desde las pantallas demo ni acepta roles enviados por el navegador.
 */
function sv_establish_authenticated_session(int $userId, string $role): void
{
    if ($userId < 1 || !in_array($role, ['admin', 'usuario'], true)) {
        throw new InvalidArgumentException('Identidad o rol no válido.');
    }
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['role'] = $role;
    unset($_SESSION['csrf_token']);
}
