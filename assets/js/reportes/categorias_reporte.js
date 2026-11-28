// Función principal que coordina ambas consultas y 
// muestra las gráficas en el modal
function verReporteGraficoCategorias() {
    
    // Mostrar el modal primero para mejor experiencia
    // declara una constante de modal
    const modal = new bootstrap.Modal(document.getElementById('modalEstadisticasModulo'));
    
    // llama la funcion abrir modal
    modal.show();
    
    // Realizar ambas consultas en paralelo
    // y se maneja promesas en ambas consultas
    Promise.all([
        fetch('index.php?url=reportes_estadisticos&action=grafica&tipo=categorias&orden=categoriaConMayorPedido')
    ])
    // respuestas asinconas de ambas consultas
    .then(async ([respCategoriaPedido]) => {

        // Verificar que ambas respuestas sean exitosas
        if (!respCategoriaPedido.ok) {
        
            // muestra mensaje de error
            throw new Error('Error en una o ambas consultas');
        }
        
        // Parsear ambas respuestas como JSON
        const dataCategoriaPedido = await respCategoriaPedido.json();
        
        // para debug se imprime en consola
        //console.log('Datos Categoria:', dataCategoriaPedido);
        
        // Construir el array de configuraciones para las gráficas
        const graficasConfig = [
            {
                tipo: 'bar',
                titulo: 'Unidades pedidas por categoría',
                label: 'Unidades Pedidas',
                data: dataCategoriaPedido,
                campoLabel: 'Nombre',
                campoValor: 'TotalUnidadesPedidas',
                yLabel: 'Cantidad de unidades',
                xLabel: 'Categorías',
                backgroundColor: '#36A2EB',
                borderColor: '#1E88E5'
            },
            {
                tipo: 'line',
                titulo: 'Cantidad de pedidos por categoría',
                label: 'Número de Pedidos',
                data: dataCategoriaPedido,
                campoLabel: 'Nombre',
                campoValor: 'TotalPedidos',
                yLabel: 'Cantidad de pedidos',
                xLabel: 'Categorías',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                borderColor: '#FF6384',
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