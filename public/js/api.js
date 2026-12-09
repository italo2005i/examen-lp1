const TOKEN_KEY = 'tiendaapp_token'

const ROLE_LABELS = {
    admin: 'Administración',
    vendedor: 'Ventas',
    almacenista: 'Almacén',
}

export function token() {
    return localStorage.getItem(TOKEN_KEY) || ''
}

export function setToken(value) {
    if (value) {
        localStorage.setItem(TOKEN_KEY, value)
    } else {
        localStorage.removeItem(TOKEN_KEY)
    }
}

export async function api(path, options = {}) {
    const headers = {
        Accept: 'application/json',
        ...(options.headers || {}),
    }

    if (options.body) {
        headers['Content-Type'] = 'application/json'
    }

    if (token()) {
        headers.Authorization = `Bearer ${token()}`
    }

    const response = await fetch(`/api${path}`, { ...options, headers })

    if (response.status === 401 && path !== '/login') {
        setToken('')
        if (!window.location.pathname.startsWith('/login')) {
            window.location.assign('/login')
        }
    }

    const text = await response.text()
    const data = text ? JSON.parse(text) : null

    if (!response.ok) {
        const error = new Error('request failed')
        error.response = { status: response.status, data }
        throw error
    }

    return data
}

export function errorMessage(error, fallback = 'No se pudo completar la acción.') {
    const data = error?.response?.data
    if (!data) return fallback
    if (data.errors) return Object.values(data.errors).flat().join(' ')
    return data.message || fallback
}

export function money(value) {
    const [whole, fraction] = Number(value || 0).toFixed(2).split('.')
    return `$${whole.replace(/\B(?=(\d{3})+(?!\d))/g, ',')}.${fraction}`
}

export function formatDate(value) {
    if (!value) return '—'
    const [year, month, day] = String(value).slice(0, 10).split('-')
    if (!year || !month || !day) return String(value)
    return `${day}/${month}/${year}`
}

export function roleLabel(roles) {
    const name = roles?.[0]
    return ROLE_LABELS[name] || name || 'Usuario'
}

export function can(user, permission) {
    return Boolean(user?.permissions?.includes(permission))
}
