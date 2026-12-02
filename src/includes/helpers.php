<?php
declare(strict_types=1);

function sv_e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function sv_url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function sv_redirect(string $path): never
{
    header('Location: ' . sv_url($path), true, 302);
    exit;
}

function sv_csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function sv_csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . sv_e(sv_csrf_token()) . '">';
}

function sv_verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function sv_demo_notice(string $extra = ''): void
{
    if (!SV_DEMO_MODE) {
        return;
    }
    echo '<div class="demo-banner" role="status"><strong>VISTA DE DEMOSTRACIÓN</strong><span>Datos de ejemplo. No se crean cuentas, no se guardan cambios y no se modifica ninguna máquina.</span>';
    if ($extra !== '') {
        echo '<span class="demo-banner-extra">' . sv_e($extra) . '</span>';
    }
    echo '</div>';
}
