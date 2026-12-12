@extends('adminlte::page')

@section('title', 'Nueva receta')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-success">
                <i class="fas fa-book-medical mr-2"></i>
                Nueva receta
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra la fórmula y el procedimiento de elaboración de un producto.
            </p>
        </div>

        <a href="{{ route('recetas.index') }}" class="btn btn-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver a recetas
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('recetas.store') }}" method="POST">
        @csrf
        @include('recetas.form')
    </form>
@stop