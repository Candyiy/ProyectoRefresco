@extends('welcome')

@section('content')

<h2>Nueva Preventa</h2>

<form action="{{ route('preventas.store') }}" method="POST">

    @csrf

    @include('preventas.form')

    <button class="btn btn-success">
        Guardar
    </button>

</form>

@endsection