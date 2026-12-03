import Chart from 'chart.js/auto';

const payloadNode = document.getElementById('dashboard-data');

if (payloadNode) {
    Chart.defaults.font.family = '"Hiragino Sans", "Hiragino Kaku Gothic ProN", Meiryo, sans-serif';
    Chart.defaults.font.size = 12;

    const summary = JSON.parse(payloadNode.textContent);

    renderDaily(summary.daily);
    renderSide('reports', summary.reports, '#223a70');
    renderSide('directions', summary.directions, '#1f6b4a');
}

function renderDaily(daily) {
    const canvas = document.getElementById('chart-daily');

    if (! canvas) {
        return;
    }

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: daily.labels,
            datasets: [
                { label: '入荷連絡書', data: daily.reports, backgroundColor: '#ABCDFA' },
                { label: '出荷指示書', data: daily.directions, backgroundColor: '#FAB1AB' },
            ],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}

function renderSide(key, side, color) {
    renderPie(`chart-${key}-customers`, side.customers);

    if (key === 'reports') {
        renderPie(`chart-${key}-depots`, side.depots);
    }

    renderBars(`chart-${key}-shippings`, side.shippings, color);
}

function renderPie(id, rows) {
    const canvas = document.getElementById(id);

    if (! canvas || rows.length === 0) {
        return;
    }

    const colors = rows.map((_, index) => paletteColor(index));

    new Chart(canvas, {
        type: 'pie',
        data: {
            labels: rows.map((row) => row.label),
            datasets: [{ data: rows.map((row) => row.count), backgroundColor: colors }],
        },
        options: {
            plugins: { legend: { display: false } },
        },
    });

    const legend = document.getElementById(id.replace('chart-', 'legend-'));

    if (! legend) {
        return;
    }

    rows.forEach((row, index) => {
        const item = document.createElement('li');
        item.className = 'flex items-center gap-2';
        const swatch = document.createElement('span');
        swatch.className = 'inline-block h-3 w-3 shrink-0';
        swatch.style.backgroundColor = colors[index];
        item.append(swatch, document.createTextNode(`${row.label} ${row.count}件`));
        legend.append(item);
    });
}

function renderBars(id, rows, color) {
    const canvas = document.getElementById(id);

    if (! canvas || rows.length === 0) {
        return;
    }

    canvas.parentElement.style.height = `${Math.max(220, rows.length * 32)}px`;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: rows.map((row) => row.label),
            datasets: [{ data: rows.map((row) => row.count), backgroundColor: color }],
        },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}

function paletteColor(index) {
    const palette = [
        '#223a70', '#1f6b4a', '#b85c38', '#6b4c9a', '#2a6f8f',
        '#8a6a2f', '#3d6b4f', '#8f3d55', '#4d6272', '#6e7f3a',
        '#c47b2b', '#3f6f8c', '#7a4e3a', '#5c6b2f', '#8a4b6b', '#2f5d50',
    ];

    return palette[index % palette.length];
}
