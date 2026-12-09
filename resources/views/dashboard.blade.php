@extends('layouts.app')

@section('title', 'Resumen · TiendaApp')

@section('page')
    <header class="page-head">
        <div>
            <h1>Resumen</h1>
            <p>Ventas del mes, catálogo y productos bajo el mínimo.</p>
        </div>
    </header>
    <p data-dashboard-status>Cargando resumen…</p>
    <div data-dashboard hidden>
        <section class="kpis">
            <article class="kpi"><span>Ventas del mes</span><strong data-month-total>—</strong></article>
            <article class="kpi kpi-leaf"><span>Productos en catálogo</span><strong data-products-count>—</strong></article>
            <article class="kpi kpi-alert"><span>Alertas de stock bajo</span><strong data-low-count>—</strong></article>
        </section>
        <section class="charts">
            <article class="panel">
                <h2>Ventas por mes</h2>
                <div class="chart-box"><canvas data-line-chart></canvas></div>
            </article>
            <article class="panel">
                <h2>Productos por categoría</h2>
                <div class="chart-box"><canvas data-bar-chart></canvas></div>
            </article>
        </section>
        <section class="panel stock-panel">
            <h2>Bajo el mínimo</h2>
            <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Mínimo</th></tr>
                </thead>
                <tbody data-low-stock></tbody>
            </table>
            </div>
        </section>
    </div>
@endsection

@push('page-scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script type="module" src="{{ asset('js/dashboard.js') }}"></script>
@endpush
