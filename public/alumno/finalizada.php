<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('usuario');
sv_page_start('Sesión finalizada', 'student', 'dashboard', 'SECURITYVAULTS / ALUMNO / RESULTADO');
sv_page_heading('Sesión finalizada', 'Consulta el resumen de la sesión cuando el laboratorio se haya cerrado.', 'RESUMEN DE SESIÓN', 'PANTALLA / 14');
?>
<section class="result-card panel"><div class="result-icon">✓</div><span class="eyebrow">VISTA DE RESULTADO</span><h2>Sesión de demostración finalizada</h2><p>Esta pantalla sirve para mostrar el resultado previsto. No se ha cerrado ni eliminado ninguna máquina real.</p>
  <div class="result-stats"><div><span>Retos resueltos</span><strong>— / 5</strong></div><div><span>Puntos obtenidos</span><strong>—</strong></div><div><span>Duración</span><strong>—</strong></div></div>
  <a class="button" href="<?= sv_url('alumno/dashboard.php') ?>">Volver al panel</a>
</section>
<?php sv_page_end(); ?>
