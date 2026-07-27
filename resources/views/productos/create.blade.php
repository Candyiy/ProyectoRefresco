@extends('welcome')

@section('content')
<div class="container">

    <h2>Nuevo Producto</h2>

    <form action="{{ route('productos.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label for="codigo" class="form-label">Código</label>
            <input type="text"
                   class="form-control"
                   id="codigo"
                   name="codigo"
                   value="{{ old('codigo') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text"
                   class="form-control"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="presentacion" class="form-label">Presentación</label>
            <input type="text"
                   class="form-control"
                   id="presentacion"
                   name="presentacion"
                   value="{{ old('presentacion') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="number"
                   class="form-control"
                   id="precio"
                   name="precio"
                   step="0.01"
                   min="0"
                   value="{{ old('precio') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">Stock</label>
            <input type="number"
                   class="form-control"
                   id="stock"
                   name="stock"
                   min="0"
                   value="{{ old('stock') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="estado" class="form-label">Estado</label>
            <select class="form-select" id="estado" name="estado">
                <option value="1" selected>Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Guardar
        </button>

        <a href="{{ route('productos.index') }}" class="btn btn-secondary">
            Cancelar
        </a>

    </form>

</div>
@endsection