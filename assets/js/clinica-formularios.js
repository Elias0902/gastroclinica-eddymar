document.addEventListener('DOMContentLoaded', () => {
  const formDialog = document.getElementById('clinic-form-dialog');
  const stateDialog = document.getElementById('clinic-state-dialog');
  if (!formDialog || !stateDialog) return;

  const form = document.getElementById('clinic-record-form');
  const cytology = form.querySelector('[data-clinic-boolean="citologia"]');
  const cytologyValue = form.elements.namedItem('citologia');
  const colposcopy = form.elements.namedItem('colposcopia_estado');
  const colposcopyReason = form.elements.namedItem('colposcopia_motivo');

  function updateStudyFields() {
    if (cytology) {
      const value = cytologyValue.value;
      cytology.checked = ['true', 'si'].includes(value);
      cytology.indeterminate = !['true', 'si', 'false', 'no'].includes(value);
      document.getElementById('clinic-citologia-estado').textContent =
        ({true:'Sí', si:'Sí', false:'No', no:'No', pendiente:'Pendiente', no_aplica:'No aplica'})[value] || 'Sin registrar';
    }
    if (colposcopyReason) colposcopyReason.required = colposcopy.value === 'alterada';
  }

  cytology?.addEventListener('change', () => {
    cytologyValue.value = String(cytology.checked);
    updateStudyFields();
  });
  colposcopy?.addEventListener('change', updateStudyFields);
  form.addEventListener('reset', () => queueMicrotask(updateStudyFields));
  const title = document.getElementById('clinic-form-title');
  const error = document.getElementById('clinic-form-error');
  const moduleName = formDialog.dataset.module;
  const base = `index.php?url=${encodeURIComponent(moduleName)}`;
  const label = document.querySelector('.clinic-list-heading h1')?.textContent.replace(/^Gestión de\s*/i, '') || 'registro';
  const patientBirthDate = moduleName === 'pacientes' ? form.elements.namedItem('fecha_nacimiento') : null;
  const patientBirthDateText = moduleName === 'pacientes' ? document.getElementById('clinic-field-fecha_nacimiento-text') : null;
  const patientBirthDatePicker = moduleName === 'pacientes' ? document.getElementById('clinic-field-fecha_nacimiento-picker') : null;
  const patientAgeMessage = document.getElementById('clinic-patient-age');
  const guardianFields = ['representante_nombres', 'representante_apellidos', 'parentesco_o_vinculo']
    .map(name => form.elements.namedItem(name))
    .filter(Boolean);
  const financeLines = form.querySelector('[data-finance-lines]');
  function clearFinanceLines() {
    if (financeLines) financeLines.replaceChildren();
  }
  function addFinanceLine(values = {}) {
    if (!financeLines) return;
    const type = financeLines.dataset.financeLines;
    const template = document.getElementById('clinic-template-' + type);
    if (!template) return;
    const row = template.content.firstElementChild.cloneNode(true);
    if (type === 'aplicacion') {
      row.querySelector('[name="cargo_id[]"]').value = values.id_cargo ?? '';
      row.querySelector('[name="monto_aplicado[]"]').value = values.monto ?? '';
    } else {
      row.querySelector('[name="detalle_insumo[]"]').value = values.id_insumo ?? '';
      row.querySelector('[name="detalle_cantidad[]"]').value = values.cantidad ?? '';
      row.querySelector('[name="detalle_costo[]"]').value = values.costo ?? '';
    }
    row.querySelector('[data-finance-remove]').addEventListener('click', () => row.remove());
    financeLines.append(row);
  }
  document.querySelector('[data-finance-add]')?.addEventListener('click', () => addFinanceLine());

  function updatePatientAge() {
    if (!patientBirthDate || !patientBirthDateText || !patientBirthDatePicker || !patientAgeMessage) return;

    patientBirthDateText.setCustomValidity('');
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    patientBirthDatePicker.max = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
    if (!patientBirthDate.value) {
      guardianFields.forEach(field => { field.required = false; });
      patientAgeMessage.textContent = 'Escribe DD/MM/AAAA (o los 8 dígitos) o selecciona la fecha en el calendario.';
      return;
    }

    const [year, month, day] = patientBirthDate.value.split('-').map(Number);
    const birth = new Date(0);
    birth.setFullYear(year, month - 1, day);
    birth.setHours(0, 0, 0, 0);
    if (birth.getFullYear() !== year || birth.getMonth() !== month - 1 || birth.getDate() !== day) return;

    if (birth > today) {
      guardianFields.forEach(field => { field.required = false; });
      patientBirthDateText.setCustomValidity('La fecha de nacimiento no puede ser futura.');
      patientAgeMessage.textContent = 'La fecha de nacimiento no puede ser futura.';
      return;
    }

    let age = today.getFullYear() - year;
    if (today.getMonth() + 1 < month || (today.getMonth() + 1 === month && today.getDate() < day)) age--;
    const isMinor = age < 18;
    guardianFields.forEach(field => { field.required = isMinor; });
    patientAgeMessage.textContent = `Edad calculada: ${age} años. ${isMinor ? 'Por ser menor de edad, registra un representante.' : 'El representante es opcional a partir de los 18 años.'}`;
  }

  function syncPatientBirthDate() {
    if (!patientBirthDate || !patientBirthDateText || !patientBirthDatePicker) return;

    const value = patientBirthDateText.value.trim();
    patientBirthDateText.setCustomValidity('');
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    patientBirthDatePicker.max = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
    if (!value) {
      patientBirthDate.value = '';
      patientBirthDatePicker.value = '';
      updatePatientAge();
      return;
    }

    let year;
    let month;
    let day;
    const localDate = value.match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
    const compactDate = value.match(/^(\d{2})(\d{2})(\d{4})$/);
    const isoDate = value.match(/^(\d{4})-(\d{2})-(\d{2})$/);
    if (localDate) {
      [, day, month, year] = localDate;
    } else if (compactDate) {
      [, day, month, year] = compactDate;
    } else if (isoDate) {
      [, year, month, day] = isoDate;
    } else {
      patientBirthDate.value = '';
      patientBirthDatePicker.value = '';
      guardianFields.forEach(field => { field.required = false; });
      patientBirthDateText.setCustomValidity('Usa el formato DD/MM/AAAA, 8 dígitos o elige una fecha del calendario.');
      patientAgeMessage.textContent = 'Usa el formato DD/MM/AAAA, 8 dígitos o elige una fecha del calendario.';
      return;
    }

    const birth = new Date(0);
    birth.setFullYear(Number(year), Number(month) - 1, Number(day));
    birth.setHours(0, 0, 0, 0);
    if (birth.getFullYear() !== Number(year) || birth.getMonth() !== Number(month) - 1 || birth.getDate() !== Number(day)) {
      patientBirthDate.value = '';
      patientBirthDatePicker.value = '';
      guardianFields.forEach(field => { field.required = false; });
      patientBirthDateText.setCustomValidity('Ingresa una fecha de calendario válida.');
      patientAgeMessage.textContent = 'Ingresa una fecha de calendario válida.';
      return;
    }

    patientBirthDate.value = `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
    patientBirthDatePicker.value = patientBirthDate.value;
    patientBirthDateText.value = `${String(day).padStart(2, '0')}/${String(month).padStart(2, '0')}/${year}`;
    updatePatientAge();
  }

  function setPatientBirthDate(value) {
    if (!patientBirthDate || !patientBirthDateText || !patientBirthDatePicker) return;
    const isoDate = value ? String(value).slice(0, 10) : '';
    patientBirthDate.value = isoDate;
    patientBirthDatePicker.value = isoDate;
    const match = isoDate.match(/^(\d{4})-(\d{2})-(\d{2})$/);
    patientBirthDateText.value = match ? `${match[3]}/${match[2]}/${match[1]}` : '';
    updatePatientAge();
  }

  if (patientBirthDateText && patientBirthDatePicker) {
    patientBirthDateText.addEventListener('input', syncPatientBirthDate);
    patientBirthDateText.addEventListener('change', syncPatientBirthDate);
    patientBirthDatePicker.addEventListener('change', () => setPatientBirthDate(patientBirthDatePicker.value));
  }

  let formOpening = 0;
  function openRegister() {
    ++formOpening;
    form.reset();
    clearFinanceLines();
    if (moduleName === 'compras_insumos_clinica') addFinanceLine();
    form.querySelectorAll('[disabled]').forEach(field => { field.disabled = false; });
    document.getElementById('clinic-finance-edit-note')?.setAttribute('hidden', '');
    if (['cargos_clinica','pagos_clinica','movimientos_insumo_clinica','compras_insumos_clinica'].includes(moduleName)) {
      const now = new Date();
      const local = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}T${String(now.getHours()).padStart(2, '0')}:${String(now.getMinutes()).padStart(2, '0')}`;
      form.querySelectorAll('input[type="datetime-local"]').forEach(field => { if (!field.value) field.value = local; });
      if (moduleName === 'cargos_clinica') form.elements.namedItem('cantidad').value = '1';
    }
    error.hidden = true;
    form.action = `${base}&action=registrar`;
    form.elements.id_registro.value = '0';
    title.textContent = `Registrar ${label}`;
    setPatientBirthDate('');
    for (const field of form.querySelectorAll('input[type="password"], input[type="file"]')) {
      field.required = field.name !== 'comprobante_pago';
    }
    formDialog.showModal();
  }

  async function openEdit(id) {
    const opening = ++formOpening;
    form.reset();
    clearFinanceLines();
    form.querySelectorAll('[disabled]').forEach(field => { field.disabled = false; });
    document.getElementById('clinic-finance-edit-note')?.setAttribute('hidden', '');
    error.hidden = true;
    form.action = `${base}&action=modificar`;
    form.elements.id_registro.value = id;
    title.textContent = `Modificar ${label}`;
    for (const field of form.querySelectorAll('input[type="password"], input[type="file"]')) {
      field.required = false;
    }
    formDialog.showModal();
    const submit = form.querySelector('button[type="submit"]');
    submit.disabled = true;
    try {
      const response = await fetch(`${base}&action=obtener&id=${encodeURIComponent(id)}`, { credentials: 'same-origin', cache: 'no-store' });
      const result = await response.json();
      if (opening !== formOpening) return;
      if (!response.ok || !result.status) throw new Error(result.msj || 'No se pudo cargar el registro.');
      for (const [key, value] of Object.entries(result.data || {})) {
        const field = form.elements.namedItem(key);
        if (!field || field.type === 'file' || field.type === 'password') continue;
        if (key === 'fecha_nacimiento' && patientBirthDateText) {
          setPatientBirthDate(value ?? '');
          continue;
        }
        field.value = field.type === 'datetime-local' && value ? String(value).replace(' ', 'T').slice(0, 16) : (value ?? '');
        if (key === 'mediciones_json' || key === 'mediciones_estudio_json') field.dispatchEvent(new Event('change'));
      }
      updateStudyFields();
      if (moduleName === 'pagos_clinica') {
        (result.data?.aplicaciones || []).forEach(item => addFinanceLine(item));
        if (result.data?.solo_metadata) {
          document.getElementById('clinic-finance-edit-note')?.removeAttribute('hidden');
          for (const field of form.querySelectorAll('input[name], select[name]')) {
            if (!['csrf_clinica', 'id_registro', 'filtro_actual', 'referencia'].includes(field.name)) field.disabled = true;
          }
          form.querySelector('[data-finance-add]')?.setAttribute('disabled', '');
          form.querySelectorAll('[data-finance-remove]').forEach(button => { button.disabled = true; });
        }
      }
      if (moduleName === 'compras_insumos_clinica') {
        (result.data?.detalles || []).forEach(item => addFinanceLine(item));
      }
      if (moduleName === 'movimientos_insumo_clinica') {
        for (const field of form.querySelectorAll('input[name], select[name]')) {
          if (!['csrf_clinica', 'id_registro', 'filtro_actual'].includes(field.name)) field.disabled = true;
        }
      }
      updatePatientAge();
      submit.disabled = false;
    } catch (exception) {
      if (opening !== formOpening) return;
      error.textContent = exception.message || 'No se pudo cargar el registro.';
      error.hidden = false;
      form.querySelector('button[type="submit"]').disabled = true;
    }
  }

  const editId = new URLSearchParams(location.search).get('editar');
  if (editId && /^\d+$/.test(editId)) openEdit(editId);
  if (!editId && new URLSearchParams(location.search).get('crear') === '1') {
    openRegister();
    const patientId = new URLSearchParams(location.search).get('paciente');
    const patientSelect = form.elements.namedItem('id_paciente');
    if (patientSelect && patientId && /^\d+$/.test(patientId)) patientSelect.value = patientId;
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
    const reversing = moduleName === 'movimientos_insumo_clinica';
    const annulling = ['cargos_clinica', 'pagos_clinica', 'compras_insumos_clinica'].includes(moduleName);
    const stateForm = stateDialog.querySelector('form');
    stateForm.reset();
    stateForm.action = reversing ? base + '&action=revertir' : base + '&action=estado';
    stateForm.elements.id_registro.value = button.dataset.clinicId;
    stateForm.elements.valor_estado.value = restoring ? '1' : '0';
    document.getElementById('clinic-state-title').textContent = reversing ? 'Revertir movimiento' : (annulling ? 'Anular registro' : (restoring ? 'Restaurar registro' : 'Enviar a inactivos'));
    document.getElementById('clinic-state-description').textContent = reversing
      ? 'Se creará un movimiento opuesto y se conservará el original.'
      : annulling ? 'El registro y el motivo de anulación conservarán el historial.'
      : restoring
      ? 'El registro volverá a los activos.'
      : 'El registro conservará su información y podrá restaurarse desde Inactivos.';
    document.getElementById('clinic-state-submit').textContent = reversing ? 'Revertir' : (annulling ? 'Anular' : (restoring ? 'Restaurar' : 'Desactivar'));
    stateDialog.showModal();
  }));
  document.querySelectorAll('[data-clinic-receive]').forEach(button => button.addEventListener('click', () => {
    const dialog = document.getElementById('clinic-receive-dialog');
    if (!dialog) return;
    dialog.querySelector('form').reset();
    dialog.querySelector('[name="id_registro"]').value = button.dataset.clinicReceive;
    dialog.showModal();
  }));
  document.querySelectorAll('[data-clinic-close]').forEach(button => button.addEventListener('click', () => button.closest('dialog')?.close()));
});
