document.addEventListener('DOMContentLoaded', () => {
    const source = document.getElementById('reportes-clinicos-data');
    if (typeof Chart === 'undefined') return;
    const data = source ? JSON.parse(source.textContent) : null;
    for (const [key, type] of [['nuevos','doughnut'],['edades','pie'],['diagnosticos','bar'],['metodos','pie']]) {
        const canvas = document.getElementById('reporte-' + key);
        if (!canvas || !data?.[key]?.length) continue;
        new Chart(canvas, { type, data: { labels: data[key].map(row => row.etiqueta), datasets: [{ data: data[key].map(row => Number(row.total)), backgroundColor: ['#a3185b','#d34f86','#e7a6bb','#d4af37','#8670ae'] }] }, options: { responsive: true, maintainAspectRatio: false, indexAxis: key === 'diagnosticos' ? 'y' : 'x', plugins: { legend: { display: key !== 'diagnosticos', position: 'bottom' } } } });
    }
    const modulesSource = document.getElementById('reportes-modulos-data');
    const modulesCanvas = document.getElementById('reporte-modulos');
    if (modulesSource && modulesCanvas) {
        const modules = Object.values(JSON.parse(modulesSource.textContent)).filter(item => !item.error);
        const all = modules.length > 1;
        const rows = all ? modules.map(item => ({ etiqueta: item.titulo, total: item.total })) : (modules[0]?.estados || []);
        if (all) modulesCanvas.parentElement.style.height = Math.max(350, rows.length * 31) + 'px';
        if (rows.length) new Chart(modulesCanvas, { type: all ? 'bar' : 'doughnut', data: { labels: rows.map(row => row.etiqueta), datasets: [{ data: rows.map(row => Number(row.total)), backgroundColor: ['#a3185b','#d34f86','#e7a6bb','#d4af37','#8670ae'] }] }, options: { responsive: true, maintainAspectRatio: false, indexAxis: all ? 'y' : 'x', plugins: { legend: { display: !all, position: 'bottom' } }, scales: all ? { x: { beginAtZero: true, ticks: { precision: 0 } } } : {} } });
    }
});
