@extends('welcome')

@section('content')

<h2>Editar Preventa</h2>

<form action="{{ route('preventas.update',$preventa) }}" method="POST">

    @csrf
    @method('PUT')

    @include('preventas.form')

    <button class="btn btn-warning">
        Actualizar
    </button>

</form>

@endsection