<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('admin');
$data = require SV_ROOT . '/src/includes/demo-data.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 1042;
$session = $data['sessions'][0];
foreach ($data['sessions'] as $candidate) { if ($candidate['id'] === $id) { $session = $candidate; break; } }
sv_page_start('Observar sesión', 'admin', 'sessions', 'SECURITYVAULTS / ADMINISTRACIÓN / SESIONES');
sv_page_heading('Observar sesión', 'Consulta el estado de la máquina, los retos y el registro de actividad sin acceder a flags ni contraseñas.', 'SEGUIMIENTO DE SESIÓN', 'PANTALLA / 06');
?>
<div class="detail-toolbar"><a class="back-link" href="<?= sv_url('admin/dashboard.php') ?>">← Volver a sesiones</a><button class="button button-danger" type="button" data-modal-open data-screen="16" data-title="Forzar cierre de máquina" data-message="Se solicitaría finalizar la sesión de <?= sv_e($session['user']) ?>. Esta demostración no ejecuta ninguna acción en Proxmox." data-confirm-label="Confirmar cierre">Cerrar máquina</button></div>
<section class="summary-grid summary-grid-three">
  <?php sv_stat_card('Alumno', $session['user'], 'Cuenta de demostración', '◎'); ?>
  <?php sv_stat_card('Sistema', $session['system'], 'Plantilla sin vincular', '▦'); ?>
  <?php sv_stat_card('Estado', $session['status'], 'Estado simulado', '◉'); ?>
</section>
<div class="two-column-layout">
  <section class="panel">
    <?php sv_panel_heading('Estado de la máquina', 'Información de la sesión seleccionada.', 'MÁQUINA'); ?>
    <div class="detail-list"><div><span>Identificador de sesión</span><strong class="technical-data">#<?= (int) $session['id'] ?></strong></div><div><span>Inicio</span><strong><?= sv_e($session['started']) ?></strong></div><div><span>Tiempo restante</span><strong><?= sv_e($session['remaining']) ?></strong></div><div><span>Acceso del alumno</span><strong class="text-warning">No se muestra en esta vista</strong></div><div><span>Estado Proxmox</span><strong class="text-muted">Integración pendiente</strong></div></div>
  </section>
  <section class="panel">
    <?php sv_panel_heading('Retos de la sesión', 'Se muestra el progreso, nunca las respuestas correctas.', '5 NIVELES'); ?>
    <div class="challenge-progress-list"><?php for ($i = 1; $i <= 5; $i++): ?><div class="challenge-progress-row"><span class="level-chip">0<?= $i ?></span><div><strong>Reto nivel <?= $i ?></strong><small><?= $i <= 2 && $session['status_key'] === 'active' ? 'Estado de ejemplo: completado' : 'Pendiente de comprobar' ?></small></div><span class="text-muted">—</span></div><?php endfor; ?></div>
  </section>
</div>
<section class="panel panel-spaced">
  <?php sv_panel_heading('Registro de actividad', 'Eventos de ejemplo. No se muestran flags, contraseñas ni datos sensibles.', 'AUDITORÍA'); ?>
  <div class="activity-list"><?php foreach ($data['activity'] as $entry): ?><div class="activity-row"><time class="technical-data"><?= sv_e($entry['time']) ?></time><span><?= sv_e($entry['text']) ?></span></div><?php endforeach; ?></div>
</section>
<?php sv_page_end(); ?>
