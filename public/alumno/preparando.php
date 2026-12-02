<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('usuario');
sv_page_start('Preparando máquina', 'student', 'dashboard', 'SECURITYVAULTS / ALUMNO / PREPARANDO');
sv_page_heading('Preparando máquina', 'La pantalla muestra el progreso de preparación de un laboratorio temporal.', 'SOLICITUD DE LABORATORIO', 'PANTALLA / 12');
?>
<section class="preparing-layout panel">
  <div class="preparing-header"><span class="status-pill pending"><span></span>PREPARACIÓN DE EJEMPLO</span><span class="technical-data">REQUEST / DEMO-0001</span></div>
  <div class="preparing-main"><div class="preparing-spinner" aria-hidden="true"></div><h2>Preparando tu laboratorio</h2><p>Esta es una representación visual del proceso. No se ha enviado ninguna petición a Proxmox.</p><div class="progress-track"><span></span></div></div>
  <div class="terminal-log"><div class="terminal-log-head"><span>REGISTRO DE ARRANQUE</span><span>DEMO</span></div><p><time>15:20:04</time><span class="log-ok">[ OK ]</span> Solicitud de demostración registrada</p><p><time>15:20:18</time><span class="log-ok">[ OK ]</span> Disponibilidad: comprobación simulada</p><p><time>15:20:31</time><span class="log-info">[ INFO ]</span> Plantilla: integración pendiente</p><p><time>15:21:02</time><span class="log-wait">[ WAIT ]</span> Creación de VM: no ejecutada</p></div>
  <div class="panel-actions"><a class="button button-secondary" href="<?= sv_url('alumno/dashboard.php') ?>">Volver al panel</a><a class="button" href="<?= sv_url('alumno/sesion.php') ?>">Ver pantalla de sesión (demo)</a></div>
</section>
<?php sv_page_end(); ?>
