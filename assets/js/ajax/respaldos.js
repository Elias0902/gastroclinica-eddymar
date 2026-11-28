// Configuración de endpoints para obtener tablas
const endpoints = {
    negocio: 'index.php?url=respaldos&action=obtenerTablasNegocio',
    seguridad: 'index.php?url=respaldos&action=obtenerTablasSeguridad'
};

// Estado de carga
let isLoading = false;

// Referencias a elementos del DOM
const baseDatosSelect = document.getElementById('baseDatos');
const tipoRespaldoSelect = document.getElementById('tipoRespaldo');
const step2 = document.getElementById('step2');
const step3 = document.getElementById('step3');
const step4 = document.getElementById('step4');
const tablasContainer = document.getElementById('tablasContainer');
const btnCrearRespaldo = document.getElementById('btnCrearRespaldo');
const formRespaldo = document.getElementById('formRespaldo');

// Función para obtener tablas desde el servidor
async function obtenerTablasDesdeServidor(baseDatos) {
    const endpoint = endpoints[baseDatos];
    if (!endpoint) {
        console.error('No hay endpoint configurado para:', baseDatos);
        return [];
    }
    
    try {
        // Mostrar indicador de carga
        tablasContainer.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border text-danger" role="status">
                    <span class="visually-hidden">Cargando tablas...</span>
                </div>
                <p class="mt-2 text-muted">Cargando tablas disponibles...</p>
            </div>
        `;
        
        const response = await fetch(endpoint);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        
        // Verificar el formato de la respuesta
        if (data.success && Array.isArray(data.tablas)) {
            return data.tablas;
        } else if (Array.isArray(data)) {
            return data;
        } else {
            console.error('Formato de respuesta inválido:', data);
            return [];
        }
        
    } catch (error) {
        console.error('Error al obtener tablas:', error);
        tablasContainer.innerHTML = `
            <div class="alert alert-danger" role="alert">
                <i class="fa fa-exclamation-triangle me-2"></i>
                Error al cargar las tablas: ${error.message}
                <button class="btn btn-sm btn-outline-danger mt-2" onclick="recargarTablas()">
                    <i class="fa fa-refresh me-1"></i> Reintentar
                </button>
            </div>
        `;
        return [];
    }
}

// Función para recargar tablas (en caso de error)
window.recargarTablas = function() {
    const baseDatos = baseDatosSelect.value;
    const tipoRespaldo = tipoRespaldoSelect.value;
    
    if (baseDatos && tipoRespaldo === 'parcial') {
        cargarCheckboxesTablas(baseDatos);
    }
};

// Función para cargar los checkboxes de tablas
async function cargarCheckboxesTablas(baseDatos) {
    const tablas = await obtenerTablasDesdeServidor(baseDatos);
    
    if (!tablas || tablas.length === 0) {
        tablasContainer.innerHTML = `
            <div class="text-center text-warning py-3">
                <i class="fa fa-info-circle fa-2x mb-2"></i>
                <p>No hay tablas disponibles para esta base de datos</p>
            </div>
        `;
        return;
    }
    
    // Generar HTML con las tablas obtenidas
    let html = '<div class="row">';
    const mitad = Math.ceil(tablas.length / 2);
    
    // Primera columna
    html += '<div class="col-md-6">';
    for (let i = 0; i < mitad; i++) {
        const tabla = tablas[i];
        const nombreTabla = typeof tabla === 'string' ? tabla : tabla.nombre;
        const labelTabla = typeof tabla === 'string' ? tabla : (tabla.label || tabla.nombre);
        
        html += `
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="tablas[]" value="${nombreTabla}" id="check_${nombreTabla}" checked>
                <label class="form-check-label" for="check_${nombreTabla}">
                    <i class="fa fa-table me-1 text-secondary"></i>${escapeHtml(labelTabla)}
                </label>
            </div>
        `;
    }
    html += '</div><div class="col-md-6">';
    
    // Segunda columna
    for (let i = mitad; i < tablas.length; i++) {
        const tabla = tablas[i];
        const nombreTabla = typeof tabla === 'string' ? tabla : tabla.nombre;
        const labelTabla = typeof tabla === 'string' ? tabla : (tabla.label || tabla.nombre);
        
        html += `
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="tablas[]" value="${nombreTabla}" id="check_${nombreTabla}" checked>
                <label class="form-check-label" for="check_${nombreTabla}">
                    <i class="fa fa-table me-1 text-secondary"></i>${escapeHtml(labelTabla)}
                </label>
            </div>
        `;
    }
    html += '</div></div>';
    
    // Agregar botones de selección rápida y contador
    html += `
        <div class="mt-3 pt-2 border-top">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <button type="button" class="btn btn-sm btn-outline-secondary me-2" onclick="seleccionarTodas(true)">
                        <i class="fa fa-check-square-o"></i> Seleccionar todas
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="seleccionarTodas(false)">
                        <i class="fa fa-square-o"></i> Deseleccionar todas
                    </button>
                </div>
                <span class="text-muted small">
                    <i class="fa fa-database"></i> ${tablas.length} tablas disponibles
                </span>
            </div>
        </div>
    `;
    
    tablasContainer.innerHTML = html;
    
    // Agregar event listeners a los checkboxes nuevos
    const checkboxes = document.querySelectorAll('#tablasContainer input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', verificarFormularioCompleto);
    });
}

// Función auxiliar para escapar HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Función para seleccionar/deseleccionar todas las tablas
window.seleccionarTodas = function(seleccionar) {
    const checkboxes = document.querySelectorAll('#tablasContainer input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = seleccionar;
    });
    verificarFormularioCompleto();
};

// Función para verificar si el formulario está completo
function verificarFormularioCompleto() {
    const baseDatos = baseDatosSelect.value;
    const tipoRespaldo = tipoRespaldoSelect.value;
    const formato = document.getElementById('formatoRespaldo').value;
    
    let completo = true;
    
    if (!baseDatos) completo = false;
    if (!tipoRespaldo) completo = false;
    if (!formato) completo = false;
    if (baseDatos === 'ambas' && (tipoRespaldo !== 'completo' || formato !== 'sql')) completo = false;
    
    // Si es respaldo parcial, verificar que al menos una tabla esté seleccionada
    if (tipoRespaldo === 'parcial' && completo) {
        const checkboxes = document.querySelectorAll('#tablasContainer input[type="checkbox"]:checked');
        if (checkboxes.length === 0) completo = false;
    }
    
    btnCrearRespaldo.disabled = !completo;
}

// Evento: Cambio de base de datos
baseDatosSelect.addEventListener('change', async function() {
    const ambas = this.value === 'ambas';
    const formatoSelect = document.getElementById('formatoRespaldo');
    tipoRespaldoSelect.querySelector('option[value="parcial"]').disabled = ambas;
    for (const opcion of formatoSelect.options) {
        opcion.disabled = ambas && opcion.value !== '' && opcion.value !== 'sql';
    }

    if (this.value) {
        step2.style.display = 'block';
        // Resetear tipo de respaldo y ocultar pasos siguientes
        tipoRespaldoSelect.value = '';
        step3.style.display = 'none';
        step4.style.display = 'none';
        btnCrearRespaldo.disabled = true;
        
        // Limpiar container de tablas
        tablasContainer.innerHTML = '<div class="text-center text-muted">Seleccione el tipo de respaldo</div>';
    } else {
        step2.style.display = 'none';
        step3.style.display = 'none';
        step4.style.display = 'none';
        btnCrearRespaldo.disabled = true;
    }
    if (ambas) {
        tipoRespaldoSelect.value = 'completo';
        formatoSelect.value = 'sql';
        tipoRespaldoSelect.dispatchEvent(new Event('change'));
    }
    verificarFormularioCompleto();
});

// Evento: Cambio de tipo de respaldo
tipoRespaldoSelect.addEventListener('change', async function() {
    const baseDatos = baseDatosSelect.value;
    
    if (this.value === 'completo') {
        // Para respaldo completo, no mostrar selección de tablas
        step3.style.display = 'none';
        step4.style.display = 'block';
        
        // Agregar campo oculto para indicar que es respaldo completo
        let hiddenInput = document.querySelector('input[name="respaldar_todas"]');
        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'respaldar_todas';
            hiddenInput.value = '1';
            formRespaldo.appendChild(hiddenInput);
        }
        
    } else if (this.value === 'parcial') {
        // Mostrar selección de tablas
        step3.style.display = 'block';
        step4.style.display = 'block';
        
        // Cargar tablas desde el servidor
        if (baseDatos) {
            await cargarCheckboxesTablas(baseDatos);
        }
        
        // Eliminar campo oculto si existe
        const hiddenInput = document.querySelector('input[name="respaldar_todas"]');
        if (hiddenInput) hiddenInput.remove();
        
    }
    verificarFormularioCompleto();
});

// Evento: Cambio de formato
document.getElementById('formatoRespaldo').addEventListener('change', verificarFormularioCompleto);

// Evento: Envío del formulario
formRespaldo.addEventListener('submit', function(e) {
    // Prevenir el envío automático
    e.preventDefault();
    
    const baseDatos = baseDatosSelect.value;
    const tipoRespaldo = tipoRespaldoSelect.value;
    const formato = document.getElementById('formatoRespaldo').value;
    const nombreBaseDatos = {
        ambas: 'Negocio y seguridad',
        negocio: 'Base de Datos del Negocio',
        seguridad: 'Base de Datos de Seguridad',
    }[baseDatos];
    const tipoTexto = tipoRespaldo === 'completo' ? 'Completo' : 'Parcial';
    
    // Preparar el mensaje de confirmación
    let mensajeConfirmacion = `Estás a punto de crear un respaldo **${tipoTexto}** de **${nombreBaseDatos}** en formato **${formato.toUpperCase()}**`;
    
    let htmlContent = `
        <div style="text-align: left;">
            <p><strong>📋 Detalles del respaldo:</strong></p>
            <ul style="text-align: left;">
                <li>📀 Base de datos: ${nombreBaseDatos}</li>
                <li>🔄 Tipo: ${tipoTexto}</li>
                <li>📄 Formato: ${formato.toUpperCase()}</li>
    `;
    
    if (tipoRespaldo === 'parcial') {
        const tablasSeleccionadas = Array.from(document.querySelectorAll('#tablasContainer input[type="checkbox"]:checked'))
            .map(cb => cb.closest('label')?.innerText.trim() || cb.value);
        
        htmlContent += `<li>📊 Tablas seleccionadas (${tablasSeleccionadas.length}):</li>`;
        htmlContent += `<ul>`;
        tablasSeleccionadas.forEach(tabla => {
            htmlContent += `<li>• ${tabla}</li>`;
        });
        htmlContent += `</ul>`;
    }
    
    htmlContent += `</ul></div>`;
    
    // Mostrar SweetAlert de confirmación
    Swal.fire({
        title: '¿Crear Respaldo?',
        html: htmlContent,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fa fa-save"></i> Sí, crear respaldo',
        cancelButtonText: '<i class="fa fa-times"></i> Cancelar',
        reverseButtons: true,
        showLoaderOnConfirm: true,
        allowOutsideClick: () => !Swal.isLoading()
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Creando Respaldo',
                text: 'Por favor espere, el respaldo se está generando...',
                icon: 'info',
                confirmButtonText: 'Cerrar',
                timer: 3500,
                timerProgressBar: true,
            }).then(() => {
                // Enviar el formulario después de la confirmación
                formRespaldo.submit();
            });
        }
    });
});

// Reiniciar modal cuando se abre
document.getElementById('modalCrearRespaldo').addEventListener('show.bs.modal', function() {
    // Resetear todos los campos
    baseDatosSelect.value = '';
    tipoRespaldoSelect.value = '';
    document.getElementById('formatoRespaldo').value = '';
    
    // Ocultar pasos
    step2.style.display = 'none';
    step3.style.display = 'none';
    step4.style.display = 'none';
    
    // Deshabilitar botón
    btnCrearRespaldo.disabled = true;
    
    // Limpiar container
    tablasContainer.innerHTML = '<div class="text-center text-muted">Seleccione una base de datos</div>';
    
    // Eliminar campos ocultos
    const hiddenInput = document.querySelector('input[name="respaldar_todas"]');
    if (hiddenInput) hiddenInput.remove();
});

// Agregar estilos adicionales
const style = document.createElement('style');
style.textContent = `
    #tablasContainer .form-check:hover {
        background-color: #f8f9fa;
        border-radius: 4px;
        transition: all 0.2s;
    }
    #tablasContainer .btn-outline-secondary:hover {
        background-color: #dc3545;
        border-color: #dc3545;
        color: white;
    }
    .form-select:focus, .form-check-input:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
    }
    .spinner-border {
        width: 2rem;
        height: 2rem;
    }
