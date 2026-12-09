import { api, errorMessage } from './api.js'

const form = document.querySelector('[data-contact]')
const errorBox = document.querySelector('[data-contact-error]')
const okBox = document.querySelector('[data-contact-ok]')
const button = form.querySelector('button[type="submit"]')

form.addEventListener('submit', async (event) => {
    event.preventDefault()
    errorBox.hidden = true
    okBox.hidden = true

    const turnstile = form.querySelector('[name="cf-turnstile-response"]')?.value || ''
    if (!turnstile) {
        errorBox.hidden = false
        errorBox.textContent = 'Confirma que no eres un robot.'
        return
    }

    button.disabled = true
    button.textContent = 'Enviando…'

    try {
        const data = await api('/contact', {
            method: 'POST',
            body: JSON.stringify({
                email: form.email.value,
                asunto: form.asunto.value,
                mensaje: form.mensaje.value,
                website: form.website.value,
                turnstile,
            }),
        })
        form.reset()
        window.turnstile?.reset()
        okBox.hidden = false
        okBox.textContent = data.message
    } catch (error) {
        window.turnstile?.reset()
        errorBox.hidden = false
        errorBox.textContent = errorMessage(error, 'No se pudo enviar el mensaje.')
    } finally {
        button.disabled = false
        button.textContent = 'Enviar'
    }
})
