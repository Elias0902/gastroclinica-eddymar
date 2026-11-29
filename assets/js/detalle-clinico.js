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

    const date = value => {
        if (!value) return 'Sin registrar';
        const match = String(value).match(/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}:\d{2}))?/);
        return match ? `${match[3]}/${match[2]}/${match[1]}${match[4] ? ' ' + match[4] : ''}` : String(value);
    };
    const fields = (row, labels) => `<dl class="clinic-detail-fields">${Object.entries(labels).map(([key,label]) => field(label, row[key])).join('')}</dl>`;
    function sections(items) {
        return (items || []).map(s => {
            if (s.titulo === 'Citología') {
                const resultado = {true:'Sí', si:'Sí', false:'No', no:'No', pendiente:'Pendiente', no_aplica:'No aplica'};
                return block(s.titulo, `<p>Se tomó citología: ${show(resultado[s.contenido])}</p>`, '');
            }
            if (s.titulo !== '__mediciones_referencia_v1') return block(s.titulo, `<p>${show(s.contenido)}</p>`, '');
            try {
                return block('Mediciones y referencias', list(JSON.parse(s.contenido), m => {
                    const state = m.minimo != null && Number(m.valor) < Number(m.minimo) ? 'Bajo' : m.maximo != null && Number(m.valor) > Number(m.maximo) ? 'Alto' : m.minimo != null && m.maximo != null ? 'En rango' : 'Sin referencia completa';
                    return `<article class="clinic-detail-item"><strong>${show(m.nombre)}: ${show(m.valor)} ${show(m.unidad)} · ${state}</strong><p>Límites: ${show(m.minimo)} a ${show(m.maximo)} ${show(m.unidad)} · ${show(m.referencia)}</p></article>`;
                }, 'Sin mediciones.'), '');
            } catch { return '<p>No se pudieron mostrar las mediciones.</p>'; }
        }).join('');
    }
    function renderPatient(data) {
        const p = data.paciente;
        const id = Number(p.id_persona);
        const name = `${p.nombres} ${p.apellidos}`;
        document.getElementById('clinic-patient-title').textContent = `Historia clínica · ${name}`;
        const identity = `<div class="clinic-detail-identity"><img src="assets/img/gastroclinica/avatar-paciente.svg" alt="Avatar ilustrado de paciente" width="92" height="92"><div><span class="profile-type-chip">Historia ${show(p.numero_historia)}</span><h3>${escape(name)}</h3><p>${p.activo == 1 ? 'Paciente activa' : 'Paciente inactiva'}</p></div></div>`;
        const actions = `<nav class="clinic-history-actions" aria-label="Acciones de historia clínica"><a class="clinic-register-button" href="index.php?url=detalle_paciente_clinica&action=pdf&id=${id}" target="_blank" rel="noopener">Exportar historia a PDF</a><a class="profile-back" href="index.php?url=pacientes&editar=${id}">Editar identificación</a><a class="profile-back" href="index.php?url=consultas&crear=1&paciente=${id}">Registrar atención</a><a class="profile-back" href="index.php?url=anotaciones_historia">Gestionar anotaciones</a></nav>`;
        const ageBirth = p.fecha_nacimiento ? `${p.edad == null ? 'Edad sin determinar' : `${p.edad} ${Number(p.edad) === 1 ? 'año' : 'años'}`} / ${String(p.fecha_nacimiento).slice(0, 4)}` : null;
        const contact = fields({...p, documento:[p.tipo_documento,p.numero_documento].filter(Boolean).join('-'), edad_nacimiento:ageBirth, nacimiento:date(p.fecha_nacimiento)}, {documento:'Documento',edad_nacimiento:'Edad / año de nacimiento',nacimiento:'Fecha de nacimiento',sexo:'Sexo',direccion:'Dirección',ocupacion:'Oficio / ocupación',telefono:'Teléfono',correo:'Correo'});
        const representatives = list(data.representantes, r => `<article class="clinic-detail-item"><strong>${escape(r.nombres)} ${escape(r.apellidos)}</strong><p>${show(r.parentesco_o_vinculo)} · ${show(r.telefono)}</p></article>`, 'Sin representante vigente registrado.');
        const allergies = list(data.alergias, a => `<article class="clinic-detail-item"><strong>${show(a.sustancia)} · ${show(a.estado)}</strong><p>${show(a.reaccion)}</p><small>Gravedad: ${show(a.gravedad)} · ${show(a.observaciones)}</small></article>`, 'No hay alergias registradas; esto no confirma ausencia de alergias.');
        const history = list(data.antecedentes, a => `<article class="clinic-detail-item"><strong>${show(a.categoria)}</strong><p>${show(a.descripcion)}</p><small>Desde: ${escape(date(a.fecha_inicio))} · Hasta: ${escape(date(a.fecha_fin))} · ${show(a.observaciones)}</small></article>`, 'No hay antecedentes generales registrados.');
        const consultations = list(data.consultas, c => {
            const gynecology = fields({...c,edad_menarquia:p.edad_menarquia,edad_menopausia:p.edad_menopausia,fecha_ultima_menstruacion:date(c.fecha_ultima_menstruacion)}, {antecedentes_ginecologicos:'Antecedentes ginecológicos',antecedentes_obstetricos:'Antecedentes obstétricos',gestas:'Gestas',partos:'Partos',cesareas:'Cesáreas',abortos:'Abortos',edad_menarquia:'Menarquia (edad)',edad_menopausia:'Menopausia (edad)',fecha_ultima_menstruacion:'Última menstruación'});
            const physical = fields(c, {examen_fisico:'Examen físico',altura_cm:'Altura registrada (cm)',peso_kg:'Peso (kg)',tension_sistolica:'Tensión sistólica (mmHg)',tension_diastolica:'Tensión diastólica (mmHg)',evaluacion:'Observaciones de evaluación',notas:'Notas clínicas'});
            const studies = list(c.estudios, e => `<article class="clinic-detail-item"><strong>${show(e.nombre)} · #${Number(e.id_estudio)}</strong><p>${escape(date(e.fecha_estudio))} · ${show(e.estado)}</p><p>${show(e.observaciones)}</p>${(e.hallazgos || []).map(h => `<p><strong>${show(h.nombre)} · ${show(h.lateralidad)}</strong>: ${show(h.descripcion)}</p>${(h.mediciones || []).map(m => `<p>${show(m.nombre)}: ${show(m.valor)} ${show(m.unidad)}</p>`).join('')}`).join('')}</article>`, 'Sin estudios registrados en esta atención.');
            const reports = list(c.informes, i => `<article class="clinic-detail-item"><strong>${show(i.tipo)} · Informe #${Number(i.id_informe)} · Versión ${Number(i.numero_version)} · ${show(i.estado)}</strong>${sections(i.secciones)}<p><strong>Conclusión:</strong> ${show(i.conclusion)}</p>${(i.diagnosticos || []).map(d => `<p>${show(d.descripcion)}</p>`).join('')}<p><strong>Recomendaciones del estudio:</strong> ${show(i.recomendaciones)}</p><a class="profile-back" href="index.php?url=informe_pdf_clinica&id=${Number(i.id_informe)}" target="_blank" rel="noopener">Abrir informe del estudio</a></article>`, 'Sin informes registrados.');
            const prescriptions = list(c.prescripciones, pr => `<article class="clinic-detail-item">${fields(pr,{nombre:'Medicamento',presentacion:'Presentación',indicacion:'Indicación',dosis:'Dosis',via_administracion:'Vía',frecuencia:'Frecuencia',duracion:'Duración',observaciones:'Observaciones'})}</article>`, 'Sin prescripciones registradas.');
            return `<article class="clinic-history-consultation"><h3>Consulta #${Number(c.id_consulta)} · ${escape(date(c.fecha_atencion))}</h3><p>${show(c.profesional)} · ${show(c.estado)}</p><a class="profile-back" href="index.php?url=consultas&editar=${Number(c.id_consulta)}">Editar esta atención</a>${fields(c,{referido_por:'Referida por / procedencia'})}${block('Antecedentes ginecológicos y obstétricos',gynecology,'')}${block('Motivo de consulta',`<p>${show(c.motivo)}</p>`,'')}${block('Examen físico',physical,'')}${block('Estudios: citología, transvaginal y otros',studies,'')}${block('Informes de estudios',reports,'')}${block('Diagnóstico clínico',`<p>${show(c.diagnostico_clinico)}</p>`,'')}${block('Tratamiento y recomendaciones',`<p>${show(c.recomendaciones)}</p>${prescriptions}`,'')}${block('Próxima cita indicada',`<p>${escape(date(c.proxima_cita))}</p><p><strong>Procedimiento previsto:</strong> ${show(c.procedimiento_proxima_visita)}</p>`,'')}</article>`;
        }, 'No hay atenciones registradas.');
        const appointments = list(data.citas, c => `<article class="clinic-detail-item"><strong>${escape(date(c.inicio))} · ${show(c.estado)}</strong><p>${show(c.profesional)} · ${show(c.motivo)}</p></article>`, 'Sin citas registradas en agenda.');
        const notes = list(data.historia, h => `<article class="clinic-detail-item"><strong>${escape(date(h.fecha))} · ${show(h.titulo)}</strong><p>${show(h.contenido)}</p><small>${show(h.profesional)}</small></article>`, 'Sin anotaciones adicionales.');
        const gallery = list(data.imagenes, item => `<article class="clinic-detail-photo">${item.disponible ? `<img src="${escape(item.url)}" alt="${escape(item.descripcion || 'Imagen de estudio')}" loading="lazy"><button type="button" class="clinic-register-button" data-clinic-image="${Number(item.id_imagen)}" data-image-title="${escape(item.descripcion || 'Imagen de estudio')}" data-image-meta="${escape(item.tipo_estudio || '')}">Ver imagen</button>` : '<span>Archivo no disponible</span>'}<p>${show(item.descripcion)} · ${show(item.tipo_estudio)} · ${escape(date(item.fecha_estudio))}</p></article>`, 'Sin imágenes registradas.');
        patientContent.innerHTML = identity + actions + block('Identificación y contacto',contact,'') + block('Representantes',representatives,'') + block('Alergias',allergies,'') + block('Antecedentes generales',history,'') + block('Atenciones clínicas',consultations,'') + block('Citas registradas en agenda',appointments,'') + block('Anotaciones adicionales',notes,'') + block('Imágenes de estudios',gallery,'');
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
