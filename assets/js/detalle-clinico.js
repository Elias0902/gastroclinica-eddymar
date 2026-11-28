document.addEventListener('DOMContentLoaded', () => {
    const patientDialog = document.getElementById('clinic-patient-dialog');
    const patientContent = document.getElementById('clinic-patient-content');
    const imageDialog = document.getElementById('clinic-image-dialog');
    const image = document.getElementById('clinic-image-large');
    const stage = document.getElementById('clinic-image-stage');
    const escape = value => String(value ?? '').replace(/[&<>"']/g, char => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[char]);
    const show = value => value === null || value === undefined || value === '' ? 'Sin registrar' : escape(value);
    const field = (label, value) => `<div class="clinic-detail-field"><dt>${escape(label)}</dt><dd>${show(value)}</dd></div>`;
    const block = (title, body, empty) => `<section class="clinic-detail-section"><h3>${escape(title)}</h3>${body || `<p class="clinic-detail-empty">${escape(empty)}</p>`}</section>`;
    const list = (items, render, empty) => items?.length ? `<div class="clinic-detail-list">${items.map(render).join('')}</div>` : `<p class="clinic-detail-empty">${escape(empty)}</p>`;

    function renderPatient(data) {
        const p = data.paciente;
        const name = `${p.nombres} ${p.apellidos}`;
        document.getElementById('clinic-patient-title').textContent = name;
        const identity = `<div class="clinic-detail-identity"><img src="assets/img/gastroclinica/avatar-paciente.svg" alt="Avatar ilustrado de paciente" width="92" height="92"><div><span class="profile-type-chip">Historia ${show(p.numero_historia)}</span><h3>${escape(name)}</h3><p>${p.activo == 1 ? 'Paciente activa' : 'Paciente inactiva'}</p></div></div>`;
        const contact = `<dl class="clinic-detail-fields">${field('Documento', [p.tipo_documento, p.numero_documento].filter(Boolean).join('-'))}${field('Nacimiento', p.fecha_nacimiento)}${field('Teléfono', p.telefono)}${field('Correo', p.correo)}${field('Dirección', p.direccion)}</dl>`;
        const clinical = `<dl class="clinic-detail-fields">${field('Menarquia (edad)', p.edad_menarquia)}${field('Menopausia (edad)', p.edad_menopausia)}${field('Observaciones administrativas', p.observaciones_administrativas)}</dl>`;
        const representatives = list(data.representantes, r => `<article class="clinic-detail-item"><strong>${escape(r.nombres)} ${escape(r.apellidos)}</strong><p>${show(r.parentesco_o_vinculo)} · ${show(r.telefono)}</p><small>${show(r.tipo_documento)} ${show(r.numero_documento)} · ${show(r.correo)}</small>${r.observaciones ? `<p>${escape(r.observaciones)}</p>` : ''}</article>`, 'No hay representante vigente registrado.');
        const allergies = list(data.alergias, a => `<article class="clinic-detail-item"><strong>${escape(a.sustancia)} · ${escape(a.estado)}</strong><p>${show(a.reaccion)}</p><small>Gravedad: ${show(a.gravedad)}</small>${a.observaciones ? `<p>${escape(a.observaciones)}</p>` : ''}</article>`, 'No hay alergias registradas; esto no confirma ausencia de alergias.');
        const history = list(data.antecedentes, a => `<article class="clinic-detail-item"><strong>${escape(a.categoria)}</strong><p>${escape(a.descripcion)}</p><small>${show(a.fecha_inicio)}${a.observaciones ? ' · ' + escape(a.observaciones) : ''}</small></article>`, 'No hay antecedentes registrados.');
        const consultations = list(data.consultas, c => `<article class="clinic-detail-item"><strong>${escape(c.fecha_atencion)} · ${escape(c.estado)}</strong><p>${show(c.motivo)}</p><small>G / C / A: ${show(c.gestas)} / ${show(c.cesareas)} / ${show(c.abortos)} · Última menstruación: ${show(c.fecha_ultima_menstruacion)}</small>${c.evaluacion ? `<p>${escape(c.evaluacion)}</p>` : ''}</article>`, 'No hay consultas registradas.');
        const gallery = data.imagenes?.length ? `<div class="clinic-detail-gallery">${data.imagenes.map(item => `<article class="clinic-detail-photo"><div>${item.disponible ? `<img src="${escape(item.url)}" alt="${escape(item.descripcion || 'Imagen de estudio')}" loading="lazy">` : '<span>Archivo no disponible</span>'}</div><h4>${show(item.descripcion)}</h4><small>${show(item.tipo_estudio)} · ${show(item.fecha_estudio)}</small>${item.disponible ? `<button type="button" class="clinic-register-button" data-clinic-image="${Number(item.id_imagen)}" data-image-title="${escape(item.descripcion || 'Imagen de estudio')}" data-image-meta="${escape(item.tipo_estudio || '')}">Ver imagen</button>` : ''}</article>`).join('')}</div>` : '<p class="clinic-detail-empty">No hay imágenes de estudios registradas.</p>';
        patientContent.innerHTML = identity + `<div class="clinic-detail-columns">${block('Datos personales y contacto', contact, '')}${block('Datos clínicos', clinical, '')}</div>` + block('Representantes', representatives, '') + block('Alergias', allergies, '') + block('Antecedentes', history, '') + block('Consultas recientes', consultations, '') + block(`Imágenes de estudios (${data.imagenes?.length || 0})`, gallery, '');
    }

    async function openPatient(id) {
        if (!patientDialog) return;
        patientContent.textContent = 'Cargando datos de la paciente…';
        patientDialog.showModal();
        try {
            const response = await fetch(`index.php?url=detalle_paciente_clinica&id=${encodeURIComponent(id)}`, { credentials: 'same-origin', cache: 'no-store' });
            const result = await response.json();
            if (!response.ok || !result.status) throw new Error(result.msj || 'No se pudo cargar el perfil.');
            renderPatient(result.data);
        } catch (error) { patientContent.textContent = error.message; }
    }
    document.querySelectorAll('[data-patient-detail]').forEach(link => link.addEventListener('click', event => { event.preventDefault(); openPatient(link.dataset.patientDetail); }));
    document.querySelector('[data-detail-close]')?.addEventListener('click', () => patientDialog.close());
    const deepLinkId = new URLSearchParams(location.search).get('detalle');
    if (deepLinkId && /^\d+$/.test(deepLinkId)) openPatient(deepLinkId);

    let scale = 1, x = 0, y = 0, drag = null;
    function transform() { image.style.transform = `translate(${x}px, ${y}px) scale(${scale})`; }
    function zoom(delta) { scale = Math.max(1, Math.min(5, Math.round((scale + delta) * 10) / 10)); if (scale === 1) x = y = 0; transform(); }
    document.addEventListener('click', event => {
        const button = event.target.closest?.('[data-clinic-image]');
        if (!button || !imageDialog) return;
        scale = 1; x = y = 0; transform();
        image.src = `index.php?url=detalle_paciente_clinica&action=imagen&id=${encodeURIComponent(button.dataset.clinicImage)}`;
        image.alt = button.dataset.imageTitle || 'Imagen clínica';
        document.getElementById('clinic-image-title').textContent = button.dataset.imageTitle || 'Imagen clínica';
        document.getElementById('clinic-image-meta').textContent = button.dataset.imageMeta || '';
        imageDialog.showModal();
    });
    image?.addEventListener('error', () => { stage.querySelector('p').textContent = 'El archivo de imagen no está disponible en storage.'; });
    document.querySelector('[data-image-close]')?.addEventListener('click', () => imageDialog.close());
    document.querySelectorAll('[data-image-zoom]').forEach(button => button.addEventListener('click', () => {
        if (button.dataset.imageZoom === 'reset') { scale = 1; x = y = 0; transform(); }
        else zoom(button.dataset.imageZoom === 'in' ? .25 : -.25);
    }));
    stage?.addEventListener('wheel', event => { event.preventDefault(); zoom(event.deltaY < 0 ? .15 : -.15); }, { passive: false });
    image?.addEventListener('pointerdown', event => { if (scale <= 1) return; drag = { px: event.clientX - x, py: event.clientY - y }; image.setPointerCapture(event.pointerId); });
    image?.addEventListener('pointermove', event => { if (!drag) return; x = event.clientX - drag.px; y = event.clientY - drag.py; transform(); });
    image?.addEventListener('pointerup', () => { drag = null; });
    image?.addEventListener('pointercancel', () => { drag = null; });
});
