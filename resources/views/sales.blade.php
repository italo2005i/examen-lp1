@extends('layouts.app')

@section('title', 'Ventas · TiendaApp')

@section('page')
    <header class="page-head">
        <div>
            <h1>Ventas</h1>
            <p>Lo registrado en el mostrador.</p>
        </div>
        <button class="btn btn-primary" type="button" data-create hidden>Nueva venta</button>
    </header>
    <p class="alert" data-error hidden></p>
    <div class="sale-layout">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Fecha</th><th>Cliente</th><th>Registrada por</th><th>Total</th><th>Estado</th>
                    </tr>
                </thead>
                <tbody data-rows></tbody>
            </table>
        </div>
        <form class="panel form is-hidden" data-sale-form>
            <h2>Nueva venta</h2>
            <p class="alert" data-form-error hidden></p>
            <label>Cliente
                <select name="customer_id" required>
                    <option value="" disabled selected>Selecciona</option>
                </select>
            </label>
            <div data-lines></div>
            <button class="btn btn-ghost" type="button" data-add-line>Agregar producto</button>
            <p>Total estimado: <strong data-preview>$0.00</strong></p>
            <div class="form-actions">
                <button class="btn btn-ghost" type="button" data-cancel>Cancelar</button>
                <button class="btn btn-primary" type="submit">Registrar</button>
            </div>
        </form>
    </div>
@endsection

@push('page-scripts')
    <script type="module" src="{{ asset('js/sales.js') }}"></script>
@endpush
