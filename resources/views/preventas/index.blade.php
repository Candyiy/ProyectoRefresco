@extends('welcome')

@section('content')

<h2>Lista de Preventas</h2>

<a href="{{ route('preventas.create') }}" class="btn btn-primary mb-3">
    Nueva Preventa
</a>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    @foreach($preventas as $preventa)

        <tr>

            <td>{{ $preventa->id }}</td>

            <td>{{ $preventa->fecha }}</td>

            <td>Bs {{ number_format($preventa->total,2) }}</td>

            <td>{{ $preventa->estado }}</td>

            <td>

                <a href="{{ route('preventas.show',$preventa) }}"
                    class="btn btn-info btn-sm">
                    Ver
                </a>

                <a href="{{ route('preventas.edit',$preventa) }}"
                    class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('preventas.destroy',$preventa) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Eliminar
                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@endsection