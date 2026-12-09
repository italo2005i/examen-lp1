@extends('layouts.app')

@section('title', 'Categorías · TiendaApp')

@section('page')
    <header class="page-head">
        <div>
            <h1>Categorías</h1>
            <p>Grupos del catálogo.</p>
        </div>
        <button class="btn btn-primary" type="button" data-create>Nueva categoría</button>
    </header>
    <p class="alert" data-error hidden></p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Nombre</th><th>Descripción</th><th>Productos</th><th></th></tr>
            </thead>
            <tbody data-rows></tbody>
        </table>
    </div>
    <div class="modal-back is-hidden" data-modal>
        <form class="modal form" data-category-form>
            <h2>Nueva categoría</h2>
            <p class="alert" data-form-error hidden></p>
            <label>Nombre <input name="nombre" required></label>
            <label>Descripción <textarea name="descripcion"></textarea></label>
            <div class="form-actions">
                <button class="btn btn-ghost" type="button" data-cancel>Cancelar</button>
                <button class="btn btn-primary" type="submit">Guardar</button>
            </div>
        </form>
    </div>
@endsection

@push('page-scripts')
    <script type="module" src="{{ asset('js/categories.js') }}"></script>
@endpush
