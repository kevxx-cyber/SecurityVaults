<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('admin');
$data = require SV_ROOT . '/src/includes/demo-data.php';
sv_page_start('Retos', 'admin', 'challenges', 'SECURITYVAULTS / ADMINISTRACIÓN / RETOS');
sv_page_heading('Retos', 'Gestiona los cinco niveles de cada sistema y comprueba su cobertura antes de ofrecerlo a los alumnos.', 'GESTIÓN DE CONTENIDO', 'PANTALLA / 08');
?>
<section class="panel">
  <?php sv_panel_heading('Cobertura de retos por sistema', 'Un sistema solo se podrá activar cuando tenga preparados sus cinco niveles.', '5 RETOS POR SISTEMA'); ?>
  <div class="table-wrap"><table class="data-table"><thead><tr><th>Sistema</th><th>Niveles activos</th><th>Cobertura</th><th>Disponibilidad</th><th>Acciones</th></tr></thead><tbody>
  <?php foreach ($data['systems'] as $system): $coverage = (int) $system['levels']; ?>
    <tr><td><div class="system-table-cell"><span class="system-code"><?= sv_e($system['icon']) ?></span><strong><?= sv_e($system['name']) ?></strong></div></td><td><?= $coverage ?> / 5</td><td><div class="coverage-track"><span class="coverage-fill coverage-<?= $coverage ?>"></span></div></td><td><span class="status-pill <?= $coverage === 5 ? 'active' : 'pending' ?>"><span></span><?= $coverage === 5 ? 'Completo (ejemplo)' : 'Incompleto (ejemplo)' ?></span></td><td><a class="button button-secondary button-small" href="<?= sv_url('admin/reto-form.php?system=' . rawurlencode($system['name'])) ?>">Ver / editar</a></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
  <div class="panel-actions"><a class="button" href="<?= sv_url('admin/reto-form.php') ?>">Crear reto <span aria-hidden="true">+</span></a></div>
  <div class="panel-footnote">Los niveles y estados son datos ficticios de maquetación. Los puntos se calculan según el nivel y deben validarse otra vez en PHP.</div>
</section>
<?php sv_page_end(); ?>
