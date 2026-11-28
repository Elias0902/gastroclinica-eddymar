/**
 * Bitácora — JS limpio y optimizado
 * Sin doble reload, sin acumulación de filtros, sin DataTable duplicado
 */
$(function () {

    // ─── DataTable (única inicialización) ───────────────────────────────────
    // scripts.php ya lo inicializa; si no está listo esperamos
    var dtReady = $.fn.DataTable.isDataTable('#add-row');

    if (!dtReady) {
        // Dejar que scripts.php lo inicialice primero
        setTimeout(agregarFiltros, 600);
    } else {
        agregarFiltros();
    }

    // ─── Botón modificar (quitar onclick para evitar doble reload) ──────────
    var btnmodificar = document.querySelector('button[onclick="location.reload()"]');
    if (btnmodificar) {
        btnmodificar.removeAttribute('onclick');
        btnmodificar.addEventListener('click', function () {
            location.reload();
        });
    }

});

// ─── Filtros sobre DataTable ya inicializado ─────────────────────────────────
function agregarFiltros() {

    if (!$.fn.DataTable.isDataTable('#add-row')) return;

    var table = $('#add-row').DataTable();
    var wrapper = $('#add-row_wrapper');

    // Evitar agregar filtros dos veces
    if (wrapper.find('#filtroBitacoraBar').length) return;

    var bar = $('<div id="filtroBitacoraBar" class="row g-2 mb-3">' +
        '<div class="col-md-2"><input type="date" id="btFechaDesde" class="form-control form-control-sm" title="Desde"></div>' +
        '<div class="col-md-2"><input type="date" id="btFechaHasta" class="form-control form-control-sm" title="Hasta"></div>' +
        '<div class="col-md-3"><select id="btModulo" class="form-select form-select-sm">' +
            '<option value="">Todos los módulos</option>' +
            '<option>Usuarios</option><option>Productos</option><option>Clientes</option>' +
            '<option>Pedidos</option><option>Entregas</option><option>Pagos</option>' +
            '<option>Producciones</option><option>Compras</option><option>Bitácora</option>' +
        '</select></div>' +
        '<div class="col-md-2"><select id="btAccion" class="form-select form-select-sm">' +
            '<option value="">Todas las acciones</option>' +
            '<option>Agregar</option><option>Modificar</option><option>Eliminar</option>' +
            '<option>Consultar</option><option>Obtener</option><option>Login</option>' +
        '</select></div>' +
        '<div class="col-md-3"><input type="text" id="btUsuario" class="form-control form-control-sm" placeholder="Buscar usuario..."></div>' +
    '</div>');

    wrapper.prepend(bar);

    // ─── Filtro por rango de fechas (registrado UNA sola vez) ────────────────
    $.fn.dataTable.ext.search.push(function (settings, data) {
        if (settings.nTable.id !== 'add-row') return true;

        var desde  = $('#btFechaDesde').val();
        var hasta  = $('#btFechaHasta').val();
        if (!desde && !hasta) return true;

        // data[2] = columna Fecha (formato dd/mm/yyyy HH:mm:ss)
        var partes = data[2].trim().split(' ')[0].split('/');
        if (partes.length < 3) return true;
        var fechaFila = new Date(partes[2] + '-' + partes[1] + '-' + partes[0]);

        if (desde && fechaFila < new Date(desde)) return false;
        if (hasta && fechaFila > new Date(hasta))  return false;
        return true;
    });

    // ─── Event listeners ─────────────────────────────────────────────────────
    $('#btFechaDesde, #btFechaHasta').on('change', function () { table.draw(); });
    $('#btModulo').on('change',  function () { table.column(3).search(this.value).draw(); });
    $('#btAccion').on('change',  function () { table.column(4).search(this.value).draw(); });
    $('#btUsuario').on('input',  debounce(function () { table.column(1).search(this.value).draw(); }, 300));
}

// ─── Utilidad debounce ────────────────────────────────────────────────────────
function debounce(fn, ms) {
    var t;
    return function () {
        var ctx = this, args = arguments;
        clearTimeout(t);
        t = setTimeout(function () { fn.apply(ctx, args); }, ms);
    };
}
