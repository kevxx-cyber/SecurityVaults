<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('usuario');
sv_page_start('Sesión activa', 'student', 'dashboard', 'SECURITYVAULTS / ALUMNO / SESIÓN');
sv_page_heading('Sesión activa', 'Consulta el tiempo restante y los cinco retos de tu laboratorio.', 'LABORATORIO EN CURSO', 'PANTALLA / 13');
?>
<section class="session-status-bar"><div><span class="status-pill active"><span></span>SESIÓN DE DEMOSTRACIÓN</span><strong>Ubuntu Desktop</strong></div><div class="session-timer"><span>TIEMPO RESTANTE · DEMO</span><strong data-demo-timer="3600">60:00</strong></div></section>
<div class="two-column-layout session-layout">
  <section class="panel connection-panel">
    <?php sv_panel_heading('Acceso al laboratorio', 'La forma de conexión desde el navegador sigue pendiente de decidir y probar.', 'CONEXIÓN'); ?>
    <div class="connection-placeholder"><span class="connection-icon">⌁</span><strong>Acceso pendiente de integración</strong><p>No se muestran IP, credenciales ni enlaces de conexión ficticios.</p></div>
    <div class="detail-list"><div><span>Sistema</span><strong>Ubuntu Desktop</strong></div><div><span>Duración prevista</span><strong>60 minutos</strong></div><div><span>Estado Proxmox</span><strong class="text-muted">No conectado</strong></div></div>
  </section>
  <section class="panel challenges-panel">
    <?php sv_panel_heading('Tus retos', 'Introduce la respuesta de cada nivel. Las respuestas correctas nunca se mostrarán.', '5 NIVELES'); ?>
    <div class="student-challenges">
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <article class="student-challenge"><div class="challenge-number">0<?= $i ?></div><div class="challenge-info"><strong>Reto nivel <?= $i ?></strong><small><?= [1 => '10 puntos', 2 => '15 puntos', 3 => '20 puntos', 4 => '25 puntos', 5 => '30 puntos'][$i] ?></small></div><button class="button button-secondary button-small" type="button" data-modal-open data-title="Enviar respuesta" data-message="La comprobación de flags se realizará en PHP contra el dato protegido de MariaDB. En esta demo no se envía ni se guarda la respuesta." data-confirm-label="Entendido">Enviar</button></article>
      <?php endfor; ?>
    </div>
    <div class="challenge-extra-actions"><button class="button button-secondary" type="button" data-modal-open data-screen="18" data-title="Comprar pista" data-message="La compra de pistas comprobará el saldo en el servidor y registrará el gasto. En esta demo no se descuentan puntos." data-confirm-label="Confirmar compra">Comprar pista</button><button class="text-button" type="button" data-modal-open data-screen="19" data-title="Saldo insuficiente" data-message="Este aviso corresponde al caso en el que el saldo no permite comprar una pista. No se ha realizado ninguna compra." data-confirm-label="Entendido">Probar aviso de saldo</button></div>
  </section>
</div>
<div class="session-footer-actions"><a class="button button-secondary" href="<?= sv_url('alumno/progreso.php') ?>">Mi progreso</a><button class="button button-danger" type="button" data-modal-open data-screen="20" data-title="Finalizar sesión" data-message="¿Quieres terminar esta sesión? En la demo no se cerrará ni eliminará ninguna máquina." data-confirm-label="Confirmar finalización" data-confirm-go="<?= sv_url('alumno/finalizada.php') ?>">Finalizar sesión</button></div>
<?php sv_page_end(); ?>
