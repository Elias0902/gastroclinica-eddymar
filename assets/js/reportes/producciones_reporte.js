// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoProducciones() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=produccion&orden=produccionCosto'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=produccion&orden=produccionPorProducto')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respProduccionCosto, respProduccionPorProducto]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respProduccionCosto.ok, !respProduccionPorProducto.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataProduccionCosto = await respProduccionCosto.json();
        const dataProduccionPorProducto = await respProduccionPorProducto.json();
        
        // para debug se imprime en consola
        //console.log('Datos Produccion:', dataProduccionCosto);
        //console.log('Datos Produccion:', dataProduccionPorProducto);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
        {
            tipo: 'bar',
            titulo: 'Costo de Producción por Lote',
            label: 'Costo Total (€)',
            data: dataProduccionCosto,
            campoLabel: 'Producto',
            campoValor: 'Costo_Total_Produccion',
            yLabel: 'Euros (€)',
            xLabel: 'Lote de Producción',
            backgroundColor: '#36A2EB',
            borderColor: '#1E88E5',
            ocultarEtiquetasX: true
        },
        {
            tipo: 'bar',
            titulo: 'Producción por Producto',
            label: 'Cantidad Producida',
            data: dataProduccionPorProducto,
            campoLabel: 'Producto',
            campoValor: 'Total_Producido',
            yLabel: 'Cantidad producida',
            xLabel: 'Productos',
            backgroundColor: '#FF6384',
            borderColor: '#E53935',
            ocultarEtiquetasX: true
        },
        {
            tipo: 'bar',
            titulo: 'Costo Total por Producto',
            label: 'Costo Total (€)',
            data: dataProduccionPorProducto,
            campoLabel: 'Producto',
            campoValor: 'Costo_Total_Produccion',
            yLabel: 'Euros (€)',
            xLabel: 'Productos',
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