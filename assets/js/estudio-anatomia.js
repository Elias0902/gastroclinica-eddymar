document.addEventListener('DOMContentLoaded', () => {
  const section = document.getElementById('clinic-study-measurements');
  if (!section) return;
  const form = section.closest('form');
  const source = form.elements.namedItem('mediciones_estudio_json');
  const container = section.querySelector('[data-study-groups]');
  const axes = ['Longitudinal', 'Transverso', 'Anteroposterior'];
  const template = [
    { estructura: 'Endometrio', title: 'Endometrio', axes: [], example: 'Ej. lineal' },
    { estructura: 'Cervix', title: 'Cuello uterino', axes: ['Longitud'] },
    { estructura: 'Utero', title: 'Útero', axes },
    { estructura: 'Ovario', lateralidad: 'izquierda', title: 'Ovario izquierdo', axes, example: 'Ej. no visto' },
    { estructura: 'Ovario', lateralidad: 'derecha', title: 'Ovario derecho', axes, example: 'Ej. no visto' },
  ];
  let readers = [];

  function inputFor(parent, caption, options = {}, tag = 'input') {
    const label = document.createElement('label');
    label.className = 'clinic-form-field';
    label.textContent = caption;
    const input = document.createElement(tag);
    Object.assign(input, options);
    label.append(input);
    parent.append(label);
    return input;
  }

  function group(data, preset) {
    const card = document.createElement('fieldset');
    card.className = 'clinic-study-group';
    const legend = document.createElement('legend');
    const side = ['derecha', 'izquierda', 'bilateral'].includes(data.lateralidad) ? ' · ' + data.lateralidad : '';
    legend.textContent = preset?.title ?? data.estructura + side;
    const grid = document.createElement('div');
    grid.className = 'clinic-study-axes';
    card.append(legend, grid);
    const measures = [];
    function axis(m, custom = false) {
      const wrapper = document.createElement('div');
      const name = custom ? inputFor(wrapper, 'Nombre de la medida', { maxLength: 100 }) : null;
      const unit = m.unidad || 'cm';
      const input = inputFor(wrapper, (custom ? 'Medida' : m.nombre) + ' (' + unit + ')', {
        type: 'text', inputMode: 'decimal', pattern: '[0-9]{1,9}([.,][0-9]{1,3})?',
        title: 'Usa un número igual o mayor que cero con hasta tres decimales.', value: m.valor ?? '',
      });
      if (name) {
        const validate = () => name.setCustomValidity(input.value && !name.value.trim() ? 'Escribe el nombre de la medida.' : '');
        wrapper.addEventListener('input', validate);
      }
      grid.append(wrapper);
      measures.push(() => ({ id_medicion: m.id_medicion, nombre: name ? name.value.trim() : m.nombre, valor: input.value.trim() }));
    }
    const saved = data.medidas || [];
    const remaining = new Set(saved);
    for (const name of preset?.axes || []) {
      const existing = saved.find(m => m.nombre === name && m.unidad === 'cm');
      axis(existing || { nombre: name });
      remaining.delete(existing);
    }
    remaining.forEach(m => axis(m));
    const reference = inputFor(card, 'Referencia / descripción', { value: data.descripcion || '', rows: 1, maxLength: 16000, placeholder: preset?.example || '' }, 'textarea');
    if (preset?.estructura !== 'Endometrio') {
      const add = document.createElement('button');
      add.type = 'button';
      add.className = 'clinic-dialog-secondary';
      add.textContent = 'Añadir otra medida';
      add.addEventListener('click', () => axis({}, true));
      card.append(add);
    }
    container.append(card);
    readers.push(() => ({
      id_hallazgo: data.id_hallazgo, estructura: data.estructura, lateralidad: data.lateralidad,
      descripcion: reference.value.trim(),
      medidas: measures.map(read => read()).filter(m => m.id_medicion || m.valor !== ''),
    }));
  }

  function render(saved) {
    container.replaceChildren();
    readers = [];
    const unused = new Set(saved);
    const normalize = name => name.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    for (const preset of template) {
      const side = preset.lateralidad || 'no_aplica';
      const existing = saved.find(g => normalize(g.estructura) === normalize(preset.estructura) && g.lateralidad === side);
      unused.delete(existing);
      group(existing || { estructura: preset.estructura, lateralidad: side }, preset);
    }
    unused.forEach(g => group(g));
  }
  function sync() {
    source.value = JSON.stringify(readers.map(read => read()).filter(g => g.id_hallazgo || g.descripcion || g.medidas.length));
  }
  source.addEventListener('change', () => render(JSON.parse(source.value || '[]')));
  section.addEventListener('input', sync);
  form.addEventListener('submit', sync);
  form.addEventListener('reset', () => {
    source.value = '';
    form.elements.namedItem('revision_anatomia').value = '';
    render([]);
  });
  render([]);
});
