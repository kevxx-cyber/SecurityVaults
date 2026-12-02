<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
sv_page_start('Inicio', 'public', '', 'SECURITYVAULTS / INICIO');
?>
<section class="hero hero-home">
  <div class="hero-copy">
    <div class="eyebrow"><span class="live-dot"></span> LABORATORIOS AISLADOS · FORMACIÓN</div>
    <h1>Practica. Aprende.<br><span>Mejora tu seguridad.</span></h1>
    <p>SecurityVaults es una plataforma para practicar ciberseguridad en máquinas virtuales aisladas, con retos organizados por niveles y sesiones temporales.</p>
    <div class="hero-actions">
      <a class="button" href="<?= sv_url('registro.php') ?>">Crear cuenta <span aria-hidden="true">↗</span></a>
      <a class="button button-secondary" href="<?= sv_url('login.php') ?>">Iniciar sesión</a>
    </div>
    <div class="hero-footnote"><span class="status-dot"></span> Entornos separados para practicar sin afectar a otros usuarios</div>
  </div>
  <div class="hero-terminal" aria-label="Vista decorativa de una consola">
    <div class="terminal-bar"><span></span><span></span><span></span><b>securityvaults://labs</b></div>
    <div class="terminal-content">
      <p class="terminal-muted">SECURITYVAULTS / LAB ENVIRONMENT</p>
      <p><span class="terminal-prompt">$</span> iniciar_entorno --aislado</p>
      <p class="terminal-ok">[ OK ] Entorno de prácticas definido</p>
      <p class="terminal-ok">[ OK ] Retos organizados por niveles</p>
      <p class="terminal-wait">[ INFO ] Preparación de máquinas: integración pendiente</p>
      <div class="terminal-cursor-line"><span class="terminal-prompt">$</span> <span class="cursor"></span></div>
    </div>
  </div>
</section>
<section class="feature-grid">
  <article class="feature-card"><span class="feature-index">01 / ACCESO</span><h2>Tu espacio</h2><p>Entra con tu cuenta y consulta tu actividad y progreso.</p></article>
  <article class="feature-card"><span class="feature-index">02 / LABORATORIOS</span><h2>Retos por niveles</h2><p>Cada sistema tendrá cinco retos y una sesión de duración limitada.</p></article>
  <article class="feature-card"><span class="feature-index">03 / AISLAMIENTO</span><h2>Máquinas temporales</h2><p>Las máquinas se prepararán para las sesiones y se eliminarán al terminar.</p></article>
</section>
<section class="home-process">
  <div class="section-heading"><div><span class="eyebrow">CÓMO FUNCIONA</span><h2>Un laboratorio, paso a paso</h2><p>El recorrido previsto para practicar dentro de un entorno separado.</p></div></div>
  <div class="process-grid">
    <article class="process-card"><span>01</span><h3>Accede a tu cuenta</h3><p>Entra en tu espacio y consulta los sistemas disponibles para practicar.</p></article>
    <article class="process-card"><span>02</span><h3>Elige un sistema</h3><p>Selecciona un laboratorio y solicita una sesión temporal cuando esté disponible.</p></article>
    <article class="process-card"><span>03</span><h3>Resuelve los retos</h3><p>Completa los cinco niveles y consulta el progreso guardado en tu cuenta.</p></article>
  </div>
</section>
<section class="home-cta">
  <div><span class="eyebrow">EMPIEZA CUANDO QUIERAS</span><h2>Tu siguiente práctica empieza aquí.</h2><p>Crea tu cuenta para acceder al espacio de alumno.</p></div>
  <a class="button" href="<?= sv_url('registro.php') ?>">Crear cuenta <span aria-hidden="true">↗</span></a>
</section>
<?php sv_page_end(); ?>
