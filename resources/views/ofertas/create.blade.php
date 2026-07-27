@extends('welcome')

@section('content')

<h1>formulario ofertaS</h1>

<form action="{{ route('ofertas.store') }}" method="POST">
    @csrf
    @method('POST')

    <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" class="form-control" id="nombre" name="nombre" required>
    </div>

    <div class="form-group">
        <label for="descuento">Descuento (%)</label>
        <input type="number" class="form-control" id="descuento" name="descuento" min="0" max="100" required>
    </div>

    <div class="form-group">
        <label for="fecha_inicio">Fecha de Inicio</label>
        <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
    </div>

    <div class="form-group">
        <label for="fecha_fin">Fecha de Fin</label>
        <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
    </div>

    <button type="submit" class="btn btn-primary">Crear Oferta</button>
</form>

@endsection