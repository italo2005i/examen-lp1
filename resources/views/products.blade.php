@extends('layouts.app')

@section('title', 'Productos · TiendaApp')

@section('page')
    <header class="page-head">
        <div>
            <h1>Productos</h1>
            <p>Precio, costo y stock del catálogo.</p>
        </div>
        <div class="toolbar">
            <input data-search type="search" placeholder="Buscar producto">
            <button class="btn btn-primary" type="button" data-create>Nuevo producto</button>
        </div>
    </header>
    <p class="alert" data-error hidden></p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>SKU</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th></th>
                </tr>
            </thead>
            <tbody data-rows></tbody>
        </table>
    </div>
    <div class="modal-back is-hidden" data-modal>
        <form class="modal form" data-product-form>
            <h2>Nuevo producto</h2>
            <p class="alert" data-form-error hidden></p>
            <label>Nombre <input name="nombre" required></label>
            <div class="grid-2">
                <label>SKU <input name="sku" required></label>
                <label>Categoría
                    <select name="categoria_id" required>
                        <option value="" disabled selected>Selecciona</option>
                    </select>
                </label>
            </div>
            <div class="grid-2">
                <label>Precio <input name="precio" type="number" min="0" step="0.01" required></label>
                <label>Costo <input name="costo" type="number" min="0" step="0.01" required></label>
            </div>
            <div class="grid-2">
                <label>Stock <input name="stock" type="number" min="0" step="1" value="0" required></label>
                <label>Stock mínimo <input name="stock_minimo" type="number" min="0" step="1" value="0" required></label>
            </div>
            <div class="form-actions">
                <button class="btn btn-ghost" type="button" data-cancel>Cancelar</button>
                <button class="btn btn-primary" type="submit">Guardar</button>
            </div>
        </form>
    </div>
@endsection

@push('page-scripts')
    <script type="module" src="{{ asset('js/products.js') }}"></script>
@endpush
