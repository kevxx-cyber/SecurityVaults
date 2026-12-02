<?php
declare(strict_types=1);

function sv_render_header(string $title, string $section = 'public', string $active = ''): void
{
    $nav = match ($section) {
        'admin' => [
            ['label' => 'Dashboard', 'href' => 'admin/dashboard.php', 'key' => 'dashboard'],
            ['label' => 'Sesiones', 'href' => 'admin/dashboard.php#sesiones', 'key' => 'sessions'],
            ['label' => 'Usuarios', 'href' => 'admin/usuarios.php', 'key' => 'users'],
            ['label' => 'Retos', 'href' => 'admin/retos.php', 'key' => 'challenges'],
            ['label' => 'Sistemas', 'href' => 'admin/sistemas.php', 'key' => 'systems'],
        ],
        'student' => [
            ['label' => 'Mi panel', 'href' => 'alumno/dashboard.php', 'key' => 'dashboard'],
            ['label' => 'Mi progreso', 'href' => 'alumno/progreso.php', 'key' => 'progress'],
        ],
        default => [],
    };
    ?>
    <!doctype html>
    <html lang="es">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="color-scheme" content="dark">
      <meta name="description" content="SecurityVaults: plataforma de laboratorios aislados de ciberseguridad">
      <title><?= sv_e($title) ?> | SecurityVaults</title>
      <link rel="stylesheet" href="<?= sv_url('assets/css/dashboard.css') ?>">
      <script src="<?= sv_url('assets/js/dashboard.js') ?>" defer></script>
    </head>
    <body>
      <header class="app-header">
        <a class="brand" href="<?= sv_url('index.php') ?>" aria-label="SecurityVaults, inicio">
          <img class="brand-logo" src="<?= sv_url('assets/img/logo-securityvaults.svg') ?>" alt="" aria-hidden="true">
          <span class="brand-name">SECURITY<span>VAULTS</span></span>
        </a>
        <?php if ($nav !== []): ?>
          <nav class="main-nav" aria-label="Navegación principal">
            <?php foreach ($nav as $item): ?>
              <a class="nav-link<?= $active === $item['key'] ? ' is-active' : '' ?>" href="<?= sv_url($item['href']) ?>"><?= sv_e($item['label']) ?></a>
            <?php endforeach; ?>
          </nav>
        <?php endif; ?>
        <div class="header-right">
          <?php if ($section === 'admin'): ?>
            <span class="role-label admin-label">ADMINISTRACIÓN</span>
            <span class="account-chip"><span class="account-avatar">AD</span><span>Administrador</span></span>
          <?php elseif ($section === 'student'): ?>
            <span class="role-label student-label">ÁREA DE ALUMNO</span>
            <span class="account-chip"><span class="account-avatar">AL</span><span>Alumno</span></span>
          <?php else: ?>
            <a class="header-link" href="<?= sv_url('login.php') ?>">Entrar</a>
            <a class="button button-small" href="<?= sv_url('registro.php') ?>">Registrarse</a>
          <?php endif; ?>
        </div>
      </header>
    <?php
}

function sv_page_start(string $title, string $section = 'public', string $active = '', string $breadcrumb = ''): void
{
    sv_render_header($title, $section, $active);
    echo '<main class="page-container">';
    sv_demo_notice();
    if ($breadcrumb !== '') {
        echo '<div class="breadcrumb">' . sv_e($breadcrumb) . '</div>';
    }
}

function sv_page_heading(string $title, string $description, string $eyebrow = 'SECURITYVAULTS', string $right = ''): void
{
    ?>
    <section class="page-heading">
      <div>
        <div class="eyebrow"><?= sv_e($eyebrow) ?></div>
        <h1><?= sv_e($title) ?></h1>
        <p><?= sv_e($description) ?></p>
      </div>
      <?php if ($right !== ''): ?><span class="heading-mark"><?= sv_e($right) ?></span><?php endif; ?>
    </section>
    <?php
}

function sv_stat_card(string $label, string $value, string $hint, string $icon = ''): void
{
    ?>
    <article class="summary-card">
      <div class="summary-card-top"><span class="label"><?= sv_e($label) ?></span><?php if ($icon !== ''): ?><span class="summary-icon"><?= sv_e($icon) ?></span><?php endif; ?></div>
      <div class="value"><?= sv_e($value) ?></div>
      <div class="hint"><?= sv_e($hint) ?></div>
    </article>
    <?php
}

function sv_panel_heading(string $title, string $description = '', string $aside = ''): void
{
    ?>
    <div class="panel-heading">
      <div><h2><?= sv_e($title) ?></h2><?php if ($description !== ''): ?><p><?= sv_e($description) ?></p><?php endif; ?></div>
      <?php if ($aside !== ''): ?><span class="panel-aside"><?= sv_e($aside) ?></span><?php endif; ?>
    </div>
    <?php
}

function sv_render_modal(): void
{
    ?>
    <div class="modal-backdrop" data-modal-backdrop aria-hidden="true" hidden>
      <section class="modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" aria-describedby="modal-message" tabindex="-1">
        <div class="modal-topline"><span class="modal-screen" data-modal-screen>AVISO</span><button class="icon-button" type="button" data-modal-close aria-label="Cerrar ventana">×</button></div>
        <h2 id="modal-title" data-modal-title>Confirmación</h2>
        <p id="modal-message" class="modal-message" data-modal-message></p>
        <div class="modal-actions">
          <button class="button button-secondary" type="button" data-modal-close>Cancelar</button>
          <button class="button" type="button" data-modal-confirm>Entendido</button>
        </div>
      </section>
    </div>
    <?php
}

function sv_page_end(): void
{
    ?>
      <footer class="site-footer"><span>SECURITYVAULTS</span><span>Plataforma de laboratorios aislados</span><span>Vista de desarrollo</span></footer>
    </main>
    <?php sv_render_modal(); ?>
    </body>
    </html>
    <?php
}
