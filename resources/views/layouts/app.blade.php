@extends('layouts.base')

@section('content')
    <div class="shell">
        <aside class="sidebar">
            <a class="brand" href="{{ url('/dashboard') }}">
                <span class="mark">T</span>
                TiendaApp
            </a>
            <nav>
                <a href="{{ url('/dashboard') }}" data-nav>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6V11h-6v9zm0-18v5h6V2h-6z"/></svg>
                    Resumen
                </a>
                <a href="{{ url('/productos') }}" data-nav data-permission="manage-products" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16v12H4zM8 7V5h8v2"/></svg>
                    Productos
                </a>
                <a href="{{ url('/categorias') }}" data-nav data-permission="manage-products" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h7v7H4zM13 5h7v7h-7zM4 14h7v5H4zM13 14h7v5h-7z"/></svg>
                    Categorías
                </a>
                <a href="{{ url('/ventas') }}" data-nav data-permission="view-own-sales" hidden>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3h9l3 3v15H6zM15 3v4h4M8 12h8M8 16h5"/></svg>
                    Ventas
                </a>
            </nav>
            <div class="sidebar-user">
                <strong data-user-name>…</strong>
                <span data-user-role></span>
                <button type="button" data-logout>Cerrar sesión</button>
            </div>
        </aside>
        <main class="content" data-permission="{{ $permission ?? '' }}">
            @yield('page')
        </main>
    </div>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('js/shell.js') }}"></script>
    @stack('page-scripts')
@endpush
