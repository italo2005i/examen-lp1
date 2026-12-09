import { api, errorMessage, setToken, token } from './api.js'

if (token()) {
    window.location.replace('/dashboard')
}

const form = document.querySelector('[data-login]')
const alertBox = document.querySelector('[data-login-error]')
const button = form.querySelector('button[type="submit"]')

form.addEventListener('submit', async (event) => {
    event.preventDefault()
    alertBox.hidden = true
    button.disabled = true
    button.textContent = 'Entrando…'

    try {
        const data = await api('/login', {
            method: 'POST',
            body: JSON.stringify({
                email: form.email.value,
                password: form.password.value,
            }),
        })
        setToken(data.token)
        window.location.assign('/dashboard')
    } catch (error) {
        alertBox.hidden = false
        alertBox.textContent = errorMessage(error, 'No se pudo iniciar sesión.')
        button.disabled = false
        button.textContent = 'Entrar'
    }
})
