document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('clinic-record-form');
  const source = form?.elements.namedItem('mediciones_json');
  const container = document.querySelector('[data-measure-rows]');
  if (!source || !container) return;
  const fields = [['nombre','Medición','text'],['valor','Resultado','number'],['unidad','Unidad','text'],['minimo','Límite inferior','number'],['maximo','Límite superior','number'],['referencia','Referencia / contexto','text']];
  function sync() {
    source.value = JSON.stringify([...container.children].map(row => Object.fromEntries(fields.map(([key]) => [key, row.querySelector(`[data-value="${key}"]`).value]))));
  }
  function add(values = {}) {
    const row = document.createElement('div');
    row.className = 'clinic-form-grid';
    row.style.cssText = 'padding:12px 0;border-bottom:1px solid #e7a6bb';
    fields.forEach(([key, title, type]) => {
      const label = document.createElement('label'); label.className = 'clinic-form-field'; label.textContent = title;
      const input = document.createElement('input'); input.type = type; input.dataset.value = key; input.value = values[key] ?? '';
      input.required = ['nombre','valor','unidad'].includes(key);
      if (type === 'number') input.step = 'any'; else input.maxLength = 180;
      label.append(input); row.append(label);
    });
    const output = document.createElement('strong'); output.setAttribute('aria-live','polite');
    function update() {
      const value = row.querySelector('[data-value="valor"]').value;
      const low = row.querySelector('[data-value="minimo"]').value;
      const high = row.querySelector('[data-value="maximo"]').value;
      row.querySelector('[data-value="maximo"]').setCustomValidity(low !== '' && high !== '' && Number(low) > Number(high) ? 'El máximo debe ser mayor o igual al mínimo.' : '');
      const status = value === '' ? 'Sin resultado' : low !== '' && Number(value) < Number(low) ? 'Bajo' : high !== '' && Number(value) > Number(high) ? 'Alto' : low !== '' && high !== '' ? 'En rango' : 'Sin referencia completa';
      output.textContent = status;
      output.style.color = status === 'En rango' ? '#21634b' : ['Bajo','Alto'].includes(status) ? '#a3185b' : '#665b62';
      sync();
    }
    const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'clinic-dialog-secondary'; remove.textContent = 'Quitar medición';
    remove.addEventListener('click', () => { row.remove(); sync(); });
    row.append(output, remove); container.append(row); row.addEventListener('input', update); update();
  }
  document.querySelector('[data-measure-add]').addEventListener('click', () => { if (container.children.length < 60) add(); });
  document.querySelector('[data-measure-preset]')?.addEventListener('click', () => {
    const names = [
      'Endometrio', 'Cuello uterino', 'Útero · longitudinal', 'Útero · transverso', 'Útero · anteroposterior',
      'Ovario izquierdo · longitudinal', 'Ovario izquierdo · transverso', 'Ovario izquierdo · anteroposterior',
      'Ovario derecho · longitudinal', 'Ovario derecho · transverso', 'Ovario derecho · anteroposterior'
    ];
    container.replaceChildren(); names.forEach(nombre => add({nombre, unidad: 'cm'}));
    sync();
  });
  source.addEventListener('change', () => {
    const values = JSON.parse(source.value || '[]'); container.replaceChildren(); values.forEach(add);
  });
  form.addEventListener('reset', () => container.replaceChildren());
  form.addEventListener('submit', sync);
});
