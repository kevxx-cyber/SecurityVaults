<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('admin');
$data = require SV_ROOT . '/src/includes/demo-data.php';
$systemName = isset($_GET['system']) ? (string) $_GET['system'] : '';
$known = array_column($data['systems'], 'name');
if (!in_array($systemName, $known, true)) { $systemName = 'Ubuntu Desktop'; }
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sv_verify_csrf($_POST['csrf_token'] ?? null)
        ? 'El formulario está preparado, pero todavía no guarda retos. No se ha almacenado ninguna flag.'
        : 'La solicitud no ha superado la comprobación de seguridad. Recarga la página.';
}
sv_page_start('Formulario de reto', 'admin', 'challenges', 'SECURITYVAULTS / ADMINISTRACIÓN / RETOS / FORMULARIO');
sv_page_heading('Formulario de reto', 'Completa los datos del reto. La flag no se volverá a mostrar una vez guardada.', 'CREAR O EDITAR', 'PANTALLA / 09');
?>
<section class="form-panel panel">
  <?php if ($message !== ''): ?><div class="form-alert" role="status"><?= sv_e($message) ?></div><?php endif; ?>
  <form method="post" action="<?= sv_url('admin/reto-form.php') ?>" data-demo-form data-challenge-form>
    <?= sv_csrf_field() ?>
    <div class="form-grid-two">
      <div><label for="challenge-system">Sistema</label><select id="challenge-system" name="id_sistema" required><?php foreach ($data['systems'] as $system): ?><option value="<?= sv_e($system['name']) ?>" <?= $system['name'] === $systemName ? 'selected' : '' ?>><?= sv_e($system['name']) ?></option><?php endforeach; ?></select></div>
      <div><label for="challenge-level">Nivel</label><select id="challenge-level" name="nivel" required data-challenge-level><?php for ($i = 1; $i <= 5; $i++): ?><option value="<?= $i ?>">Nivel <?= $i ?></option><?php endfor; ?></select></div>
      <div class="field-full"><label for="challenge-title">Título</label><input id="challenge-title" name="titulo" type="text" maxlength="150" required placeholder="Título del reto"></div>
      <div class="field-full"><label for="challenge-description">Descripción</label><textarea id="challenge-description" name="descripcion" rows="4" required placeholder="Explica el objetivo del reto"></textarea></div>
      <div><label for="challenge-difficulty">Dificultad</label><select id="challenge-difficulty" name="dificultad" required><option value="Facil">Fácil</option><option value="Medio">Medio</option><option value="Dificil">Difícil</option><option value="Experto">Experto</option></select></div>
      <div><label for="challenge-points">Puntos asignados</label><input id="challenge-points" name="puntos" type="number" value="10" readonly data-challenge-points><small class="field-help">Se calcula automáticamente: 10, 15, 20, 25 o 30.</small></div>
      <div class="field-full"><label for="challenge-flag">Flag correcta</label><input id="challenge-flag" name="flag" type="password" autocomplete="new-password" required placeholder="Introduce la flag" data-sensitive-field><small class="field-help">No la pegues en capturas ni logs. El backend debe almacenarla protegida y nunca devolverla al navegador.</small></div>
    </div>
    <div class="form-actions"><a class="button button-secondary" href="<?= sv_url('admin/retos.php') ?>">Cancelar</a><button class="button" type="submit">Guardar reto</button></div>
  </form>
</section>
<?php sv_page_end(); ?>
