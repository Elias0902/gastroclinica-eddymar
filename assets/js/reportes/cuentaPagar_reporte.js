// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoCuentaPagar() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pagar&orden=cuentaPagarProveedor'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pagar&orden=cuentaPagarVencidas')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respCuentaProveedor, respCuentaVencida]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respCuentaProveedor.ok, !respCuentaVencida.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataCuentaProveedor = await respCuentaProveedor.json();
        const dataCuentaVencida = await respCuentaVencida.json();
        
        // para debug se imprime en consola
        //console.log('Datos Cuenta:', dataCuentaProveedor);
        //console.log('Datos Cuenta:', dataCuentaVencida);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            // Gráfica 1: Saldo pendiente por proveedor
            {
                tipo: 'bar',
                titulo: 'Cuenta por Pagar por Proveedor',
                label: 'Saldo Pendiente (€)',
                data: dataCuentaProveedor,
                campoLabel: 'Proveedor',
                campoValor: 'SaldoTotalPendiente',
                yLabel: 'Euros (€)',
                xLabel: 'Proveedores',
                backgroundColor: '#FF6384',
                borderColor: '#E53935',
                ocultarEtiquetasX: true
            },
            // Gráfica 2: Monto total facturado por proveedor
            {
                tipo: 'bar',
                titulo: 'Monto Total Facturado por Proveedor',
                label: 'Monto Facturado (€)',
                data: dataCuentaProveedor,
                campoLabel: 'Proveedor',
                campoValor: 'MontoTotalFacturado',
                yLabel: 'Euros (€)',
                xLabel: 'Proveedores',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5',
                ocultarEtiquetasX: true
            },
            // Gráfica 3: Distribución de facturas vencidas por rango
            {
                tipo: 'doughnut',
                titulo: 'Distribución de Cuentas Vencidas',
                label: 'Total Facturas',
                data: dataCuentaVencida,
                campoLabel: 'Rango_Vencimiento',
                campoValor: 'Total_Facturas',
                yLabel: 'Cantidad de facturas',
                backgroundColor: ['#FFCE56', '#FF9F40', '#FF6384', '#E53935'],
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