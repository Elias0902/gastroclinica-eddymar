// Función universal para exportar las gráficas del modal a PDF
async function exportarPDF() {
    
    // define btn de exportacion
    const btn = document.getElementById('btnExportarPDF');

    // valida btn
    if (!btn) {

        // retorna
        return;
    }
    
    // Guardar texto original del botón
    const textoOriginal = btn.innerHTML;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Generando PDF...';
    btn.disabled = true;

    try {

        // Verificar que el modal esté abierto y contenga gráficas
        const modal = document.getElementById('modalEstadisticasModulo');
        
        // valida modal
        if (!modal) {

            // msj de error
            throw new Error('Modal no encontrado');
        }
        
        // Buscar el contenedor de gráficas dentro del modal activo
        const chartsContainer = document.getElementById('chartsContainer');
        
        // valida container
        if (!chartsContainer) {

            // msj de error
            throw new Error('Contenedor de gráficas no encontrado');
        }
        
        // Verificar si hay gráficas
        const chartBoxes = chartsContainer.querySelectorAll('.estadisticos-chart-box');
        
        // valida grficas
        if (chartBoxes.length === 0) {
            
            // msj de error
            throw new Error('No hay gráficas para exportar. Primero cargue los datos.');
        }
        
        // Esperar un momento para asegurar que las gráficas estén renderizadas
        await new Promise(resolve => setTimeout(resolve, 500));
        
        // Crear un contenedor temporal para mejor captura
        const tempDiv = document.createElement('div');
        tempDiv.style.position = 'absolute';
        tempDiv.style.top = '-9999px';
        tempDiv.style.left = '-9999px';
        tempDiv.style.backgroundColor = '#ffffff';
        tempDiv.style.width = '210mm'; // Ancho A4
        tempDiv.style.fontFamily = 'Arial, Helvetica, sans-serif';
        
        // ==================== HEADER CORPORATIVO ====================
        const header = document.createElement('div');
        header.style.backgroundColor = '#cc1d1d';
        header.style.color = 'white';
        header.style.padding = '15px 20px';
        header.style.marginBottom = '20px';
        header.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 28px; font-weight: bold;">N</div>
                    <div>
                        <div style="font-size: 18px; font-weight: bold;">La Larense de Alimentos C.A.</div>
                        <div style="font-size: 11px; opacity: 0.9;">Natys</div>
                    </div>
                </div>
                <div style="text-align: right; font-size: 10px;">
                    <div>RIF: J-12345678-0</div>
                    <div>Tel: +58 (251) 555-1234</div>
                </div>
            </div>
        `;
        tempDiv.appendChild(header);
        
        // Título del reporte
        const modalTitle = document.getElementById('modalTitle');
        const modalSubtitle = document.getElementById('modalSubtitle');
        
        const titleSection = document.createElement('div');
        titleSection.style.textAlign = 'center';
        titleSection.style.marginBottom = '20px';
        titleSection.style.padding = '0 20px';
        titleSection.innerHTML = `
            <h2 style="color: #2c3e50; margin-bottom: 10px; font-size: 20px;">${modalTitle ? modalTitle.innerText : 'Estadísticas del Módulo'}</h2>
            <p style="color: #7f8c8d; margin-bottom: 5px; font-size: 12px;">${modalSubtitle && modalSubtitle.innerText !== 'Cargando datos...' ? modalSubtitle.innerText : 'Reporte de estadísticas'}</p>
            <hr style="border-top: 2px solid #cc1d1d; width: 50px; margin: 10px auto;">
        `;
        tempDiv.appendChild(titleSection);
        
        // Clonar el contenedor de gráficas
        const chartsClone = chartsContainer.cloneNode(true);
        chartsClone.style.padding = '0 20px';
        
        // Procesar cada canvas dentro del clon para convertirlos a imágenes
        const canvases = chartsClone.querySelectorAll('canvas');
        for (let i = 0; i < canvases.length; i++) {
            const canvas = canvases[i];
            const originalCanvasId = canvas.id;
            const originalCanvas = document.getElementById(originalCanvasId);
            
            if (originalCanvas && originalCanvas.width > 0) {
                try {
                    // Convertir canvas a imagen
                    const imgData = originalCanvas.toDataURL('image/png');
                    const img = document.createElement('img');
                    img.src = imgData;
                    img.style.width = '100%';
                    img.style.height = 'auto';
                    img.style.display = 'block';
                    img.style.margin = '0 auto';
                    
                    // Reemplazar canvas con imagen
                    canvas.parentNode.replaceChild(img, canvas);
                } catch (e) {
                    console.error(`Error procesando canvas ${i}:`, e);
                }
            }
        }
        
        tempDiv.appendChild(chartsClone);
        
        // Agregar nota al final
        const nota = document.querySelector('.estadisticos-nota');
        if (nota) {
            const notaClone = nota.cloneNode(true);
            notaClone.style.marginTop = '20px';
            notaClone.style.padding = '10px';
            notaClone.style.backgroundColor = '#f8f9fa';
            notaClone.style.borderRadius = '5px';
            notaClone.style.fontSize = '10px';
            notaClone.style.color = '#6c757d';
            notaClone.style.margin = '20px';
            tempDiv.appendChild(notaClone);
        }
        
        // ==================== FOOTER CORPORATIVO ====================
        const footer = document.createElement('div');
        footer.style.position = 'relative';
        footer.style.marginTop = '30px';
        footer.style.padding = '10px 20px';
        footer.style.backgroundColor = '#f8f9fa';
        footer.style.borderTop = '2px solid #cc1d1d';
        footer.style.fontSize = '9px';
        footer.style.color = '#6c757d';
        footer.style.textAlign = 'center';
        footer.innerHTML = `
            <div style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <span>📅 ${new Date().toLocaleString()}</span>
                <span>🏢 La Larense de Alimentos C.A. - Natys</span>
                <span>📄 Documento confidencial</span>
            </div>
            <div style="margin-top: 5px;">
                <span>Carrera 3 entre calles 2 y 4, Zona Industrial II, Barquisimeto, Estado Lara</span>
            </div>
            <div style="margin-top: 3px;">
                <span>📞 +58 (251) 555-1234 | ✉️ ventas@lalarense.com</span>
            </div>
        `;
        tempDiv.appendChild(footer);
        
        document.body.appendChild(tempDiv);
        
        // Capturar el contenedor temporal
        const canvas = await html2canvas(tempDiv, {
            scale: 2,
            backgroundColor: '#ffffff',
            logging: false,
            useCORS: true,
            allowTaint: false
        });
        
        // Eliminar elemento temporal
        document.body.removeChild(tempDiv);
        
        // Convertir a imagen
        const imgData = canvas.toDataURL('image/png');
        
        // Crear PDF
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'p',
            unit: 'mm',
            format: 'a4'
        });
        
        // Calcular dimensiones
        const pdfWidth = 190;
        const pdfHeight = (canvas.height * pdfWidth) / canvas.width;
        const pageHeight = 277;
        
        // Agregar al PDF
        let yPosition = 10;
        let remainingHeight = pdfHeight;
        
        pdf.addImage(imgData, 'PNG', 10, yPosition, pdfWidth, pdfHeight);
        remainingHeight -= pageHeight;
        
        // Agregar más páginas si es necesario
        while (remainingHeight > 0) {
            pdf.addPage();
            yPosition = 10 - (pdfHeight - remainingHeight);
            pdf.addImage(imgData, 'PNG', 10, yPosition, pdfWidth, pdfHeight);
            remainingHeight -= pageHeight;
        }
        
        // Guardar PDF
        const fecha = new Date().toISOString().slice(0, 19).replace(/:/g, '-');
        pdf.save(`estadisticas_${fecha}.pdf`);
        
        // Mostrar mensaje de éxito
        mostrarNotificacion('PDF generado correctamente', 'success');
        
    } catch (error) {
        console.error('Error al generar PDF:', error);
        mostrarNotificacion(error.message || 'Error al generar el PDF', 'error');
    } finally {
        // Restaurar botón
        if (btn) {
            btn.innerHTML = '<i class="fa fa-print me-1"></i> Exportar en PDF';
            btn.disabled = false;
        }
    }
}

// Función auxiliar para notificaciones
function mostrarNotificacion(mensaje, tipo) {
    
    // Eliminar notificación anterior
    const notificacionExistente = document.getElementById('pdfNotificacion');
    if (notificacionExistente) notificacionExistente.remove();
    
    // Crear nueva notificación
    const notificacion = document.createElement('div');
    notificacion.id = 'pdfNotificacion';
    notificacion.style.position = 'fixed';
    notificacion.style.bottom = '20px';
    notificacion.style.right = '20px';
    notificacion.style.zIndex = '9999';
    notificacion.style.padding = '12px 20px';
    notificacion.style.borderRadius = '8px';
    notificacion.style.fontSize = '14px';
    notificacion.style.fontWeight = '500';
    notificacion.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    notificacion.style.backgroundColor = tipo === 'success' ? '#d4edda' : '#f8d7da';
    notificacion.style.color = tipo === 'success' ? '#155724' : '#721c24';
    notificacion.style.borderLeft = `4px solid ${tipo === 'success' ? '#28a745' : '#dc3545'}`;
    notificacion.innerHTML = `<i class="fa ${tipo === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} me-2"></i> ${mensaje}`;
    
    document.body.appendChild(notificacion);
    
    // Auto-cerrar después de 3 segundos
    setTimeout(() => notificacion.remove(), 3000);
}