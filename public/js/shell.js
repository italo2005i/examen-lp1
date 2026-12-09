import { api, can, roleLabel, setToken, token } from './api.js'

const main = document.querySelector('main[data-permission]')
const required = main?.dataset.permission || ''

if (!token()) {
    window.location.replace('/login')
} else {
    boot()
}

async function boot() {
    let user
    try {
        user = await api('/me')
    } catch {
        setToken('')
        window.location.replace('/login')
        return
    }

    if (required && !can(user, required)) {
        window.location.replace('/dashboard')
        return
    }

    document.querySelector('[data-user-name]').textContent = user.name
    document.querySelector('[data-user-role]').textContent = roleLabel(user.roles)

    document.querySelectorAll('[data-nav]').forEach((link) => {
        const permission = link.dataset.permission
        const allowed = !permission || can(user, permission)
        link.hidden = !allowed
        if (link.pathname === window.location.pathname) {
            link.classList.add('active')
        }
    })

    document.querySelector('[data-logout]').addEventListener('click', async () => {
        try {
            await api('/logout', { method: 'POST' })
        } catch {
            // La sesión local se cierra aunque el token ya no sirva.
        }
        setToken('')
        window.location.assign('/login')
    })

    document.dispatchEvent(new CustomEvent('tienda:ready', { detail: user }))
}
