// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoProductos() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
    fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=productos&orden=productoMasVendido'),
    fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=productos&orden=productoMenosVendido'),
    fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=productos&orden=productoStock')
    ])
    .then(async ([respProductoMas, respProductoMenos, respProductoStock]) => {

        // Verificar que todas las respuestas sean exitosas
        if (!respProductoMas.ok || !respProductoMenos.ok || !respProductoStock.ok) {
            throw new Error('Error en una o más consultas');
        }
        
        // Parsear todas las respuestas como JSON
        const dataProductoMas = await respProductoMas.json();
        const dataProductoMenos = await respProductoMenos.json();
        const dataProductoStock = await respProductoStock.json();
        
        // para debug se imprime en consola
        //console.log('Datos mas:', dataProductoMas);
        //console.log('Datos menos:', dataProductoMenos);
        //console.log('Datos stock:', dataProductoStock);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            {
                tipo: 'bar',
                titulo: 'Productos Más Vendidos',
                label: 'Unidades Vendidas',
                data: dataProductoMas,
                campoLabel: 'nombre_producto',
                campoValor: 'total_vendido',
                yLabel: 'Cantidad de unidades vendidas',
                xLabel: 'Productos',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5',
                ocultarEtiquetasX: true  // ← Esto oculta los nombres largos
            },
            {
                tipo: 'bar',
                titulo: 'Productos Menos Vendidos',
                label: 'Unidades Vendidas',
                data: dataProductoMenos,
                campoLabel: 'nombre_producto',
                campoValor: 'total_vendido',
                yLabel: 'Cantidad de unidades vendidas',
                xLabel: 'Productos',
                backgroundColor: '#FF6384',
                borderColor: '#E53935',
                ocultarEtiquetasX: true  // ← Esto oculta los nombres largos
            },
            {
                tipo: 'bar',
                titulo: 'Productos con Stock Bajo',
                label: 'Stock Actual',
                data: dataProductoStock,
                campoLabel: 'nombre_producto',
                campoValor: 'stock',
                yLabel: 'Cantidad en stock',
                xLabel: 'Productos',
                backgroundColor: '#FF9F40',
                borderColor: '#E67E22',
                ocultarEtiquetasX: true  // ← Esto oculta los nombres largos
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
