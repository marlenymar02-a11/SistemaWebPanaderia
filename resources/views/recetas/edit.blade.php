@extends('adminlte::page')

@section('title', 'Editar receta')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning">
                <i class="fas fa-edit mr-2"></i>
                Editar receta
            </h1>
            <p class="marisol-subtitulo mb-0">
                Modifica los datos, ingredientes y procedimiento de la receta.
            </p>
        </div>

        <a href="{{ route('recetas.show', $receta) }}" class="btn btn-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver al detalle
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('recetas.update', $receta) }}" method="POST">
        @csrf
        @method('PUT')
        @include('recetas.form')
    </form>
@stop