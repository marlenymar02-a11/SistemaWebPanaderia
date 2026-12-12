
@extends('adminlte::page')

@section('title', 'Nuevo producto')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h1 class="marisol-titulo marisol-titulo-success">
            <i class="fas fa-box-open mr-2"></i>Registrar producto
        </h1>
        <p class="marisol-subtitulo mb-0">
            Registra un nuevo producto y configura su presentación y precio de venta.
        </p>
    </div>

    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
        <i class="fas fa-arrow-left mr-1"></i> Volver a productos
    </a>
</div>
@stop

@section('content')
<form method="POST"
      action="{{ route('productos.store') }}"
      enctype="multipart/form-data"
      class="marisol-formulario">
    @csrf
    @include('productos.form')
</form>
@stop
