@extends('layouts.base')

@section('title', 'Contáctenos · TiendaApp')

@section('content')
    <div class="contact-screen">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="{{ url('/') }}">
                    <span class="mark">T</span>
                    TiendaApp
                </a>
                <a class="btn btn-primary" href="{{ url('/login') }}">Iniciar sesión</a>
            </div>
        </header>

        <main class="contact-wrap">
            <div class="contact-copy">
                <p class="eyebrow">Contáctenos</p>
                <h1>Escríbenos al local.</h1>
                <p class="lede">Un correo, el motivo y tu comentario. Te respondemos a esa misma dirección.</p>
            </div>

            <form class="contact-card form" data-contact>
                <p class="alert" data-contact-error hidden></p>
                <p class="contact-ok" data-contact-ok hidden></p>

                <label class="hp" aria-hidden="true">
                    Sitio web
                    <input name="website" type="text" tabindex="-1" autocomplete="off" aria-hidden="true">
                </label>

                <label>
                    Correo
                    <input name="email" type="email" autocomplete="email" required>
                </label>
                <label>
                    Motivo
                    <select name="asunto" required>
                        <option value="" disabled selected>Elige una opción</option>
                        @foreach ($topics as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label>
                    Comentario
                    <textarea name="mensaje" required minlength="10" maxlength="2000" placeholder="Cuéntanos qué necesitas"></textarea>
                </label>

                <div
                    class="cf-turnstile"
                    data-sitekey="{{ $turnstileSiteKey }}"
                    data-theme="light"
                    data-language="es"
                ></div>

                <button class="btn btn-primary" type="submit">Enviar</button>
            </form>
        </main>
    </div>
@endsection

@push('scripts')
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <script type="module" src="{{ asset('js/contact.js') }}"></script>
@endpush
