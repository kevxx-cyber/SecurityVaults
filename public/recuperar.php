<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sv_verify_csrf($_POST['csrf_token'] ?? null)
        ? 'La recuperación por correo todavía no está conectada. No se ha enviado ningún enlace.'
        : 'La solicitud no ha superado la comprobación de seguridad. Recarga la página.';
}
sv_page_start('Recuperar contraseña', 'public', '', 'SECURITYVAULTS / CUENTA / RECUPERAR');
?>
<section class="auth-layout auth-layout-compact">
  <div class="auth-aside"><div class="eyebrow">RECUPERACIÓN DE CUENTA</div><h1>Recupera<br><span>tu acceso.</span></h1><p>Indica el correo asociado a tu cuenta para solicitar un enlace de recuperación.</p><div class="auth-aside-mark">SV<span>_</span></div></div>
  <div class="auth-card">
    <div class="auth-card-heading"><span class="eyebrow">RESTABLECER CONTRASEÑA</span><h2>¿Has olvidado tu contraseña?</h2><p>Te indicaremos cómo continuar cuando el envío de correo esté integrado.</p></div>
    <?php if ($message !== ''): ?><div class="form-alert" role="status"><?= sv_e($message) ?></div><?php endif; ?>
    <form method="post" action="<?= sv_url('recuperar.php') ?>" data-demo-form>
      <?= sv_csrf_field() ?>
      <label for="recover-email">Correo electrónico</label>
      <input id="recover-email" name="email" type="email" autocomplete="email" maxlength="190" required placeholder="nombre@correo.com">
      <button class="button button-full" type="submit">Enviar enlace</button>
    </form>
    <p class="auth-switch"><a href="<?= sv_url('login.php') ?>">← Volver al inicio de sesión</a></p>
  </div>
</section>
<?php sv_page_end(); ?>
