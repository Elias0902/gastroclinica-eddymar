// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoProveedores() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=proveedores&orden=proveedorPorCompra'),
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=proveedores&orden=proveedorCompraPeriodo')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respProveedorPorCompra, respProveedorCompraPeriodo]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respProveedorPorCompra.ok, !respProveedorCompraPeriodo.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataProveedorPorCompra = await respProveedorPorCompra.json();
        const dataProveedorCompraPeriodo = await respProveedorCompraPeriodo.json();
        
        // para debug se imprime en consola
        //console.log('Datos Proveedor:', dataProveedorPorCompra);
        //console.log('Datos Proveedor:', dataProveedorCompraPeriodo);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            {
                tipo: 'bar',
                titulo: 'Proveedores por Monto Comprado',
                label: 'Total Gastado (€)',
                data: dataProveedorPorCompra,      
                campoLabel: 'Proveedor',            
                campoValor: 'TotalGastado',         
                yLabel: 'Euros (€)',
                xLabel: 'Proveedores',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'bar',
                titulo: 'Cantidad de Compras por Proveedor',
                label: 'Número de Compras',
                data: dataProveedorPorCompra,
                campoLabel: 'Proveedor',
                campoValor: 'TotalCompras',         
                yLabel: 'Cantidad de compras',
                xLabel: 'Proveedores',
                backgroundColor: '#FF6384',
                borderColor: '#E53935',
                ocultarEtiquetasX: true
            },
            {
                tipo: 'bar',
                titulo: 'Proveedores por Materias Primas',
                label: 'Cantidad de Materias Primas',
                data: dataProveedorPorCompra,
                campoLabel: 'Proveedor',
                campoValor: 'TotalMateriasPrimas',   
                yLabel: 'Cantidad de materias primas',
                xLabel: 'Proveedores',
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