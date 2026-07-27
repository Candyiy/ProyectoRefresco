@extends('welcome')

@section('content')
<h2>editar oferta</h2>

<form action="{{ route('ofertas.update', $oferta) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text"
               class="form-control"
               id="nombre"
               name="nombre"
               value="{{ old('nombre', $oferta->nombre) }}"
               required>
    </div>

    <div class="form-group">
        <label for="descuento">Descuento (%)</label>
        <input type="number"
               class="form-control"
               id="descuento"
               name="descuento"
               min="0"
               max="100"
               value="{{ old('descuento', $oferta->descuento) }}"
               required>
    </div>

    <div class="form-group">
        <label for="fecha_inicio">Fecha de Inicio</label>
        <input type="date"
               class="form-control"
               id="fecha_inicio"
               name="fecha_inicio"
               value="{{ old('fecha_inicio', $oferta->fecha_inicio) }}"
               required>
    </div>

    <div class="form-group">
        <label for="fecha_fin">Fecha de Fin</label>
        <input type="date"
               class="form-control"
               id="fecha_fin"
               name="fecha_fin"
               value="{{ old('fecha_fin', $oferta->fecha_fin) }}"
               required>
    </div>

    <button class="btn btn-warning">
        Actualizar
    </button>
</form>


@endsection