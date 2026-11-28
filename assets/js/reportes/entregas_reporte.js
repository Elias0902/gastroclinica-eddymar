// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoEntregas() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=entregas&orden=entregaPorPeriodo')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respEntregaPorPeriodo]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respEntregaPorPeriodo.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataEntregaPorPeriodo = await respEntregaPorPeriodo.json();
        
        // para debug se imprime en consola
        //console.log('Datos Entrega:', dataEntregaPorPeriodo);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
        {
            tipo: 'line',
            titulo: 'Total de Entregas por Día',
            label: 'Total Entregas',
            data: dataEntregaPorPeriodo,
            campoLabel: 'Fecha',
            campoValor: 'TotalEntregas',
            yLabel: 'Cantidad de entregas',
            xLabel: 'Fecha',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: '#36A2EB',
            borderWidth: 2
        },
        {
            tipo: 'bar',
            titulo: 'Estado de Entregas por Día',
            label: 'Entregas Completadas',
            data: dataEntregaPorPeriodo,
            campoLabel: 'Fecha',
            campoValor: 'EntregasCompletadas',
            yLabel: 'Cantidad de entregas',
            xLabel: 'Fecha',
            backgroundColor: '#4BC0C0',
            borderColor: '#00A8A8'
        },
        {
            tipo: 'doughnut',
            titulo: 'Distribución de Estados de Entrega',
            label: 'Total Entregas',
            data: [
                { Estado: 'Completadas', Total: dataEntregaPorPeriodo.reduce((sum, item) => sum + item.EntregasCompletadas, 0) },
                { Estado: 'Pendientes', Total: dataEntregaPorPeriodo.reduce((sum, item) => sum + item.EntregasPendientes, 0) },
                { Estado: 'Retrasadas', Total: dataEntregaPorPeriodo.reduce((sum, item) => sum + item.EntregasRetrasadas, 0) }
            ],
            campoLabel: 'Estado',
            campoValor: 'Total',
            backgroundColor: ['#4BC0C0', '#FFCE56', '#FF6384'],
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