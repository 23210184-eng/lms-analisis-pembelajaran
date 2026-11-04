import Chart from 'chart.js/auto';

function initCharts() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        const configId = canvas.getAttribute('data-chart');
        const dataElement = document.getElementById(configId);

        if (!dataElement) {
            return;
        }

        try {
            const config = JSON.parse(dataElement.textContent);
            new Chart(canvas, config);
        } catch (error) {
            console.error('Gagal memuat chart:', configId, error);
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCharts);
} else {
    initCharts();
}
