import { api, can, errorMessage, formatDate, money } from './api.js'

const state = { sales: [], products: [], customers: [], selectedId: null }
const errorBox = document.querySelector('[data-error]')
const tbody = document.querySelector('[data-rows]')
const form = document.querySelector('[data-sale-form]')
const formError = document.querySelector('[data-form-error]')
const lines = document.querySelector('[data-lines]')
const preview = document.querySelector('[data-preview]')
const createButton = document.querySelector('[data-create]')

document.addEventListener('tienda:ready', (event) => {
    createButton.hidden = !can(event.detail, 'create-sale')
    load()
})
createButton.addEventListener('click', openForm)
document.querySelector('[data-cancel]').addEventListener('click', () => form.classList.add('is-hidden'))
document.querySelector('[data-add-line]').addEventListener('click', () => addLine())
lines.addEventListener('click', (event) => {
    const button = event.target.closest('[data-remove-line]')
    if (!button || lines.children.length === 1) return
    button.closest('.line').remove()
    updatePreview()
    refreshRemoveButtons()
})
lines.addEventListener('input', updatePreview)
form.addEventListener('submit', submit)
tbody.addEventListener('click', (event) => {
    const row = event.target.closest('[data-sale]')
    if (!row) return
    const id = Number(row.dataset.sale)
    state.selectedId = state.selectedId === id ? null : id
    render()
})

async function load() {
    errorBox.hidden = true
    try {
        const [sales, products, customers] = await Promise.all([
            api('/sales'),
            api('/products'),
            api('/customers'),
        ])
        state.sales = sales
        state.products = products
        state.customers = customers
        fillCustomers()
        render()
    } catch (error) {
        errorBox.hidden = false
        errorBox.textContent = errorMessage(error, 'No se pudieron cargar las ventas.')
    }
}

function fillCustomers() {
    const select = form.querySelector('[name="customer_id"]')
    select.innerHTML = '<option value="" disabled selected>Selecciona</option>'
    for (const customer of state.customers) {
        const option = document.createElement('option')
        option.value = customer.id
        option.textContent = customer.nombre
        select.append(option)
    }
}

function render() {
    tbody.replaceChildren()
    if (state.sales.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">No hay ventas para mostrar.</td></tr>'
        return
    }
    for (const sale of state.sales) {
        const row = document.createElement('tr')
        row.className = 'clickable'
        row.dataset.sale = sale.id
        row.innerHTML = `
            <td>${formatDate(sale.fecha)}</td>
            <td>${escapeHtml(sale.customer?.nombre || '—')}</td>
            <td>${escapeHtml(sale.user?.name || '—')}</td>
            <td>${money(sale.total)}</td>
            <td><span class="badge ok">${escapeHtml(sale.estado)}</span></td>
        `
        tbody.append(row)
        if (state.selectedId === sale.id) {
            const detail = document.createElement('tr')
            detail.className = 'detail'
            const items = (sale.items || []).map((item) =>
                `<li>${escapeHtml(item.product?.nombre || 'Producto')} · ${item.cantidad} × ${money(item.precio_unitario)}</li>`
            ).join('')
            detail.innerHTML = `<td colspan="5"><ul>${items}</ul></td>`
            tbody.append(detail)
        }
    }
}

function openForm() {
    form.reset()
    lines.replaceChildren()
    addLine()
    formError.hidden = true
    form.classList.remove('is-hidden')
    updatePreview()
}

function addLine() {
    const line = document.createElement('div')
    line.className = 'line'
    const options = state.products.map((product) =>
        `<option value="${product.id}">${escapeHtml(product.nombre)} · stock ${product.stock}</option>`
    ).join('')
    line.innerHTML = `
        <select name="product_id" required>
            <option value="" disabled selected>Producto</option>
            ${options}
        </select>
        <input name="cantidad" type="number" min="1" step="1" value="1" required>
        <button class="btn btn-ghost btn-small" type="button" data-remove-line>Quitar</button>
    `
    lines.append(line)
    refreshRemoveButtons()
}

function refreshRemoveButtons() {
    const buttons = lines.querySelectorAll('[data-remove-line]')
    buttons.forEach((button) => {
        button.disabled = buttons.length === 1
    })
}

function updatePreview() {
    let total = 0
    lines.querySelectorAll('.line').forEach((line) => {
        const product = state.products.find((item) => item.id === Number(line.querySelector('[name="product_id"]').value))
        const quantity = Number(line.querySelector('[name="cantidad"]').value || 0)
        if (product) total += product.precio * quantity
    })
    preview.textContent = money(total)
}

async function submit(event) {
    event.preventDefault()
    const button = form.querySelector('[type="submit"]')
    button.disabled = true
    button.textContent = 'Guardando…'
    formError.hidden = true
    const items = [...lines.querySelectorAll('.line')].map((line) => ({
        product_id: Number(line.querySelector('[name="product_id"]').value),
        cantidad: Number(line.querySelector('[name="cantidad"]').value),
    }))
    try {
        await api('/sales', {
            method: 'POST',
            body: JSON.stringify({
                customer_id: Number(form.customer_id.value),
                items,
            }),
        })
        form.classList.add('is-hidden')
        await load()
    } catch (error) {
        formError.hidden = false
        formError.textContent = errorMessage(error)
    } finally {
        button.disabled = false
        button.textContent = 'Registrar'
    }
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char])
}
