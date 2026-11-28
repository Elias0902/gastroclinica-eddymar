// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoPedidos() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pedidos&orden=pedidoPorPeriodo'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pedidos&orden=pedidoPromocionMasUtilizada'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pedidos&orden=pedidoConSinPromocion'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pedidos&orden=montoPromocion')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respPedidoPorPeriodo, respPedidoPromocionMasUtilizada, respPedidoConSinPromocion, respMontoPromocion]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respPedidoPorPeriodo.ok || !respPedidoPromocionMasUtilizada.ok || !respPedidoConSinPromocion.ok || !respMontoPromocion.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataPedidoPorPeriodo = await respPedidoPorPeriodo.json();
        const dataPedidoPromocionMasUtilizada = await respPedidoPromocionMasUtilizada.json();
        const dataPedidoConSinPromocion = await respPedidoConSinPromocion.json();
        const dataMontoPromocion = await respMontoPromocion.json();
        //para debug se imprime en consola
        //console.log('Datos Pedido:', dataPedidoPorPeriodo);
        //console.log('Datos Pedido:', dataPedidoPromocionMasUtilizada);
        //console.log('Datos Pedido:', dataPedidoConSinPromocion);
        //console.log('Datos Pedido:', dataMontoPromocion);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            {
                tipo: 'bar',
                titulo: 'Pedidos por Periodo',
                label: 'Monto Total (€)',
                data: dataPedidoPorPeriodo,
                campoLabel: 'Cliente',
                campoValor: 'Monto',
                yLabel: 'Euros (€)',
                xLabel: 'Clientes',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'bar',
                titulo: 'Pedido con Promociones Más Utilizadas',
                label: 'Total Pedidos',
                data: dataPedidoPromocionMasUtilizada,
                campoLabel: 'Promocion',
                campoValor: 'TotalPedidosConPromocion',
                yLabel: 'Cantidad de pedidos',
                xLabel: 'Promociones',
                backgroundColor: '#FF6384',
                borderColor: '#E53935',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'line',
                titulo: 'Monto Vendido por Promoción',
                label: 'Monto Total (€)',
                data: dataMontoPromocion,
                campoLabel: 'Promocion',
                campoValor: 'MontoTotalVendido',
                yLabel: 'Euros (€)',
                xLabel: 'Promociones',
                backgroundColor: '#FF9F40',
                borderColor: '#E67E22',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'doughnut',
                titulo: 'Pedidos con vs sin Promoción',
                label: 'Total Pedidos',
                data: dataPedidoConSinPromocion,
                campoLabel: 'Tipo_Pedido',
                campoValor: 'TotalPedidos',
                backgroundColor: ['#36A2EB', '#FF6384'],
                borderColor: '#fff',
                borderWidth: 2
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
        // imprime el error en la consola
        console.error('Error al cargar los datos:', error);

        // Mostrar error en el modal
        const modalLoading = document.getElementById('modalLoading');
        const modalContent = document.getElementById('modalContent');
        const modalError = document.getElementById('modalError');
        
        // estilos de carga 
        modalLoading.classList.add('d-none');
        modalContent.classList.add('d-none');
        modalError.classList.remove('d-none');

        // muestra error
        modalError.textContent = 'Error al cargar las estadísticas. Por favor, intente nuevamente.';
    });
}