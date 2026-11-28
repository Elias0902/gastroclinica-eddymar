// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoUnidadMedida() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=unidad_medida&orden=unidadMedidaStock')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respUnidadMedidaStock]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respUnidadMedidaStock.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataUnidadMedidaStock = await respUnidadMedidaStock.json();
        
        // para debug se imprime en consola
        //console.log('Datos Unidad de Medida:', dataUnidadMedidaStock);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
        {
            tipo: 'bar',
            titulo: 'Stock Actual de Unidad de Medida',
            label: 'Stock Actual',
            data: dataUnidadMedidaStock,  // Datos de stock
            campoLabel: 'Medida',
            campoValor: 'Stock_Total',           // Campo con el stock actual
            yLabel: 'Cantidad en stock',
            xLabel: 'Unidad de Medida',
            backgroundColor: '#eb3636',
            borderColor: '#e51e1e',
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