@extends('layouts.base')

@section('title', 'Iniciar sesión · TiendaApp')

@section('content')
    <div class="auth-screen">
        <section class="auth-copy">
            <span class="shape shape-ring auth-ring" aria-hidden="true"></span>
            <a class="brand" href="{{ url('/') }}">
                <span class="mark">T</span>
                TiendaApp
            </a>
            <div>
                <p class="eyebrow">Mostrador</p>
                <h1>Buen día. El mostrador te espera.</h1>
                <p>Ventas, stock y catálogo del día, con el acceso de tu puesto.</p>
            </div>
        </section>
        <section class="auth-panel">
            <form class="auth-card" data-login>
                <h2>Iniciar sesión</h2>
                <p class="lede">Correo y contraseña del equipo.</p>
                <div class="form">
                    <p class="alert" data-login-error hidden></p>
                    <label>
                        Correo
                        <input name="email" type="email" autocomplete="username" required>
                    </label>
                    <label>
                        Contraseña
                        <input name="password" type="password" autocomplete="current-password" required>
                    </label>
                    <button class="btn btn-primary" type="submit">Entrar</button>
                </div>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('js/login.js') }}"></script>
@endpush
