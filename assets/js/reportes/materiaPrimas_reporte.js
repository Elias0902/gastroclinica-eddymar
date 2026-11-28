// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoMateriaPrimas() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=materia_prima&orden=materiaPrimaStock'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=materia_prima&orden=materiaPrimaPorProduccion')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respMateriaPrimaStock, respMateriaPrimaProduccion]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respMateriaPrimaStock.ok, !respMateriaPrimaProduccion.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataMateriaPrimaStock = await respMateriaPrimaStock.json();
        const dataMateriaPrimaProduccion = await respMateriaPrimaProduccion.json();
        
        // para debug se imprime en consola
        //console.log('Datos Materia:', dataMateriaPrimaStock);
        //console.log('Datos Materia:', dataMateriaPrimaProduccion);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
        {
            tipo: 'bar',
            titulo: 'Stock Actual de Materia Prima',
            label: 'Stock Actual',
            data: dataMateriaPrimaStock,  // Datos de stock
            campoLabel: 'Nombre',
            campoValor: 'Stock',           // Campo con el stock actual
            yLabel: 'Cantidad en stock',
            xLabel: 'Materia Prima',
            backgroundColor: '#36A2EB',
            borderColor: '#1E88E5',
            ocultarEtiquetasX: true        // Oculta nombres largos en eje X
        },
        {
            tipo: 'bar',
            titulo: 'Materia Prima por Producción',
            label: 'Cantidad Utilizada',
            data: dataMateriaPrimaProduccion,  // Datos de producción
            campoLabel: 'Nombre',
            campoValor: 'Cantidad_Total_Usada', // Campo con cantidad usada en producción
            yLabel: 'Cantidad utilizada',
            xLabel: 'Materia Prima',
            backgroundColor: '#FF6384',
            borderColor: '#E53935',
            ocultarEtiquetasX: true        // Oculta nombres largos en eje X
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