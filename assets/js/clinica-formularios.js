document.addEventListener('DOMContentLoaded', () => {
  const formDialog = document.getElementById('clinic-form-dialog');
  const stateDialog = document.getElementById('clinic-state-dialog');
  if (!formDialog || !stateDialog) return;

  const form = document.getElementById('clinic-record-form');
  const title = document.getElementById('clinic-form-title');
  const error = document.getElementById('clinic-form-error');
  const moduleName = formDialog.dataset.module;
  const base = `index.php?url=${encodeURIComponent(moduleName)}`;
  const label = document.querySelector('.clinic-list-heading h1')?.textContent.replace(/^Gestión de\s*/i, '') || 'registro';

  function openRegister() {
    form.reset();
    error.hidden = true;
    form.action = `${base}&action=registrar`;
    form.elements.id_registro.value = '0';
    title.textContent = `Registrar ${label}`;
    for (const field of form.querySelectorAll('input[type="password"], input[type="file"]')) {
      field.required = true;
    }
    formDialog.showModal();
  }

  async function openEdit(id) {
    form.reset();
    error.hidden = true;
    form.action = `${base}&action=modificar`;
    form.elements.id_registro.value = id;
    title.textContent = `Modificar ${label}`;
    for (const field of form.querySelectorAll('input[type="password"], input[type="file"]')) {
      field.required = false;
    }
    formDialog.showModal();
    try {
      const response = await fetch(`${base}&action=obtener&id=${encodeURIComponent(id)}`, { credentials: 'same-origin', cache: 'no-store' });
      const result = await response.json();
      if (!response.ok || !result.status) throw new Error(result.msj || 'No se pudo cargar el registro.');
      for (const [key, value] of Object.entries(result.data || {})) {
        const field = form.elements.namedItem(key);
        if (!field || field.type === 'file' || field.type === 'password') continue;
        field.value = field.type === 'datetime-local' && value ? String(value).replace(' ', 'T').slice(0, 16) : (value ?? '');
      }
    } catch (exception) {
      error.textContent = exception.message || 'No se pudo cargar el registro.';
      error.hidden = false;
      form.querySelector('button[type="submit"]').disabled = true;
    }
  }

  document.querySelector('[data-clinic-open="registrar"]')?.addEventListener('click', () => {
    form.querySelector('button[type="submit"]').disabled = false;
    openRegister();
  });
  document.querySelectorAll('[data-clinic-edit]').forEach(button => button.addEventListener('click', () => {
    form.querySelector('button[type="submit"]').disabled = false;
    openEdit(button.dataset.clinicEdit);
  }));
  document.querySelectorAll('[data-clinic-state]').forEach(button => button.addEventListener('click', () => {
    const restoring = button.dataset.clinicState === '1';
    const stateForm = stateDialog.querySelector('form');
    stateForm.elements.id_registro.value = button.dataset.clinicId;
    stateForm.elements.valor_estado.value = restoring ? '1' : '0';
    document.getElementById('clinic-state-title').textContent = restoring ? 'Restaurar registro' : 'Enviar a inactivos';
    document.getElementById('clinic-state-description').textContent = restoring
      ? 'El registro volverá a los activos.'
      : 'El registro conservará su información y podrá restaurarse desde Inactivos.';
    document.getElementById('clinic-state-submit').textContent = restoring ? 'Restaurar' : 'Desactivar';
    stateDialog.showModal();
  }));
  document.querySelectorAll('[data-clinic-close]').forEach(button => button.addEventListener('click', () => button.closest('dialog')?.close()));
});
