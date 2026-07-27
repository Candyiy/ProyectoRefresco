@extends('welcome')

@section('content')

<h2>Detalle de Preventa</h2>

<div class="card">

    <div class="card-body">

        <p>
            <strong>Fecha:</strong>
            {{ $preventa->fecha }}
        </p>

        <p>
            <strong>Total:</strong>
            Bs {{ number_format($preventa->total,2) }}
        </p>

        <p>
            <strong>Estado:</strong>
            {{ $preventa->estado }}
        </p>

    </div>

</div>

<a href="{{ route('preventas.index') }}"
class="btn btn-secondary mt-3">
    Volver
</a>

@endsection