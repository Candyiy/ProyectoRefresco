@extends('welcome')

@section('content')
<h2>lista de productosAAAAAASSSSSSSSSSSSSSSSSSSSSSSSSSS</h2>

<div class="container">
    <h2>Productos</h2>

    <a href="{{ route('productos.create') }}" class="btn btn-primary mb-3">
        Nuevo Producto
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th width="220">Acciones</th>
            </tr>
        </thead>

        <tbody>
        @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->id }}</td>
                <td>{{ $producto->nombre }}</td>
                <td>Bs {{ number_format($producto->precio,2) }}</td>
                <td>{{ $producto->stock }}</td>

                <td>
                    <a href="{{ route('productos.show',$producto) }}" class="btn btn-info btn-sm">
                        Ver
                    </a>

                    <a href="{{ route('productos.edit',$producto) }}" class="btn btn-warning btn-sm">
                        Editar
                    </a>

                    <form action="{{ route('productos.destroy',$producto) }}"
                          method="POST"
                          style="display:inline">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Eliminar producto?')">
                            Eliminar
                        </button>

                    </form>

                </td>

            </tr>
        @endforeach
        </tbody>

    </table>

</div>

@endsection