`;
document.head.appendChild(style);

    // funcion para descargar un respaldo individual
    async function descargarRespaldo(id) {
        try {
            const response = await fetch(`index.php?url=respaldos&action=descargar&id=${id}`);

            // si el servidor retorna error (json), mostrar alerta
            const contentType = response.headers.get('content-type') || '';
            if (!response.ok || contentType.includes('application/json')) {
                const data = await response.json();
                Swal.fire({
                    title: 'Archivo no disponible',
                    text: data.msj || 'No se pudo descargar el archivo.',
                    icon: 'warning',
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: 'Entendido'
                });
                return;
            }

            // descarga exitosa: crear blob y disparar descarga
            const blob = await response.blob();
            const disposition = response.headers.get('content-disposition') || '';
            const match = disposition.match(/filename="?([^"]+)"?/);
            const filename = match ? match[1] : `respaldo_${id}.sql`;

            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);

        } catch (error) {
            Swal.fire({
                title: 'Error',
                text: 'Ocurrió un error al intentar descargar el archivo.',
                icon: 'error',
                confirmButtonColor: '#dc3545'
            });
        }
    }

    // =============================================
    // RESTAURAR RESPALDO
    // =============================================

    const restBaseDatos   = document.getElementById('restBaseDatos');
    const restStep2       = document.getElementById('restStep2');
    const restListaCont   = document.getElementById('restListaContainer');
    const restIdInput     = document.getElementById('restIdRespaldo');
    const btnRestaurar    = document.getElementById('btnRestaurar');
    const formRestaurar   = document.getElementById('formRestaurar');
    const restDbAlert     = document.getElementById('restDbAlert');
    const restDbAlertTxt  = document.getElementById('restDbAlertText');
    const restModoInput   = document.getElementById('restModo');
    const panelGuardado   = document.getElementById('panelGuardado');
    const panelArchivo    = document.getElementById('panelArchivo');
    const restArchivoInput  = document.getElementById('restArchivoInput');
    const restArchivoPreview= document.getElementById('restArchivoPreview');
    const restArchivoNombre = document.getElementById('restArchivoNombre');
    const restArchivoPeso   = document.getElementById('restArchivoPeso');
    const restDropZone      = document.getElementById('restDropZone');

    // cambia entre modo guardado / archivo
    function setModoRestaurar(modo) {
        restModoInput.value = modo;
        const dark = isDarkMode();
        const verde = '#198754';
        const btnG = document.getElementById('btnModoGuardado');
        const btnA = document.getElementById('btnModoArchivo');

        if (modo === 'guardado') {
            btnG.style.background = verde; btnG.style.color = 'white';
            btnA.style.background = 'transparent'; btnA.style.color = verde;
            panelGuardado.style.display = 'block';
            panelArchivo.style.display  = 'none';
        } else {
            btnA.style.background = verde; btnA.style.color = 'white';
            btnG.style.background = 'transparent'; btnG.style.color = verde;
            panelArchivo.style.display  = 'block';
            panelGuardado.style.display = 'none';
        }
        verificarListoParaRestaurar();
    }

    // verifica si el formulario esta listo para habilitar el botón
    function verificarListoParaRestaurar() {
        const bd   = restBaseDatos.value;
        const modo = restModoInput.value;
        if (!bd) { btnRestaurar.disabled = true; return; }
        if (modo === 'guardado') {
            btnRestaurar.disabled = !restIdInput.value;
        } else {
            btnRestaurar.disabled = !restArchivoInput.files.length;
        }
    }

    // limpia el archivo seleccionado
    function limpiarArchivoRest() {
        restArchivoInput.value = '';
        restArchivoPreview.style.display = 'none';
        restDropZone.style.background = '';
        verificarListoParaRestaurar();
    }

    // cuando se selecciona un archivo via input
    restArchivoInput.addEventListener('change', function () {
        const archivo = this.files[0];
        if (!archivo) return;
        mostrarPreviewArchivo(archivo);
    });

    // muestra preview del archivo
    function mostrarPreviewArchivo(archivo) {
        const dark = isDarkMode();
        restArchivoNombre.textContent = archivo.name;
        restArchivoPeso.textContent   = '(' + (archivo.size / 1024).toFixed(1) + ' KB)';
        restArchivoPreview.style.display = 'flex';
        restArchivoPreview.style.alignItems = 'center';
        restArchivoPreview.style.background = dark ? '#1a2e1a' : '#f0fff4';
        restArchivoPreview.style.borderColor = dark ? '#198754' : '#a3cfbb';
        restDropZone.style.background = dark ? '#1a2a1a' : '#f0fff4';
        verificarListoParaRestaurar();
    }

    // drag & drop en la zona
    restDropZone.addEventListener('dragover', e => {
        e.preventDefault();
        restDropZone.style.background = isDarkMode() ? '#1a2a1a' : '#e8f5e9';
    });
    restDropZone.addEventListener('dragleave', () => {
        restDropZone.style.background = '';
    });
    restDropZone.addEventListener('drop', e => {
        e.preventDefault();
        const archivo = e.dataTransfer.files[0];
        if (!archivo) return;
        if (!archivo.name.endsWith('.sql')) {
            Swal.fire({ title: 'Formato inválido', text: 'Solo se permiten archivos .sql', icon: 'error', confirmButtonColor: '#dc3545' });
            return;
        }
        // asigna el archivo al input
        const dt = new DataTransfer();
        dt.items.add(archivo);
        restArchivoInput.files = dt.files;
        mostrarPreviewArchivo(archivo);
    });

    // detecta si dark mode esta activo
    function isDarkMode() {
        return document.body.classList.contains('dark-mode');
    }

    // muestra el aviso de BD en uso
    function mostrarAlertaBD(bd) {
        const nombreBD = bd === 'negocio' ? 'Base de Datos del Negocio' : 'Base de Datos de Seguridad';
        const dark = isDarkMode();
        restDbAlert.style.display = 'flex';
        restDbAlert.style.background     = dark ? '#1a2a1a' : '#d1e7dd';
        restDbAlert.style.border         = dark ? '1px solid #198754' : '1px solid #a3cfbb';
        restDbAlert.style.borderRadius   = '8px';
        restDbAlert.style.color          = dark ? '#75b798' : '#0a3622';
        restDbAlert.querySelector('i').style.color = dark ? '#75b798' : '#198754';
        restDbAlertTxt.innerHTML = `<strong>${nombreBD}</strong> está actualmente en uso. Al restaurar, todos sus datos serán reemplazados por los del respaldo seleccionado.`;
    }

    // abre el modal de restaurar
    function abrirModalRestaurar() {
        restBaseDatos.value = '';
        restStep2.style.display = 'none';
        restIdInput.value = '';
        btnRestaurar.disabled = true;
        setModoRestaurar('guardado');
        limpiarArchivoRest();
        const modal = new bootstrap.Modal(document.getElementById('modalRestaurarRespaldo'));
        modal.show();
    }

    // cuando cambia la base de datos, carga los respaldos disponibles
    restBaseDatos.addEventListener('change', async function () {
        const bd = this.value;
        if (!bd) {
            restStep2.style.display = 'none';
            restDbAlert.style.display = 'none';
            btnRestaurar.disabled = true;
            return;
        }

        // muestra aviso de BD en uso
        mostrarAlertaBD(bd);

        restStep2.style.display = 'block';
        restIdInput.value = '';
        btnRestaurar.disabled = true;
        restListaCont.innerHTML = `
            <div class="text-center py-3">
                <div class="spinner-border text-success" role="status"></div>
                <p class="mt-2 text-muted">Cargando respaldos...</p>
            </div>`;

        try {
            const resp = await fetch(`index.php?url=respaldos&action=obtenerPorBD&base_datos=${bd}`);
            const data = await resp.json();

            if (!data.status || !data.data || data.data.length === 0) {
                restListaCont.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="fa fa-info-circle me-2"></i>
                        No hay respaldos disponibles para esta base de datos.
                    </div>`;
                return;
            }

            // construye lista de respaldos como tarjetas seleccionables
            let html = '<div class="list-group" style="max-height:300px; overflow-y:auto;">';
            data.data.forEach(r => {
                const fecha = new Date(r.fecha_creacion).toLocaleString('es-VE');
                const badge = r.tipo_respaldo === 'completo'
                    ? '<span class="badge bg-success ms-1">COMPLETO</span>'
                    : '<span class="badge bg-warning text-dark ms-1">PARCIAL</span>';
                const fmtBadge = r.formato === 'sql'
                    ? '<span class="badge bg-primary ms-1">.sql</span>'
                    : `<span class="badge bg-secondary ms-1">.${r.formato}</span>`;
                const sqlOnly = r.formato !== 'sql'
                    ? '<small class="text-danger d-block mt-1"><i class="fa fa-exclamation-triangle me-1"></i>Solo archivos .sql pueden restaurarse</small>'
                    : '';
                html += `
                    <button type="button"
                        class="list-group-item list-group-item-action rest-item ${r.formato !== 'sql' ? 'disabled opacity-50' : ''}"
                        data-id="${r.id_respaldo}"
                        ${r.formato !== 'sql' ? 'disabled' : ''}
                        style="border-radius:8px; margin-bottom:6px; border:2px solid transparent;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge me-1" style="background:#dc3545; color:white; font-size:12px;">#${r.id_respaldo}</span>
                                <strong style="font-size:13px;">${r.nombre_archivo}</strong>
                                ${badge}${fmtBadge}
                            </div>
                            <small class="text-muted">${r.peso_kb} KB</small>
                        </div>
                        <small class="text-muted d-block mt-1">
                            <i class="fa fa-calendar me-1"></i>${fecha}
                            &nbsp;|&nbsp;
                            <i class="fa fa-user me-1"></i>${r.nombre_usuario || 'Desconocido'}
                            &nbsp;|&nbsp;
                            <i class="fa fa-table me-1"></i>${Number(r.total_registros).toLocaleString()} registros
                        </small>
                        ${sqlOnly}
                    </button>`;
            });
            html += '</div>';
            restListaCont.innerHTML = html;

            // evento de seleccion de respaldo
            document.querySelectorAll('.rest-item:not([disabled])').forEach(btn => {
                btn.addEventListener('click', function () {
                    const dark = isDarkMode();
                    document.querySelectorAll('.rest-item').forEach(b => {
                        b.style.borderColor = 'transparent';
                        b.style.background  = dark ? '#232836' : '';
                    });
                    this.style.borderColor = '#198754';
                    this.style.background  = dark ? '#1a2e1a' : '#f0fff4';
                    restIdInput.value = this.dataset.id;
                    verificarListoParaRestaurar();
                });
            });

        } catch (err) {
            restListaCont.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle me-2"></i>Error al cargar los respaldos: ${err.message}
                </div>`;
        }
    });

    // confirmacion antes de restaurar
    formRestaurar.addEventListener('submit', function (e) {
        e.preventDefault();
        const bd    = restBaseDatos.value;
        const modo  = restModoInput.value;
        const nombreBD = bd === 'negocio' ? 'Base de Datos del Negocio' : 'Base de Datos de Seguridad';

        let origenHtml = '';
        if (modo === 'archivo') {
            const archivo = restArchivoInput.files[0];
            if (!archivo) {
                Swal.fire({ title: 'Seleccione un archivo', icon: 'warning', confirmButtonColor: '#198754' });
                return;
            }
            origenHtml = `<li>📄 Archivo: <strong>${archivo.name}</strong> (${(archivo.size/1024).toFixed(1)} KB)</li>`;
        } else {
            const id = restIdInput.value;
            if (!id) {
                Swal.fire({ title: 'Seleccione un respaldo', icon: 'warning', confirmButtonColor: '#198754' });
                return;
            }
            origenHtml = `<li>📋 Respaldo ID: <strong>#${id}</strong></li>`;
        }

        Swal.fire({
            title: '¿Confirmar Restauración?',
            html: `
                <div style="text-align:left;">
                    <p>Esta acción <strong>reemplazará completamente</strong> los datos de:</p>
                    <ul>
                        <li>🗄️ <strong>${nombreBD}</strong></li>
                        ${origenHtml}
                    </ul>
                    <p class="text-danger mb-0"><strong>⚠️ Los datos actuales serán sobreescritos. Esta acción no se puede deshacer.</strong></p>
                </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-undo"></i> Sí, restaurar',
            cancelButtonText: '<i class="fa fa-times"></i> Cancelar',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Restaurando...',
                    text: 'Por favor espere mientras se restaura la base de datos.',
                    icon: 'info',
                    timer: 4000,
                    timerProgressBar: true,
                    showConfirmButton: false
                }).then(() => {
                    formRestaurar.submit();
                });
            }
        });
    });

    // resetear modal al cerrar
    document.getElementById('modalRestaurarRespaldo').addEventListener('hidden.bs.modal', function () {
        restBaseDatos.value = '';
        restStep2.style.display  = 'none';
        restDbAlert.style.display = 'none';
        restIdInput.value = '';
        btnRestaurar.disabled = true;
        restListaCont.innerHTML = '';
        limpiarArchivoRest();
        setModoRestaurar('guardado');
    });

    // =============================================
    // RESPALDO AUTOMÁTICO
    // =============================================

    async function abrirModalAutomatico() {
        const modal = new bootstrap.Modal(document.getElementById('modalAutomatico'));

        // limpia selección previa
        document.querySelectorAll('.auto-freq-card').forEach(c => {
            c.style.borderColor = '#dee2e6';
            c.style.background  = '';
        });
        document.getElementById('autoFrecuencia').value = '';
        document.getElementById('btnGuardarAuto').disabled = true;

        // carga estado actual
        await cargarEstadoProgramacion();

        modal.show();
    }

    async function cargarEstadoProgramacion() {
        const cont = document.getElementById('autoEstadoContainer');
        const btnDesact = document.getElementById('btnDesactivarAuto');
        cont.innerHTML = '';
        btnDesact.style.display = 'none';

        try {
            const resp = await fetch('index.php?url=respaldos&action=obtenerProgramacion');
            const data = await resp.json();

            if (data.status && data.data) {
                const p   = data.data;
                const dark = isDarkMode();
                const labels = { semanal:'Cada semana', quincenal:'Cada 2 semanas', mensual:'Mensual', anual:'Anual' };
                const bdLabel = { negocio:'Negocio', seguridad:'Seguridad', ambas:'Ambas BDs' };
                const proxima = new Date(p.proxima_ejecucion).toLocaleString('es-VE');

                cont.innerHTML = `
                    <div style="background:${dark?'#0a1f3a':'#e7f3ff'}; border:1px solid ${dark?'#0d6efd':'#b6d4fe'};
                         border-radius:8px; padding:12px; font-size:13px; color:${dark?'#93c5fd':'#084298'};">
                        <div class="d-flex justify-content-between align-items-center">
                            <span><i class="fa fa-clock-o me-1"></i><strong>Programación activa</strong></span>
                            <span class="badge" style="background:#0d6efd; font-size:11px;">${labels[p.frecuencia] || p.frecuencia}</span>
                        </div>
                        <div class="mt-1">📦 ${bdLabel[p.base_datos] || p.base_datos} &nbsp;|&nbsp; 📄 .${p.formato}</div>
                        <div class="mt-1">⏰ Próxima: <strong>${proxima}</strong></div>
                        <div class="mt-1" style="color:${dark?'#6b7faa':'#6c757d'}; font-size:11px;">
                            Configurada por ${p.nombre_usuario || '—'}
                        </div>
                    </div>`;
                btnDesact.style.display = 'inline-block';
            } else {
                cont.innerHTML = `<div style="font-size:12px; color:#6c757d; margin-bottom:4px;">
                    <i class="fa fa-info-circle me-1"></i>No hay programación activa.</div>`;
            }
        } catch(e) { /* silencioso */ }
    }

    // selección de frecuencia
    document.querySelectorAll('.auto-freq-card').forEach(card => {
        card.addEventListener('click', function() {
            const dark = isDarkMode();
            document.querySelectorAll('.auto-freq-card').forEach(c => {
                c.style.borderColor = '#dee2e6';
                c.style.background  = '';
                c.style.color       = '';
            });
            this.style.borderColor = '#0d6efd';
            this.style.background  = dark ? '#0a1f3a' : '#e7f3ff';
            document.getElementById('autoFrecuencia').value = this.dataset.val;
            document.getElementById('btnGuardarAuto').disabled = false;
        });
    });

    // dark mode para las tarjetas de frecuencia
    document.getElementById('modalAutomatico').addEventListener('show.bs.modal', function() {
        const dark = isDarkMode();
        document.querySelectorAll('.auto-freq-card').forEach(c => {
            c.style.color = dark ? '#e7e9f0' : '';
            c.querySelector('i').style.color = '#0d6efd';
        });
    });

    // desactivar programacion
    function desactivarProgramacion() {
        Swal.fire({
            title: '¿Desactivar programación?',
            text: 'Se cancelará el respaldo automático. Puedes volver a configurarlo cuando quieras.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, desactivar',
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = 'index.php?url=respaldos&action=desactivarProgramacion';
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    // confirmacion antes de activar
    document.getElementById('formAutomatico').addEventListener('submit', function(e) {
        e.preventDefault();
        const freq = document.getElementById('autoFrecuencia').value;
        const labels = { semanal:'cada semana', quincenal:'cada 2 semanas', mensual:'mensualmente', anual:'anualmente' };
        Swal.fire({
            title: '¿Activar respaldo automático?',
            html: `El sistema creará respaldos completos <strong>${labels[freq] || freq}</strong> de forma automática.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '<i class="fa fa-check me-1"></i> Activar',
            cancelButtonText: 'Cancelar'
        }).then(result => {
            if (result.isConfirmed) this.submit();
        });
    });

    // funcion para abrir el modal
    function abrirModalRespaldo() {
        
        // define modal
        const modal = new bootstrap.Modal(document.getElementById('modalCrearRespaldo'));
        
        // abre modal
        modal.show();
    }
