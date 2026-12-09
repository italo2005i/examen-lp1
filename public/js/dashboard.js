import { api, errorMessage, money } from './api.js'

const status = document.querySelector('[data-dashboard-status]')
const body = document.querySelector('[data-dashboard]')
let charts = []

document.addEventListener('tienda:ready', () => load())

async function load() {
    status.textContent = 'Cargando resumen…'
    body.hidden = true
    try {
        const [summary, products] = await Promise.all([
            api('/dashboard/summary'),
            api('/products'),
        ])
        status.hidden = true
        body.hidden = false
        document.querySelector('[data-month-total]').textContent = money(summary.month_sales_total)
        document.querySelector('[data-products-count]').textContent = summary.products_count
        document.querySelector('[data-low-count]').textContent = summary.low_stock_products.length
        renderLowStock(summary.low_stock_products)
        draw(summary.sales_by_month, groupByCategory(products))
    } catch (error) {
        status.hidden = false
        status.className = 'alert'
        status.textContent = errorMessage(error, 'No se pudo cargar el resumen.')
    }
}

function renderLowStock(products) {
    const tbody = document.querySelector('[data-low-stock]')
    tbody.replaceChildren()
    if (products.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4">Ningún producto está bajo el mínimo.</td></tr>'
        return
    }
    for (const product of products) {
        const row = document.createElement('tr')
        row.innerHTML = `
            <td>${escapeHtml(product.nombre)}</td>
            <td>${escapeHtml(product.category?.nombre || '—')}</td>
            <td><span class="badge">${product.stock}</span></td>
            <td>${product.stock_minimo}</td>
        `
        tbody.append(row)
    }
}

function groupByCategory(products) {
    const counts = new Map()
    for (const product of products) {
        const name = product.category?.nombre || 'Sin categoría'
        counts.set(name, (counts.get(name) || 0) + 1)
    }
    return [...counts.entries()].map(([label, total]) => ({ label, total }))
}

function draw(months, bars) {
    charts.forEach((chart) => chart.destroy())
    charts = [
        new Chart(document.querySelector('[data-line-chart]'), {
            type: 'line',
            data: {
                labels: months.map((month) => month.label),
                datasets: [{
                    data: months.map((month) => month.total),
                    borderColor: '#1f6b4a',
                    backgroundColor: 'rgba(31, 107, 74, 0.15)',
                    fill: true,
                    tension: 0.25,
                    pointRadius: 3,
                }],
            },
            options: chartOptions(),
        }),
        new Chart(document.querySelector('[data-bar-chart]'), {
            type: 'bar',
            data: {
                labels: bars.map((bar) => bar.label),
                datasets: [{
                    data: bars.map((bar) => bar.total),
                    backgroundColor: '#c4841d',
                    borderRadius: 6,
                }],
            },
            options: chartOptions(),
        }),
    ]
}

function chartOptions() {
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: '#5e6b64' } },
            y: { beginAtZero: true, ticks: { color: '#5e6b64' }, grid: { color: '#eee6d8' } },
        },
    }
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char])
}
