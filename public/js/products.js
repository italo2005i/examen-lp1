import { api, errorMessage, money } from './api.js'

const state = { products: [], categories: [], editingId: null }
const errorBox = document.querySelector('[data-error]')
const tbody = document.querySelector('[data-rows]')
const search = document.querySelector('[data-search]')
const modal = document.querySelector('[data-modal]')
const form = document.querySelector('[data-product-form]')
const formError = document.querySelector('[data-form-error]')
const categorySelect = form.querySelector('[name="categoria_id"]')

document.addEventListener('tienda:ready', () => load())
search.addEventListener('input', render)
document.querySelector('[data-create]').addEventListener('click', openCreate)
document.querySelector('[data-cancel]').addEventListener('click', closeModal)
modal.addEventListener('click', (event) => {
    if (event.target === modal) closeModal()
})
form.addEventListener('submit', save)
tbody.addEventListener('click', onTableClick)

async function load() {
    errorBox.hidden = true
    try {
        const [products, categories] = await Promise.all([
            api('/products'),
            api('/categories'),
        ])
        state.products = products
        state.categories = categories
        fillCategories()
        render()
    } catch (error) {
        showError(errorMessage(error, 'No se pudo cargar el catálogo.'))
    }
}

function fillCategories() {
    categorySelect.innerHTML = '<option value="" disabled>Selecciona</option>'
    for (const category of state.categories) {
        const option = document.createElement('option')
        option.value = category.id
        option.textContent = category.nombre
        categorySelect.append(option)
    }
}

function render() {
    const term = search.value.trim().toLowerCase()
    const rows = state.products.filter((product) => {
        const haystack = `${product.nombre} ${product.sku} ${product.category?.nombre || ''}`.toLowerCase()
        return haystack.includes(term)
    })
    tbody.replaceChildren()
    if (rows.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6">No hay productos para mostrar.</td></tr>'
        return
    }
    for (const product of rows) {
        const row = document.createElement('tr')
        const badgeClass = product.stock > product.stock_minimo ? 'badge ok' : 'badge'
        row.innerHTML = `
            <td>${escapeHtml(product.sku)}</td>
            <td>${escapeHtml(product.nombre)}</td>
            <td>${escapeHtml(product.category?.nombre || '—')}</td>
            <td>${money(product.precio)}</td>
            <td><span class="${badgeClass}">${product.stock}</span></td>
            <td>
                <div class="row-actions">
                    <button class="btn btn-ghost btn-small" type="button" data-edit="${product.id}">Editar</button>
                    <button class="btn btn-danger btn-small" type="button" data-delete="${product.id}">Eliminar</button>
                </div>
            </td>
        `
        tbody.append(row)
    }
}

function onTableClick(event) {
    const edit = event.target.closest('[data-edit]')
    const remove = event.target.closest('[data-delete]')
    if (edit) openEdit(state.products.find((product) => product.id === Number(edit.dataset.edit)))
    if (remove) destroy(state.products.find((product) => product.id === Number(remove.dataset.delete)))
}

function openCreate() {
    state.editingId = null
    form.reset()
    categorySelect.value = ''
    form.querySelector('[name="stock"]').value = 0
    form.querySelector('[name="stock_minimo"]').value = 0
    form.querySelector('h2').textContent = 'Nuevo producto'
    formError.hidden = true
    modal.classList.remove('is-hidden')
}

function openEdit(product) {
    state.editingId = product.id
    form.nombre.value = product.nombre
    form.sku.value = product.sku
    form.categoria_id.value = product.categoria_id
    form.precio.value = product.precio
    form.costo.value = product.costo
    form.stock.value = product.stock
    form.stock_minimo.value = product.stock_minimo
    form.querySelector('h2').textContent = 'Editar producto'
    formError.hidden = true
    modal.classList.remove('is-hidden')
}

function closeModal() {
    modal.classList.add('is-hidden')
}

async function save(event) {
    event.preventDefault()
    const button = form.querySelector('[type="submit"]')
    button.disabled = true
    button.textContent = 'Guardando…'
    formError.hidden = true
    const payload = {
        nombre: form.nombre.value,
        sku: form.sku.value,
        categoria_id: Number(form.categoria_id.value),
        precio: form.precio.value,
        costo: form.costo.value,
        stock: form.stock.value,
        stock_minimo: form.stock_minimo.value,
    }
    try {
        if (state.editingId) {
            await api(`/products/${state.editingId}`, { method: 'PUT', body: JSON.stringify(payload) })
        } else {
            await api('/products', { method: 'POST', body: JSON.stringify(payload) })
        }
        closeModal()
        await load()
    } catch (error) {
        formError.hidden = false
        formError.textContent = errorMessage(error)
    } finally {
        button.disabled = false
        button.textContent = 'Guardar'
    }
}

async function destroy(product) {
    if (!window.confirm(`¿Eliminar ${product.nombre}?`)) return
    errorBox.hidden = true
    try {
        await api(`/products/${product.id}`, { method: 'DELETE' })
        await load()
    } catch (error) {
        showError(errorMessage(error))
    }
}

function showError(message) {
    errorBox.hidden = false
    errorBox.textContent = message
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char])
}
