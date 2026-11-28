// Sistema de filtros para pagos
let dataTableClientes = null;
let dataTableProveedores = null;

document.addEventListener('DOMContentLoaded', function() {
    // Mostrar clientes por defecto
    mostrarFiltro('clientes');
    
    // Agregar event listeners a los botones de filtro
    const botonesFiltro = document.querySelectorAll('.filtro-btn');
    botonesFiltro.forEach(boton => {
        boton.addEventListener('click', function() {
            const filtro = this.getAttribute('data-filtro');
            
            // modificar clase active en botones
            botonesFiltro.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            // Mostrar tabla correspondiente
            mostrarFiltro(filtro);
            
            // Guardar filtro en localStorage
            localStorage.setItem('filtroPagos', filtro);
        });
    });
    
    // Cargar último filtro seleccionado
    const ultimoFiltro = localStorage.getItem('filtroPagos');
    if (ultimoFiltro) {
        mostrarFiltro(ultimoFiltro);
        // Activar el botón correspondiente
        const botonActivo = document.querySelector(`.filtro-btn[data-filtro="${ultimoFiltro}"]`);
        if (botonActivo) {
            document.querySelectorAll('.filtro-btn').forEach(btn => btn.classList.remove('active'));
            botonActivo.classList.add('active');
        }
    }
});

function destruirDataTable(tablaId) {
    if ($.fn.DataTable && $.fn.dataTable.isDataTable(tablaId)) {
        $(tablaId).DataTable().destroy();

    }
}

function inicializarDataTable(tablaId) {
    if ($.fn.DataTable) {
        return $(tablaId).DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
            },
            pageLength: 10,
            responsive: true,
            destroy: true,
            autoWidth: false
        });
    }
    return null;
}

function mostrarFiltro(tipo) {
    const tablaClientes = document.getElementById('tablaClientes');
    const tablaProveedores = document.getElementById('tablaProveedores');
    
    if (tipo === 'clientes') {
        // Destruir DataTable de proveedores si existe (pero no vaciar)
        if (dataTableProveedores) {
            destruirDataTable('#tablaProveedores');
            dataTableProveedores = null;
        }
        
        // Mostrar tabla de clientes
        tablaClientes.style.display = 'table';
        tablaProveedores.style.display = 'none';
        
        // Inicializar DataTable de clientes si no existe
        if (!dataTableClientes) {
            dataTableClientes = inicializarDataTable('#tablaClientes');
        } else {
            // Si ya existe, solo ajustar
            setTimeout(function() {
                if (dataTableClientes) {
                    dataTableClientes.columns.adjust();
                    dataTableClientes.responsive.recalc();
                }
            }, 100);
        }
    } else {
        // Destruir DataTable de clientes si existe (pero no vaciar)
        if (dataTableClientes) {
            destruirDataTable('#tablaClientes');
            dataTableClientes = null;
        }
        
        // Mostrar tabla de proveedores
        tablaClientes.style.display = 'none';
        tablaProveedores.style.display = 'table';
        
        // Inicializar DataTable de proveedores si no existe
        if (!dataTableProveedores) {
            dataTableProveedores = inicializarDataTable('#tablaProveedores');
        } else {
            // Si ya existe, solo ajustar
            setTimeout(function() {
                if (dataTableProveedores) {
                    dataTableProveedores.columns.adjust();
                    dataTableProveedores.responsive.recalc();
                }
            }, 100);
        }
    }
}