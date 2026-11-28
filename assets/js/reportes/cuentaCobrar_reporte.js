// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoCuentaCobrar() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=cobrar&orden=cuentaCobrarCliente'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=cobrar&orden=cuentaCobrarVencidas')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respCuentaCliente, respCuentaVencida]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respCuentaCliente.ok, !respCuentaVencida.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataCuentaCliente = await respCuentaCliente.json();
        const dataCuentaVencida = await respCuentaVencida.json();
        
        // para debug se imprime en consola
        //console.log('Datos Cuenta:', dataCuentaCliente);
        //console.log('Datos Cuenta:', dataCuentaVencida);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            {
                tipo: 'bar',
                titulo: 'Cuenta por Cobrar por Cliente',
                label: 'Saldo Pendiente (€)',
                data: dataCuentaCliente,
                campoLabel: 'Cliente',
                campoValor: 'SaldoTotalPendiente',
                yLabel: 'Euros (€)',
                xLabel: 'Clientes',
                backgroundColor: '#FF6384',
                borderColor: '#E53935',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'bar',
                titulo: 'Monto Total Facturado por Cliente',
                label: 'Monto Facturado (€)',
                data: dataCuentaCliente,
                campoLabel: 'Cliente',
                campoValor: 'MontoTotalFacturado',
                yLabel: 'Euros (€)',
                xLabel: 'Clientes',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'bar',
                titulo: 'Total Facturas por Cliente',
                label: 'Número de Facturas',
                data: dataCuentaCliente,
                campoLabel: 'Cliente',
                campoValor: 'TotalFacturas',
                yLabel: 'Cantidad de facturas',
                xLabel: 'Clientes',
                backgroundColor: '#4BC0C0',
                borderColor: '#00A8A8',
                ocultarEtiquetasX: true
            },
            // Gráfica 4: Cuentas vencidas por cliente (top)
            {
                tipo: 'bar',
                titulo: 'Clientes con Deuda Vencida',
                label: 'Saldo Vencido (€)',
                data: dataCuentaVencida,
                campoLabel: 'Cliente',
                campoValor: 'Saldo_Pendiente_Vencido',
                yLabel: 'Euros (€)',
                xLabel: 'Clientes',
                backgroundColor: '#FF9F40',
                borderColor: '#E67E22',
                ocultarEtiquetasX: true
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