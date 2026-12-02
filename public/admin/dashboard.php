<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('admin');
$data = require SV_ROOT . '/src/includes/demo-data.php';
sv_page_start('Dashboard administrador', 'admin', 'dashboard', 'SECURITYVAULTS / ADMINISTRACIÓN');
sv_page_heading('Dashboard', 'Consulta las sesiones abiertas y revisa el estado de las máquinas de los alumnos.', 'PANEL DE ADMINISTRACIÓN', 'PANEL / 01');
?>
<section class="summary-grid summary-grid-four">
  <?php sv_stat_card('Sesiones abiertas', '02', 'Valor de demostración', '◉'); ?>
  <?php sv_stat_card('En preparación', '01', 'Valor de demostración', '⌁'); ?>
  <?php sv_stat_card('Usuarios registrados', '03', 'Cuentas ficticias', '◎'); ?>
  <?php sv_stat_card('Sistemas disponibles', '03', 'Ejemplo de cobertura', '▦'); ?>
</section>
<section class="panel" id="sesiones">
  <?php sv_panel_heading('Sesiones activas', 'Seguimiento de las máquinas que están utilizando los alumnos.', 'PANTALLA 05'); ?>
  <div class="table-wrap"><table class="data-table"><thead><tr><th>Alumno</th><th>Sistema</th><th>Inicio</th><th>Estado</th><th>Progreso</th><th>Acciones</th></tr></thead><tbody>
  <?php foreach ($data['sessions'] as $session): ?>
    <tr>
      <td><div class="user-cell"><span class="user-avatar-small"><?= sv_e(strtoupper(substr($session['user'], 0, 2))) ?></span><strong><?= sv_e($session['user']) ?></strong></div></td>
      <td><?= sv_e($session['system']) ?></td>
      <td class="technical-data"><?= sv_e($session['started']) ?></td>
      <td><span class="status-pill <?= sv_e($session['status_key']) ?>"><span></span><?= sv_e($session['status']) ?></span></td>
      <td><?= sv_e($session['progress']) ?></td>
      <td><div class="table-actions"><a class="button button-secondary button-small" href="<?= sv_url('admin/sesion.php?id=' . (int) $session['id']) ?>">Observar</a><button class="button button-danger button-small" type="button" data-modal-open data-screen="16" data-title="Forzar cierre de máquina" data-message="Vas a solicitar el cierre de la sesión <?= (int) $session['id'] ?>. En la vista de demostración no se cerrará ninguna máquina." data-confirm-label="Confirmar">Cerrar</button></div></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table></div>
  <div class="panel-footnote">La observación real y el cierre de máquinas necesitan autenticación, datos de MariaDB y la integración con Proxmox.</div>
</section>
<div class="quick-links"><a href="<?= sv_url('admin/usuarios.php') ?>">Gestionar usuarios <span>→</span></a><a href="<?= sv_url('admin/retos.php') ?>">Revisar retos <span>→</span></a><a href="<?= sv_url('admin/sistemas.php') ?>">Consultar sistemas <span>→</span></a></div>
<?php sv_page_end(); ?>
