@extends('welcome')

@section('content')
<h2>lista de ofertas</h2>

<a href="{{ route('ofertas.create') }}" class="btn btn-primary">Crear Oferta</a>

<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Descuento (%)</th>
            <th>Fecha de Inicio</th>
            <th>Fecha de Fin</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ofertas as $oferta)
            <tr>
                <td>{{ $oferta->nombre }}</td>
                <td>{{ $oferta->descripcion }}</td>
                <td>{{ $oferta->descuento }}</td>
                <td>{{ $oferta->fecha_inicio }}</td>
                <td>{{ $oferta->fecha_fin }}</td>
                <td>
                    <a href="{{ route('ofertas.edit', $oferta) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('ofertas.destroy', $oferta) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro de que deseas eliminar esta oferta?')">Eliminar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection