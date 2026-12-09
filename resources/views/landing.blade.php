@extends('layouts.base')

@section('content')
    <div class="landing">
        <header class="topbar">
            <div class="topbar-inner">
                <a class="brand" href="{{ url('/') }}">
                    <span class="mark">T</span>
                    TiendaApp
                </a>
                <nav class="topbar-nav">
                    <a class="topbar-link" href="{{ url('/contacto') }}">Contáctenos</a>
                    <a class="btn btn-primary" href="{{ url('/login') }}">Iniciar sesión</a>
                </nav>
            </div>
        </header>

        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow">En el local</p>
                <h1>La tienda, con las cuentas claras.</h1>
                <p class="lede">
                    Lo que sale del anaquel queda anotado, el stock avisa antes de acabarse
                    y cada puesto ve solo su parte del día.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="{{ url('/login') }}">Iniciar sesión</a>
                    <a class="btn btn-ghost" href="#el-dia">Ver el día</a>
                </div>
            </div>
            <figure class="hero-photo">
                <img src="{{ asset('images/crates.jpg') }}" alt="Anaqueles de verdura fresca, ordenados por color.">
                <figcaption>Abarrotes, bebidas y limpieza</figcaption>
            </figure>
        </section>

        <section class="day" id="el-dia">
            <div class="section-head">
                <p class="eyebrow">El día</p>
                <h2>Del mostrador al anaquel.</h2>
            </div>
            <div class="day-grid">
                <article>
                    <figure>
                        <img src="{{ asset('images/market.jpg') }}" alt="Puesto de mercado con frutas y verduras al anochecer.">
                    </figure>
                    <div>
                        <p class="day-kicker">Mostrador</p>
                        <h3>La venta queda con nombre</h3>
                        <p>Cliente, quien la registró y los productos que salieron.</p>
                    </div>
                </article>
                <article>
                    <figure>
                        <img src="{{ asset('images/produce.jpg') }}" alt="Puesto de mercado lleno de fruta y verdura.">
                    </figure>
                    <div>
                        <p class="day-kicker">Catálogo</p>
                        <h3>Precio, costo y mínimo</h3>
                        <p>Cada producto guarda lo que cuesta, lo que vale y cuándo hay que reponer.</p>
                    </div>
                </article>
                <article>
                    <figure>
                        <img src="{{ asset('images/aisle.jpg') }}" alt="Pasillo de supermercado con anaqueles abastecidos.">
                    </figure>
                    <div>
                        <p class="day-kicker">Anaquel</p>
                        <h3>No se vende lo que no hay</h3>
                        <p>Si la existencia no alcanza, la venta no sale y queda anotado cuánto hay.</p>
                    </div>
                </article>
            </div>
        </section>

        <section class="roles">
            <div>
                <p class="eyebrow">El equipo</p>
                <h2>Cada puesto, su parte.</h2>
            </div>
            <ol>
                <li>
                    <strong>Administración</strong>
                    <span>El mes, el catálogo y todas las ventas.</span>
                </li>
                <li>
                    <strong>Ventas</strong>
                    <span>El mostrador y lo que registró.</span>
                </li>
                <li>
                    <strong>Almacén</strong>
                    <span>Productos, categorías y el stock.</span>
                </li>
            </ol>
        </section>

        <section class="closing">
            <div>
                <h2>El día ya está abierto.</h2>
                <p>Ventas, stock y catálogo, desde el mostrador.</p>
            </div>
            <a class="btn btn-primary" href="{{ url('/login') }}">Iniciar sesión</a>
        </section>

        <footer class="site-footer">
            <span>TiendaApp</span>
            <a href="{{ url('/contacto') }}">Contáctenos</a>
        </footer>
    </div>
@endsection
