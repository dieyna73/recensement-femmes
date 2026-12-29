document.addEventListener('DOMContentLoaded', () => {
    const status = document.getElementById('statusChart');
    if (status) new Chart(status, {
        type: 'doughnut',
        data: { labels: ['Validées', 'En attente', 'À vérifier'], datasets: [{ data: [92.5, 5.2, 2.3], backgroundColor: ['#087bc4','#f28a36','#c8d3df'], borderWidth: 0, hoverOffset: 5 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => `${c.label}: ${c.raw}%` } } } }
    });
    const trend = document.getElementById('trendChart');
    if (trend) new Chart(trend, {
        type: 'line',
        data: { labels: ['Juil','Août','Sept','Oct','Nov','Déc'], datasets: [{ label: 'Inscriptions', data: [610000,760000,900000,1020000,1140000,1245320], borderColor: '#087bc4', backgroundColor: 'rgba(8,123,196,.12)', fill: true, tension: .35, pointRadius: 3, pointBackgroundColor: '#fff', pointBorderWidth: 2 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: '#edf2f7' }, ticks: { font: { size: 9 }, callback: v => v >= 1000000 ? (v/1000000).toFixed(1)+'M' : (v/1000)+'k' } }, x: { grid: { display: false }, ticks: { font: { size: 9 } } } } }
    });
    const age = document.getElementById('ageChart');
    if (age) new Chart(age, {
        type: 'bar',
        data: { labels: ['15–24 ans','25–34 ans','35–44 ans','45–54 ans','55 ans +'], datasets: [{ data: [8.1,24.7,34.2,23.5,9.5], backgroundColor: ['#087bc4','#22b4c8','#f28a36','#54b77b','#173f70'], borderRadius: 6, maxBarThickness: 42 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => `${c.raw}%` } } }, scales: { y: { display: false, max: 40, grid: { display: false } }, x: { grid: { display: false }, ticks: { font: { size: 9 } } } } }
    });
    const toggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
});
