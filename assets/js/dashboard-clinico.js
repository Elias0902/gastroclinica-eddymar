document.addEventListener('DOMContentLoaded', () => {
    const buttons = document.querySelectorAll('.dashboard-filter button');
    const rows = document.querySelectorAll('.metric-row');
    const blocks = document.querySelectorAll('.metric-block');
    const applyFilter = (filter) => {
        buttons.forEach(item => {
            const active = item.dataset.filter === filter;
            item.classList.toggle('active', active);
            item.setAttribute('aria-pressed', String(active));
        });
        rows.forEach(row => { row.hidden = filter !== 'todos' && row.dataset.category !== filter; });
        blocks.forEach(block => { block.hidden = !block.querySelector('.metric-row:not([hidden])'); });
    };
    buttons.forEach(button => button.addEventListener('click', () => applyFilter(button.dataset.filter)));
    document.querySelectorAll('.dashboard-section-index a').forEach(link => {
        link.addEventListener('click', () => applyFilter('todos'));
    });

    const dataElement = document.getElementById('dashboard-clinical-data');
    if (!dataElement) return;

    if (typeof Chart === 'undefined') {
        document.querySelectorAll('.chart-canvas').forEach(container => {
            const message = document.createElement('p');
            message.className = 'chart-load-error';
            message.textContent = 'No se pudo cargar la librería de gráficos.';
            container.replaceChildren(message);
        });
        return;
    }

    const data = JSON.parse(dataElement.textContent);
    const consultasCanvas = document.getElementById('consultasPorMes');
    const estudiosCanvas = document.getElementById('estudiosPorTipo');

    if (consultasCanvas) {
        new Chart(consultasCanvas, {
            type: 'bar',
            data: {
                labels: data.consultasPorMes.labels,
                datasets: [{
                    label: 'Consultas',
                    data: data.consultasPorMes.values,
                    backgroundColor: '#a3185b',
                    borderRadius: 5,
                    maxBarThickness: 34
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }

    if (estudiosCanvas) {
        new Chart(estudiosCanvas, {
            type: 'doughnut',
            data: {
                labels: data.estudiosPorTipo.labels,
                datasets: [{
                    data: data.estudiosPorTipo.values,
                    backgroundColor: ['#a3185b', '#d4af37', '#508c82', '#8461a6', '#df8061'],
                    borderColor: '#fff',
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
    const extraElement = document.getElementById('dashboard-extra-data');
    if (extraElement) {
        const extra = JSON.parse(extraElement.textContent);
        for (const [key, type] of [['nuevos','doughnut'], ['edades','pie'], ['diagnosticos','bar'], ['metodos','pie']]) {
            const canvas = document.getElementById('dashboard-extra-' + key);
            if (!canvas || !extra[key]?.length) continue;
            new Chart(canvas, { type, data: { labels: extra[key].map(row => row.etiqueta), datasets: [{ data: extra[key].map(row => Number(row.total)), backgroundColor: ['#a3185b','#d34f86','#e7a6bb','#d4af37','#8670ae'], borderWidth: 2, borderColor: '#fff' }] }, options: { responsive: true, maintainAspectRatio: false, indexAxis: key === 'diagnosticos' ? 'y' : 'x', plugins: { legend: { display: key !== 'diagnosticos', position: 'bottom' } }, scales: key === 'diagnosticos' ? { x: { beginAtZero: true, ticks: { precision: 0 } } } : {} } });
        }
    }
});
