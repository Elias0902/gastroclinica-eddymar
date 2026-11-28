function initStockStatus() {
    const stockCells = document.querySelectorAll('td[id="stock"]');
    
    stockCells.forEach(cell => {
        const stockText = cell.textContent.trim();
        const stockMatch = stockText.match(/(\d+)/);
        
        if (stockMatch) {
            const stock = parseInt(stockMatch[0]);
            
            // Configuración de colores por rango
            let bgColor, dotColor, textColor, shadowColor;
            
            if (stock >= 31) {
                // Verde (Alto)
                bgColor = 'linear-gradient(45deg, #008719, #008719)';
                dotColor = '#00cc44';
                shadowColor = '#0BDA51';
                textColor = 'white';
            } else if (stock >= 11) {
                // Amarillo (Medio)
                bgColor = 'linear-gradient(45deg, #ae7d00, #ae7d00)';
                dotColor = '#ff8800';
                shadowColor = '#ffaa00';
                textColor = 'white';
            } else {
                // Rojo (Bajo)
                bgColor = 'linear-gradient(45deg, #ff0000, #ff0000)';
                dotColor = '#ff0000';
                shadowColor = '#ff4444';
                textColor = 'white';
            }
            
            // Crea el badge completo
            cell.innerHTML = `
                <div style="
                    padding: 15px;
                    vertical-align: middle;
                    background: ${bgColor};
                    color: ${textColor};
                "
                >
                    <span>${stock}</span> Cajas
                    <span class="badge" style="
                        background: ${dotColor};
                        box-shadow: 0 0 10px ${shadowColor};
                    "></span>
                </div>
            `;
        }
    });
}
 
// Inicializar cuando carga la página
document.addEventListener('DOMContentLoaded', function() {
    initStockStatus();
});