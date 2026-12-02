<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('usuario');
$data = require SV_ROOT . '/src/includes/demo-data.php';
sv_page_start('Mi panel', 'student', 'dashboard', 'SECURITYVAULTS / ALUMNO');
sv_page_heading('Mi panel', 'Consulta las máquinas disponibles y elige el sistema con el que quieres practicar.', 'ÁREA PERSONAL', 'PANEL / 01');
?>
<section class="summary-grid summary-grid-two">
  <?php sv_stat_card('Máquinas disponibles', '—', 'Se mostrará al conectar con la infraestructura.', '▦'); ?>
  <?php sv_stat_card('Mi saldo', '—', 'Se mostrará al conectar con MariaDB.', '◈'); ?>
</section>
<section class="systems-section">
  <div class="section-heading"><div><h2>Elige tu laboratorio</h2><p>Selecciona uno de los sistemas del proyecto.</p></div><span class="heading-mark">5 RETOS POR SISTEMA</span></div>
  <div class="system-grid">
    <?php foreach ($data['systems'] as $index => $system): ?>
      <button class="system-card" type="button" data-system-card data-system-name="<?= sv_e($system['name']) ?>" data-available="<?= $system['available'] ? 'true' : 'false' ?>" aria-pressed="false">
        <span class="system-top"><span class="system-code"><?= sv_e($system['icon']) ?></span><span class="system-state <?= $system['available'] ? 'state-example' : 'state-unavailable' ?>"><?= $system['available'] ? 'Disponible (ejemplo)' : 'No disponible (ejemplo)' ?></span></span>
        <strong class="system-title"><?= sv_e($system['name']) ?></strong><span class="system-description"><?= sv_e($system['description']) ?></span>
        <span class="system-card-bottom"><span><?= (int) $system['levels'] ?>/5 retos preparados (ejemplo)</span><span class="select-indicator">SELECCIONADO</span></span>
      </button>
    <?php endforeach; ?>
  </div>
  <div class="student-actions"><p>Sistema seleccionado: <strong data-selected-system>Ninguno</strong></p><div class="action-buttons"><a class="button button-secondary" href="<?= sv_url('alumno/progreso.php') ?>">Mi progreso</a><button class="button" type="button" data-request-machine disabled>Solicitar máquina</button></div></div>
</section>
<section class="demo-shortcuts"><span class="eyebrow">VISTAS DE MAQUETACIÓN</span><a href="<?= sv_url('alumno/preparando.php') ?>">Pantalla 12 · Preparando máquina</a><a href="<?= sv_url('alumno/sesion.php') ?>">Pantalla 13 · Sesión activa</a></section>
<?php sv_page_end(); ?>
