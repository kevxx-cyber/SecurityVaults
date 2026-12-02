<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sv_verify_csrf($_POST['csrf_token'] ?? null)
        ? 'El inicio de sesión real todavía no está conectado a MariaDB. No se ha comprobado ni guardado ninguna contraseña.'
        : 'La solicitud no ha superado la comprobación de seguridad. Recarga la página.';
}
sv_page_start('Iniciar sesión', 'public', '', 'SECURITYVAULTS / CUENTA / LOGIN');
?>
<section class="auth-layout">
  <div class="auth-aside"><div class="eyebrow">ACCESO A LA PLATAFORMA</div><h1>Vuelve a<br><span>tu laboratorio.</span></h1><p>Accede a tu espacio para elegir laboratorios y consultar tu progreso.</p><div class="auth-aside-mark">SV<span>_</span></div></div>
  <div class="auth-card">
    <div class="auth-card-heading"><span class="eyebrow">IDENTIFICACIÓN</span><h2>Iniciar sesión</h2><p>Introduce los datos de tu cuenta.</p></div>
    <?php if ($message !== ''): ?><div class="form-alert" role="status"><?= sv_e($message) ?></div><?php endif; ?>
    <form method="post" action="<?= sv_url('login.php') ?>" data-demo-form>
      <?= sv_csrf_field() ?>
      <label for="login-email">Correo electrónico</label>
      <input id="login-email" name="email" type="email" autocomplete="username" required placeholder="nombre@correo.com">
      <label for="login-password">Contraseña</label>
      <input id="login-password" name="password" type="password" autocomplete="current-password" required placeholder="Tu contraseña">
      <div class="form-row-between"><label class="check-label"><input type="checkbox" name="remember" value="1"> Recordarme en este equipo</label><a href="<?= sv_url('recuperar.php') ?>">¿Has olvidado tu contraseña?</a></div>
      <button class="button button-full" type="submit">Entrar <span aria-hidden="true">→</span></button>
    </form>
    <p class="auth-switch">¿Todavía no tienes cuenta? <a href="<?= sv_url('registro.php') ?>">Regístrate</a></p>
  </div>
</section>
<?php sv_page_end(); ?>
