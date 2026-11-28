// Función global para mostrar múltiples gráficas en el modal
// Soporta: bar, line, doughnut, pie, radar, polarArea
function mostrarGraficasEnModal(graficasConfig) {

    const chartsContainer = document.getElementById('chartsContainer');
    const modalContent = document.getElementById('modalContent');
    const modalLoading = document.getElementById('modalLoading');
    const modalError = document.getElementById('modalError');
    const modalSubtitle = document.getElementById('modalSubtitle');

    // Validar que exista el contenedor
    if (!chartsContainer) {
        console.error('No se encontró el contenedor chartsContainer');
        return;
    }

    // Limpiar contenedor y gráficas anteriores
    chartsContainer.innerHTML = '';
    
    // Destruir instancias previas
    if (window.modalChartInstances) {
        window.modalChartInstances.forEach(chart => {
            if (chart) chart.destroy();
        });
    }

    window.modalChartInstances = [];

    // Mostrar loading
    if (modalLoading) modalLoading.classList.remove('d-none');
    if (modalContent) modalContent.classList.add('d-none');
    if (modalError) modalError.classList.add('d-none');

    try {

        const totalGraficas = graficasConfig.length;

        // Por cada gráfica, crear una columna y su canvas
        graficasConfig.forEach((config, index) => {
            let colSize = 12;
            
            if (totalGraficas === 1) colSize = 12;
            else if (totalGraficas === 2) colSize = 6;
            else if (totalGraficas === 3) colSize = 4;
            else if (totalGraficas >= 4) colSize = 6;
            
            if (config.tipo === 'doughnut' || config.tipo === 'pie') {
                if (totalGraficas === 2) colSize = 6;
                if (totalGraficas === 3) colSize = 4;
            }

            const colDiv = document.createElement('div');
            colDiv.className = `col-lg-${colSize} col-md-${colSize} mb-4`;
            colDiv.innerHTML = `
                <div class="estadisticos-chart-box h-100">
                    <span class="estadisticos-chart-label">${config.titulo}</span>
                    <div class="estadisticos-chart-canvas-wrap" style="min-height: 400px;">
                        <canvas id="canvasChartModulo_${index}" style="width:100%; height:350px;"></canvas>
                    </div>
                </div>
            `;
            chartsContainer.appendChild(colDiv);
        });

        if (modalLoading) modalLoading.classList.add('d-none');
        if (modalContent) modalContent.classList.remove('d-none');
        if (modalSubtitle) modalSubtitle.textContent = `${totalGraficas} gráfica(s) generada(s)`;

        // Dibujar cada gráfica
        setTimeout(() => {
            graficasConfig.forEach((config, index) => {
                const canvas = document.getElementById(`canvasChartModulo_${index}`);
                if (!canvas) return;

                const ctx = canvas.getContext('2d');
                
                let labels, valores, datosAdicionales = [];
                
                // Procesar datos según la configuración
                if (config.datosProcesados) {
                    labels = config.datosProcesados.labels;
                    valores = config.datosProcesados.valores;
                } else if (config.data && config.data.length > 0) {
                    const primerItem = config.data[0];
                    
                    let labelKey = config.campoLabel;
                    if (!labelKey) {
                        const posiblesLabels = ['Nombre', 'nombre', 'nombre_cliente', 'tipo', 'categoria', 'mes', 'producto', 'nombre_producto'];
                        labelKey = posiblesLabels.find(key => primerItem && primerItem.hasOwnProperty(key));
                    }
                    
                    let valorKey = config.campoValor;
                    if (!valorKey) {
                        const posiblesValores = ['total_vendido', 'stock', 'Credito', 'credito', 'CantidadClientes', 'cantidad', 'saldo_pendiente', 'total', 'monto', 'TotalProductos', 'total_pedidos', 'valor'];
                        valorKey = posiblesValores.find(key => primerItem && primerItem.hasOwnProperty(key));
                    }
                    
                    labels = config.data.map(item => labelKey ? item[labelKey] : `Item ${item.Nro || ''}`);
                    valores = config.data.map(item => valorKey ? (item[valorKey] || 0) : 0);
                    
                    datosAdicionales = config.data.map(item => ({ extra: item }));
                }

                // Función para acortar nombres largos (manteniendo legibilidad)
                const acortarNombre = (nombre, maxLen = 20) => {
                    if (!nombre) return '';
                    if (nombre.length <= maxLen) return nombre;
                    return nombre.substring(0, maxLen - 3) + '...';
                };

                // Acortar etiquetas para mejor visualización
                const labelsMostradas = labels.map(l => acortarNombre(l, 22));

                // Configuración base de la gráfica
                let chartConfig = {
                    type: config.tipo,
                    data: {
                        labels: labelsMostradas,
                        datasets: [{
                            label: config.label || 'Datos',
                            data: valores,
                            borderWidth: config.borderWidth || 2,
                            tension: config.tipo === 'line' ? 0.3 : 0,
                            fill: config.tipo === 'line' ? true : false,
                            borderRadius: config.tipo === 'bar' ? 6 : 0,
                            barPercentage: config.tipo === 'bar' ? 0.7 : undefined,
                            categoryPercentage: config.tipo === 'bar' ? 0.8 : undefined
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        layout: {
                            padding: {
                                left: 10,
                                right: 10,
                                top: 20,
                                bottom: 30
                            }
                        },
                        plugins: {
                            legend: { 
                                position: config.tipo === 'doughnut' || config.tipo === 'pie' ? 'bottom' : 'top',
                                labels: { 
                                    font: { size: 11 },
                                    boxWidth: config.tipo === 'doughnut' || config.tipo === 'pie' ? 10 : 40
                                }
                            },
                            tooltip: { 
                                callbacks: {
                                    title: (tooltipItems) => {
                                        // Mostrar nombre completo en el tooltip
                                        const index = tooltipItems[0].dataIndex;
                                        return labels[index] || '';
                                    },
                                    label: (context) => {
                                        let value = context.raw;
                                        let label = context.dataset.label || '';
                                        
                                        if (config.tipo === 'doughnut' || config.tipo === 'pie') {
                                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                            const percentage = ((value / total) * 100).toFixed(1);
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                        
                                        if (config.titulo?.includes('Stock')) {
                                            return `${label}: ${value} unidades en stock`;
                                        }
                                        if (config.titulo?.includes('Vendidos')) {
                                            return `${label}: ${value} unidades vendidas`;
                                        }
                                        
                                        return `${label}: ${value}`;
                                    }
                                }
                            }
                        }
                    }
                };

                // Configuración específica para gráficos de barras y líneas
                if (config.tipo === 'bar' || config.tipo === 'line') {
                    chartConfig.options.scales = {
                        y: { 
                            beginAtZero: true, 
                            title: { display: true, text: config.yLabel || 'Valor', font: { size: 12, weight: 'bold' } },
                            ticks: {
                                stepSize: config.yLabel?.includes('clientes') || config.yLabel?.includes('productos') ? 1 : undefined,
                                precision: config.yLabel?.includes('clientes') || config.yLabel?.includes('productos') ? 0 : undefined,
                                callback: function(value) {
                                    if (config.yLabel?.includes('€')) {
                                        return value.toLocaleString('es-ES') + ' €';
                                    }
                                    return value;
                                }
                            },
                            grid: { color: 'rgba(0, 0, 0, 0.1)' }
                        },
                        x: { 
                            title: { display: true, text: config.xLabel || 'Categorías', font: { size: 12, weight: 'bold' } },
                            ticks: {
                                maxRotation: 35,
                                minRotation: 35,
                                autoSkip: true,
                                autoSkipPadding: 10,
                                font: { size: 10 }
                            },
                            grid: { display: false }
                        }
                    };
                }

                // Colores para gráficos
                if (config.tipo === 'bar') {
                    chartConfig.data.datasets[0].backgroundColor = config.backgroundColor || '#36A2EB';
                    chartConfig.data.datasets[0].borderColor = config.borderColor || '#1E88E5';
                } 
                else if (config.tipo === 'line') {
                    chartConfig.data.datasets[0].backgroundColor = config.backgroundColor || 'rgba(54, 162, 235, 0.2)';
                    chartConfig.data.datasets[0].borderColor = config.borderColor || '#36A2EB';
                    chartConfig.data.datasets[0].pointBackgroundColor = config.borderColor || '#36A2EB';
                    chartConfig.data.datasets[0].pointBorderColor = '#fff';
                    chartConfig.data.datasets[0].pointRadius = 5;
                    chartConfig.data.datasets[0].pointHoverRadius = 7;
                }
                else if (config.tipo === 'doughnut' || config.tipo === 'pie') {
                    const coloresPorDefecto = ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#66BB6A', '#FF7043'];
                    chartConfig.data.datasets[0].backgroundColor = Array.isArray(config.backgroundColor) ? 
                        config.backgroundColor : coloresPorDefecto;
                    chartConfig.data.datasets[0].borderColor = config.borderColor || '#fff';
                    chartConfig.data.datasets[0].borderWidth = 2;
                    chartConfig.options.plugins.legend.position = 'bottom';
                }

                // Soporte para gráficos de barras horizontales
                if (config.indexAxis === 'y') {
                    chartConfig.options.indexAxis = 'y';
                    if (chartConfig.options.scales) {
                        const tempTitle = chartConfig.options.scales.x.title.text;
                        chartConfig.options.scales.x.title.text = chartConfig.options.scales.y.title.text;
                        chartConfig.options.scales.y.title.text = tempTitle;
                    }
                }

                // Crear gráfica
                const chart = new Chart(ctx, chartConfig);
                window.modalChartInstances.push(chart);
            });
        }, 100);

    } catch (error) {
        console.error('Error al generar gráficas:', error);
        if (modalLoading) modalLoading.classList.add('d-none');
        if (modalError) {
            modalError.classList.remove('d-none');
            modalError.textContent = 'Error al cargar las gráficas: ' + error.message;
        }
    }
}