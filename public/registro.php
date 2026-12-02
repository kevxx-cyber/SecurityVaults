<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sv_verify_csrf($_POST['csrf_token'] ?? null)
        ? 'El registro real todavía no está conectado a MariaDB. No se ha creado ninguna cuenta.'
        : 'La solicitud no ha superado la comprobación de seguridad. Recarga la página.';
}
sv_page_start('Crear cuenta', 'public', '', 'SECURITYVAULTS / CUENTA / REGISTRO');
?>
<section class="auth-layout auth-layout-wide">
  <div class="auth-aside"><div class="eyebrow">NUEVO ALUMNO</div><h1>Empieza a<br><span>practicar.</span></h1><p>Crea una cuenta para consultar los laboratorios disponibles y guardar tu progreso.</p><div class="auth-aside-mark">SV<span>_</span></div></div>
  <div class="auth-card">
    <div class="auth-card-heading"><span class="eyebrow">CREAR PERFIL</span><h2>Registro</h2><p>Completa tus datos para preparar la cuenta.</p></div>
    <?php if ($message !== ''): ?><div class="form-alert" role="status"><?= sv_e($message) ?></div><?php endif; ?>
    <form method="post" action="<?= sv_url('registro.php') ?>" data-demo-form data-register-form>
      <?= sv_csrf_field() ?>
      <div class="form-grid-two">
        <div class="field-full"><label for="reg-name">Nombre de usuario</label><input id="reg-name" name="nombre" type="text" autocomplete="username" minlength="3" maxlength="60" required placeholder="Tu nombre de usuario"></div>
        <div><label for="reg-birth">Fecha de nacimiento</label><input id="reg-birth" name="fecha_nacimiento" type="date" required></div>
        <div><label for="reg-email">Correo electrónico</label><input id="reg-email" name="mail" type="email" autocomplete="email" maxlength="190" required placeholder="nombre@correo.com"></div>
        <div><label for="reg-password">Contraseña</label><input id="reg-password" name="password" type="password" autocomplete="new-password" minlength="12" required data-password-strength></div>
        <div><label for="reg-confirm">Repetir contraseña</label><input id="reg-confirm" name="password_confirm" type="password" autocomplete="new-password" minlength="12" required data-password-confirm></div>
      </div>
      <div class="strength-wrap"><div class="strength-track"><span data-strength-bar></span></div><p data-strength-text>La contraseña debe tener al menos 12 caracteres.</p></div>
      <label class="check-label terms-label"><input type="checkbox" name="accept_rules" value="1" required> He leído las normas de uso del laboratorio.</label>
      <button class="button button-full" type="submit">Crear cuenta <span aria-hidden="true">→</span></button>
    </form>
    <p class="auth-switch">¿Ya tienes una cuenta? <a href="<?= sv_url('login.php') ?>">Inicia sesión</a></p>
  </div>
</section>
<?php sv_page_end(); ?>
