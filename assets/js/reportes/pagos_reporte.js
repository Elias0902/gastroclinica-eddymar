// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoPagos() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=pagos&orden=pagos'),
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respPagos]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respPagos.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataPagos = await respPagos.json();
        
        // para debug se imprime en consola
        //console.log('Datos Pagos:', dataPagos);
        
        // Separar clientes de proveedores (por el formato del nombre)
        const pagosClientes = dataPagos.filter(p => p.Nombre.includes('PaTodo') || p.Nombre.includes('Elite super'));
        const pagosProveedores = dataPagos.filter(p => p.Nombre.includes('La Friz') || p.Nombre.includes('Distribuidor'));
        
        // Calcular totales por tipo
        const totalClientes = pagosClientes.reduce((sum, p) => sum + p.Monto, 0);
        const totalProveedores = pagosProveedores.reduce((sum, p) => sum + p.Monto, 0);
        
        // Agrupar por nombre (cliente/proveedor)
        const pagosPorNombre = dataPagos.reduce((acc, p) => {
            if (!acc[p.Nombre]) {
                acc[p.Nombre] = {
                    Nombre: p.Nombre,
                    TotalMonto: 0,
                    TotalPagos: 0,
                    Pagados: 0,
                    PorPagar: 0
                };
            }
            acc[p.Nombre].TotalMonto += p.Monto;
            acc[p.Nombre].TotalPagos += p.Pago;
            if (p.Estado === 'Pagado') {
                acc[p.Nombre].Pagados += p.Monto;
            } else {
                acc[p.Nombre].PorPagar += p.Monto;
            }
            return acc;
        }, {});
        
        const datosAgrupados = Object.values(pagosPorNombre);
    
    // Construir el array de configuraciones para las gráficas
    const graficasConfig = [
        {
            tipo: 'bar',
            titulo: 'Monto Total por Cliente/Proveedor',
            label: 'Monto Total (€)',
            data: datosAgrupados,
            campoLabel: 'Nombre',
            campoValor: 'TotalMonto',
            yLabel: 'Euros (€)',
            xLabel: 'Clientes/Proveedores',
            backgroundColor: '#36A2EB',
            borderColor: '#1E88E5',
            ocultarEtiquetasX: true
        },
        {
            tipo: 'bar',
            titulo: 'Cantidad de Pagos por Cliente/Proveedor',
            label: 'Número de Pagos',
            data: datosAgrupados,
            campoLabel: 'Nombre',
            campoValor: 'TotalPagos',
            yLabel: 'Cantidad de pagos',
            xLabel: 'Clientes/Proveedores',
            backgroundColor: '#FF6384',
            borderColor: '#E53935',
            ocultarEtiquetasX: true
        },
        {
            tipo: 'doughnut',
            titulo: 'Distribución de Pagos: Clientes vs Proveedores',
            label: 'Monto Total (€)',
            data: [
                { Tipo: 'Clientes', Monto: totalClientes },
                { Tipo: 'Proveedores', Monto: totalProveedores }
            ],
            campoLabel: 'Tipo',
            campoValor: 'Monto',
            backgroundColor: ['#36A2EB', '#FF6384'],
            borderColor: '#fff',
            borderWidth: 2
        },
        {
            tipo: 'bar',
            titulo: 'Pagado vs Por Pagar por Cliente/Proveedor',
            label: 'Monto (€)',
            data: datosAgrupados,
            campoLabel: 'Nombre',
            campoValor: 'Pagados',
            yLabel: 'Euros (€)',
            xLabel: 'Clientes/Proveedores',
            backgroundColor: '#4BC0C0',
            borderColor: '#00A8A8',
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