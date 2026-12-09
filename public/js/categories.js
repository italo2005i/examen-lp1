import { api, errorMessage } from './api.js'

const state = { categories: [], editingId: null }
const errorBox = document.querySelector('[data-error]')
const tbody = document.querySelector('[data-rows]')
const modal = document.querySelector('[data-modal]')
const form = document.querySelector('[data-category-form]')
const formError = document.querySelector('[data-form-error]')

document.addEventListener('tienda:ready', () => load())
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
        state.categories = await api('/categories')
        render()
    } catch (error) {
        errorBox.hidden = false
        errorBox.textContent = errorMessage(error, 'No se pudieron cargar las categorías.')
    }
}

function render() {
    tbody.replaceChildren()
    if (state.categories.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4">Todavía no hay categorías.</td></tr>'
        return
    }
    for (const category of state.categories) {
        const row = document.createElement('tr')
        row.innerHTML = `
            <td>${escapeHtml(category.nombre)}</td>
            <td>${escapeHtml(category.descripcion || '—')}</td>
            <td>${category.products_count}</td>
            <td>
                <div class="row-actions">
                    <button class="btn btn-ghost btn-small" type="button" data-edit="${category.id}">Editar</button>
                    <button class="btn btn-danger btn-small" type="button" data-delete="${category.id}">Eliminar</button>
                </div>
            </td>
        `
        tbody.append(row)
    }
}

function onTableClick(event) {
    const edit = event.target.closest('[data-edit]')
    const remove = event.target.closest('[data-delete]')
    if (edit) openEdit(state.categories.find((category) => category.id === Number(edit.dataset.edit)))
    if (remove) destroy(state.categories.find((category) => category.id === Number(remove.dataset.delete)))
}

function openCreate() {
    state.editingId = null
    form.reset()
    form.querySelector('h2').textContent = 'Nueva categoría'
    formError.hidden = true
    modal.classList.remove('is-hidden')
}

function openEdit(category) {
    state.editingId = category.id
    form.nombre.value = category.nombre
    form.descripcion.value = category.descripcion || ''
    form.querySelector('h2').textContent = 'Editar categoría'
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
    const payload = { nombre: form.nombre.value, descripcion: form.descripcion.value }
    try {
        if (state.editingId) {
            await api(`/categories/${state.editingId}`, { method: 'PUT', body: JSON.stringify(payload) })
        } else {
            await api('/categories', { method: 'POST', body: JSON.stringify(payload) })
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

async function destroy(category) {
    if (!window.confirm(`¿Eliminar ${category.nombre}?`)) return
    errorBox.hidden = true
    try {
        await api(`/categories/${category.id}`, { method: 'DELETE' })
        await load()
    } catch (error) {
        errorBox.hidden = false
        errorBox.textContent = errorMessage(error)
    }
}

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    })[char])
}
