
@extends('adminlte::page')

@section('title', 'Editar producto')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h1 class="marisol-titulo marisol-titulo-warning">
            <i class="fas fa-edit mr-2"></i>Editar producto
        </h1>
        <p class="marisol-subtitulo mb-0">
            Actualiza la información y los datos comerciales del producto.
        </p>
    </div>

    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
        <i class="fas fa-arrow-left mr-1"></i> Volver a productos
    </a>
</div>
@stop

@section('content')
<form method="POST"
      action="{{ route('productos.update', $producto) }}"
      enctype="multipart/form-data"
      class="marisol-formulario">
    @csrf
    @method('PUT')
    @include('productos.form')
</form>
@stop
