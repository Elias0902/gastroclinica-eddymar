// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoClientes() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
    fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=clientes&orden=cuentaCobrarCliente'),
    fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=tipo_clientes&orden=historialCompraCliente'),
    fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=tipo_clientes&orden=clienteMasPedido')
    ])
    .then(async ([respCobrarClientes, respHistorialClientes, respClientePedidos]) => {

        // Verificar que todas las respuestas sean exitosas
        if (!respCobrarClientes.ok || !respHistorialClientes.ok || !respClientePedidos.ok) {
            throw new Error('Error en una o más consultas');
        }
        
        // Parsear todas las respuestas como JSON
        const dataCobrarClientes = await respCobrarClientes.json();
        const dataHistorialClientes = await respHistorialClientes.json();
        const dataClientePedidos = await respClientePedidos.json();
        
        // para debug se imprime en consola
        //console.log('Datos cuentas por cobrar:', dataCobrarClientes);
        //console.log('Datos historial por tipo cliente:', dataHistorialClientes);
        //console.log('Datos clientes con más pedidos:', dataClientePedidos);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            {
                tipo: 'bar',  // Gráfico de barras para montos
                titulo: 'Cuentas por Cobrar por Cliente',
                label: 'Saldo Pendiente (€)',
                data: dataCobrarClientes,
                yLabel: 'Monto en Euros (€)',
                xLabel: 'Clientes',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5',
                // Mapeo de campos para cuentas por cobrar
                mapLabel: item => `${item.nombre_cliente} (${item.RIF})`,
                mapValue: item => item.saldo_pendiente || 0,
                // Tooltip personalizado
                tooltipLabel: (value, item) => {
                    return `${item.raw} € - Total facturado: ${item.total_facturado || 0} € | Pagado: ${item.total_pagado || 0} €`;
                }
            },
            {
                tipo: 'doughnut',  // Gráfico circular para distribución por tipo
                titulo: 'Historial de Pedidos por Tipo de Cliente',
                label: 'Cantidad de Clientes',
                data: dataHistorialClientes,
                yLabel: 'Cantidad',
                xLabel: 'Tipo de Cliente',
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'],
                borderColor: '#fff',
                borderWidth: 2,
                // Mapeo de campos para historial
                mapLabel: item => `${item.Nombre} (${item.CantidadClientes} clientes)`,
                mapValue: item => item.CantidadClientes || 0,
                mapExtraInfo: item => ({ credito: item.Credito || 0 })
            },
            {
                tipo: 'bar',  // Gráfico de barras horizontales para ranking
                titulo: 'Top Clientes con Más Pedidos',
                label: 'Número de Pedidos',
                data: dataClientePedidos,
                yLabel: 'Cantidad de Pedidos',
                xLabel: 'Tipo de Cliente',
                backgroundColor: '#FF9F40',
                borderColor: '#E67E22',
                // Mapeo de campos para pedidos
                mapLabel: item => `${item.Nombre} (${item.CantidadClientes} clientes)`,
                mapValue: item => item.CantidadClientes || 0,
                // Configuración para ordenar de mayor a menor
                sortData: true
            }
        ];
        
        // Usar la función global
        if (typeof mostrarGraficasEnModal === 'function') {
            mostrarGraficasEnModal(graficasConfig);
        } else {
            console.error('La función mostrarGraficasEnModal no está definida');
            throw new Error('Función de gráficos no disponible');
        }
    })
    .catch(error => {
        console.error('Error al cargar los datos:', error);
        
        // Mostrar error en el modal
        const modalLoading = document.getElementById('modalLoading');
        const modalContent = document.getElementById('modalContent');
        const modalError = document.getElementById('modalError');
        
        modalLoading.classList.add('d-none');
        modalContent.classList.add('d-none');
        modalError.classList.remove('d-none');
        modalError.textContent = 'Error al cargar las estadísticas. Por favor, intente nuevamente.';
    });
}
