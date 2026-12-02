<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('admin');
$data = require SV_ROOT . '/src/includes/demo-data.php';
sv_page_start('Sistemas', 'admin', 'systems', 'SECURITYVAULTS / ADMINISTRACIÓN / SISTEMAS');
sv_page_heading('Sistemas', 'Consulta los sistemas que podrán solicitar los alumnos y el estado de sus plantillas.', 'GESTIÓN DE LABORATORIOS', 'PANTALLA / 10');
?>
<section class="panel">
  <?php sv_panel_heading('Sistemas operativos', 'La activación requiere cinco niveles de retos y una plantilla de Proxmox preparada.', 'CATÁLOGO'); ?>
  <div class="system-admin-grid">
    <?php foreach ($data['systems'] as $system): ?>
      <article class="system-admin-card">
        <div class="system-top"><span class="system-code"><?= sv_e($system['icon']) ?></span><span class="status-pill <?= $system['available'] ? 'active' : 'pending' ?>"><span></span><?= $system['available'] ? 'Disponible (demo)' : 'No disponible (demo)' ?></span></div>
        <h3><?= sv_e($system['name']) ?></h3><p><?= sv_e($system['description']) ?></p>
        <div class="detail-list compact"><div><span>Retos preparados</span><strong><?= (int) $system['levels'] ?>/5</strong></div><div><span>Plantilla Proxmox</span><strong class="text-muted"><?= sv_e($system['template']) ?></strong></div></div>
        <button class="button button-secondary button-full" type="button" data-modal-open data-title="Configuración pendiente" data-message="La plantilla y el estado real de <?= sv_e($system['name']) ?> se consultarán en MariaDB y Proxmox. No se ha cambiado su disponibilidad." data-confirm-label="Entendido">Editar configuración</button>
      </article>
    <?php endforeach; ?>
  </div>
  <div class="panel-footnote">El catálogo y sus estados son ilustrativos. No hay asociación real entre estos sistemas y una plantilla de Proxmox.</div>
</section>
<?php sv_page_end(); ?>
