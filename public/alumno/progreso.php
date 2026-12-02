<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('usuario');
$data = require SV_ROOT . '/src/includes/demo-data.php';
sv_page_start('Mi progreso', 'student', 'progress', 'SECURITYVAULTS / ALUMNO / PROGRESO');
sv_page_heading('Mi progreso', 'Consulta tus puntos, el avance por sistema, el historial y el ranking.', 'RESUMEN PERSONAL', 'PANTALLA / 15');
?>
<section class="summary-grid summary-grid-three">
  <?php sv_stat_card('Puntos ganados', '—', 'Pendiente de conectar con MariaDB.', '◇'); ?>
  <?php sv_stat_card('Saldo actual', '—', 'El saldo no es lo mismo que los puntos del ranking.', '◈'); ?>
  <?php sv_stat_card('Sesiones realizadas', '—', 'Pendiente de consultar el historial.', '◷'); ?>
</section>
<div class="two-column-layout">
  <section class="panel">
    <?php sv_panel_heading('Progreso por sistema', 'La información aparecerá cuando existan sesiones registradas.', 'LABORATORIOS'); ?>
    <div class="progress-system-list"><?php foreach ($data['systems'] as $system): ?><div class="progress-system-row"><span class="system-code"><?= sv_e($system['icon']) ?></span><div><strong><?= sv_e($system['name']) ?></strong><small>Progreso pendiente de consultar</small></div><strong class="text-muted">— / 5</strong></div><?php endforeach; ?></div>
  </section>
  <section class="panel">
    <?php sv_panel_heading('Ranking', 'El ranking cuenta los puntos ganados, no el saldo disponible.', 'TOP 5'); ?>
    <div class="ranking-list"><?php foreach ($data['ranking'] as $row): ?><div class="ranking-row"><span class="ranking-position">0<?= (int) $row['position'] ?></span><strong><?= sv_e($row['user']) ?></strong><span><?= sv_e($row['points']) ?></span></div><?php endforeach; ?></div>
  </section>
</div>
<section class="panel panel-spaced">
  <?php sv_panel_heading('Historial de sesiones', 'Aquí aparecerán las sesiones finalizadas y sus resultados.', 'HISTORIAL'); ?>
  <div class="empty-state"><span class="empty-icon">◷</span><strong>Sin datos conectados</strong><p>El historial se cargará desde MariaDB al completar la integración.</p></div>
</section>
<?php sv_page_end(); ?>
