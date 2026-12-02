<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
sv_require_role('admin');
$data = require SV_ROOT . '/src/includes/demo-data.php';
sv_page_start('Usuarios', 'admin', 'users', 'SECURITYVAULTS / ADMINISTRACIÓN / USUARIOS');
sv_page_heading('Usuarios', 'Consulta las cuentas y revisa su estado. Las acciones de administración se validarán en el servidor.', 'GESTIÓN DE CUENTAS', 'PANTALLA / 07');
?>
<section class="panel">
  <?php sv_panel_heading('Listado de usuarios', 'Busca una cuenta y consulta sus datos generales.', 'CUENTAS'); ?>
  <div class="panel-toolbar"><label class="search-field"><span aria-hidden="true">⌕</span><input type="search" placeholder="Buscar usuario o correo..." aria-label="Buscar usuario" data-filter-input="users-table"></label><span class="panel-aside">3 CUENTAS DE EJEMPLO</span></div>
  <div class="table-wrap"><table class="data-table" id="users-table"><thead><tr><th>Usuario</th><th>Correo</th><th>Estado</th><th>Sesiones</th><th>Puntos</th><th>Acciones</th></tr></thead><tbody>
  <?php foreach ($data['users'] as $user): ?>
    <tr data-filter-row><td><div class="user-cell"><span class="user-avatar-small"><?= sv_e(strtoupper(substr($user['name'], 0, 2))) ?></span><strong><?= sv_e($user['name']) ?></strong></div></td><td><?= sv_e($user['email']) ?></td><td><span class="status-pill <?= $user['status'] === 'Activo' ? 'active' : 'blocked' ?>"><span></span><?= sv_e($user['status']) ?></span></td><td><?= (int) $user['sessions'] ?></td><td><?= (int) $user['points'] ?></td><td><div class="table-actions"><button class="button button-secondary button-small" type="button" data-modal-open data-title="Gestionar usuario" data-message="La gestión de sesiones y máquinas de esta cuenta se conectará al backend. No se ha modificado ningún dato." data-confirm-label="Entendido">Gestionar</button><button class="button button-danger button-small" type="button" data-modal-open data-screen="17" data-title="Bloquear usuario" data-message="Vas a solicitar el bloqueo de <?= sv_e($user['name']) ?>. En esta vista previa no se bloqueará la cuenta." data-confirm-label="Confirmar bloqueo">Bloquear</button></div></td></tr>
  <?php endforeach; ?>
  </tbody></table></div>
  <div class="empty-filter" data-filter-empty hidden>No se han encontrado usuarios con ese texto.</div>
  <div class="panel-footnote">Las acciones reales deberán comprobar el rol de administrador, la propiedad de las sesiones, registrar la operación y validar CSRF.</div>
</section>
<?php sv_page_end(); ?>
