(() => {
  'use strict';

  const backdrop = document.querySelector('[data-modal-backdrop]');
  const dialog = backdrop?.querySelector('[role="dialog"]');
  const titleNode = document.querySelector('[data-modal-title]');
  const messageNode = document.querySelector('[data-modal-message]');
  const screenNode = document.querySelector('[data-modal-screen]');
  const confirmButton = document.querySelector('[data-modal-confirm]');
  let previousFocus = null;
  let confirmDestination = '';
  let confirmationStage = false;

  function openModal({ title = 'Aviso', message = '', screen = 'AVISO', confirmLabel = 'Entendido', destination = '' } = {}) {
    if (!backdrop || !titleNode || !messageNode || !confirmButton) return;
    previousFocus = document.activeElement;
    titleNode.textContent = title;
    messageNode.textContent = message;
    if (screenNode) screenNode.textContent = screen;
    confirmButton.textContent = confirmLabel;
    confirmDestination = destination;
    confirmationStage = Boolean(destination || confirmLabel !== 'Entendido');
    backdrop.hidden = false;
    backdrop.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
    confirmButton.focus();
  }

  function closeModal() {
    if (!backdrop) return;
    backdrop.hidden = true;
    backdrop.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
    confirmationStage = false;
    confirmDestination = '';
    if (previousFocus && typeof previousFocus.focus === 'function') previousFocus.focus();
  }

  document.querySelectorAll('[data-modal-open]').forEach((button) => {
    button.addEventListener('click', () => openModal({
      title: button.dataset.title || 'Información',
      message: button.dataset.message || 'Esta acción se habilitará al conectar el backend.',
      screen: button.dataset.screen ? `PANTALLA ${button.dataset.screen}` : 'SECURITYVAULTS / AVISO',
      confirmLabel: button.dataset.confirmLabel || 'Entendido',
      destination: button.dataset.confirmGo || ''
    }));
  });

  document.querySelectorAll('[data-modal-close]').forEach((button) => button.addEventListener('click', closeModal));
  backdrop?.addEventListener('click', (event) => { if (event.target === backdrop) closeModal(); });
  document.addEventListener('keydown', (event) => {
    if (!backdrop || backdrop.hidden) return;
    if (event.key === 'Escape') { closeModal(); return; }
    if (event.key === 'Tab' && dialog) {
      const focusable = Array.from(dialog.querySelectorAll('button:not([disabled]), a[href], input:not([disabled]), select:not([disabled]), textarea:not([disabled])'));
      if (!focusable.length) return;
      const first = focusable[0];
      const last = focusable[focusable.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
  });

  confirmButton?.addEventListener('click', () => {
    if (confirmationStage) {
      if (confirmDestination) { window.location.assign(confirmDestination); return; }
      titleNode.textContent = 'Acción no ejecutada';
      messageNode.textContent = 'Esta es una vista de demostración. No se ha cambiado ningún dato, no se ha enviado ninguna flag y no se ha creado, cerrado ni eliminado ninguna máquina.';
      if (screenNode) screenNode.textContent = 'DEMO / SIN CAMBIOS';
      confirmButton.textContent = 'Cerrar';
      confirmationStage = false;
      confirmDestination = '';
      return;
    }
    closeModal();
  });

  // Selección visual de sistemas. La disponibilidad real se consultará en el servidor.
  const cards = Array.from(document.querySelectorAll('[data-system-card]'));
  const selectedLabel = document.querySelector('[data-selected-system]');
  const requestButton = document.querySelector('[data-request-machine]');
  let selectedSystem = '';
  let selectedAvailable = false;
  cards.forEach((card) => {
    const selectCard = () => {
      cards.forEach((other) => { other.classList.remove('is-selected'); other.setAttribute('aria-pressed', 'false'); });
      card.classList.add('is-selected');
      card.setAttribute('aria-pressed', 'true');
      selectedSystem = card.dataset.systemName || '';
      selectedAvailable = card.dataset.available === 'true';
      if (selectedLabel) selectedLabel.textContent = selectedSystem;
      if (requestButton) requestButton.disabled = !selectedAvailable;
    };
    // Al ser botones nativos, Enter y Espacio ya activan el evento click de forma accesible.
    card.addEventListener('click', selectCard);
  });
  requestButton?.addEventListener('click', () => {
    if (!selectedSystem || !selectedAvailable) return;
    openModal({
      title: 'Solicitud de máquina',
      message: `Has seleccionado ${selectedSystem}. La siguiente pantalla es una simulación visual; no se enviará ninguna solicitud a Proxmox.`,
      screen: 'PANTALLA 12',
      confirmLabel: 'Ver preparación (demo)',
      destination: '/alumno/preparando.php'
    });
  });

  // Filtro local de las tablas; no realiza consultas ni envía datos.
  document.querySelectorAll('[data-filter-input]').forEach((input) => {
    const tableId = input.dataset.filterInput;
    const table = document.getElementById(tableId);
    if (!table) return;
    const rows = Array.from(table.querySelectorAll('[data-filter-row]'));
    const empty = document.querySelector('[data-filter-empty]');
    input.addEventListener('input', () => {
      const query = input.value.trim().toLocaleLowerCase('es');
      let visible = 0;
      rows.forEach((row) => {
        const match = row.textContent.toLocaleLowerCase('es').includes(query);
        row.hidden = !match;
        if (match) visible += 1;
      });
      if (empty) empty.hidden = visible !== 0;
    });
  });

  // Puntos visuales por nivel: la regla definitiva también debe validarse en PHP.
  const levelSelect = document.querySelector('[data-challenge-level]');
  const pointsInput = document.querySelector('[data-challenge-points]');
  const pointsByLevel = { 1: 10, 2: 15, 3: 20, 4: 25, 5: 30 };
  function updatePoints() {
    if (levelSelect && pointsInput) pointsInput.value = String(pointsByLevel[levelSelect.value] || 10);
  }
  levelSelect?.addEventListener('change', updatePoints);
  updatePoints();

  // Indicador orientativo de contraseña; nunca sustituye las comprobaciones del servidor.
  const passwordInput = document.querySelector('[data-password-strength]');
  const strengthBar = document.querySelector('[data-strength-bar]');
  const strengthText = document.querySelector('[data-strength-text]');
  const confirmPassword = document.querySelector('[data-password-confirm]');
  function passwordScore(value) {
    let score = 0;
    if (value.length >= 12) score++;
    if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
    if (/\d/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;
    return score;
  }
  passwordInput?.addEventListener('input', () => {
    const score = passwordScore(passwordInput.value);
    if (strengthBar) {
      strengthBar.className = `strength-fill strength-${score}`;
    }
    if (strengthText) strengthText.textContent = ['Usa al menos 12 caracteres.', 'Muy débil', 'Débil', 'Correcta', 'Más robusta'][score];
  });
  const registerForm = document.querySelector('[data-register-form]');
  registerForm?.addEventListener('submit', (event) => {
    if (passwordInput && confirmPassword && passwordInput.value !== confirmPassword.value) {
      event.preventDefault();
      openModal({ title: 'Revisa la contraseña', message: 'Las dos contraseñas no coinciden. No se ha enviado el formulario.', screen: 'VALIDACIÓN', confirmLabel: 'Entendido' });
    }
  });

  // Formularios de vista previa: no transmiten ni guardan contraseñas, correos o flags.
  document.querySelectorAll('[data-demo-form]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (event.defaultPrevented) return;
      event.preventDefault();
      openModal({
        title: 'Integración pendiente',
        message: 'La pantalla está preparada visualmente. El backend todavía no procesa este formulario y no se ha guardado ningún dato.',
        screen: 'DEMO / FORMULARIO',
        confirmLabel: 'Entendido'
      });
    });
  });

  // Temporizador solo visual. No controla ni finaliza una sesión real.
  const timer = document.querySelector('[data-demo-timer]');
  if (timer) {
    let seconds = Math.max(0, Number.parseInt(timer.dataset.demoTimer || '3600', 10));
    const paintTimer = () => {
      const minutes = Math.floor(seconds / 60).toString().padStart(2, '0');
      const remainder = (seconds % 60).toString().padStart(2, '0');
      timer.textContent = `${minutes}:${remainder}`;
      if (seconds <= 300) timer.classList.add('timer-warning');
    };
    paintTimer();
    window.setInterval(() => { if (seconds > 0) seconds -= 1; paintTimer(); }, 1000);
  }
})();
