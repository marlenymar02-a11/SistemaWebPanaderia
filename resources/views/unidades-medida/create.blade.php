@extends('adminlte::page')

@section('title', 'Nueva unidad de medida')

@section('content_header')
    <div class="marisol-encabezado d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-success mb-1">
                <i class="fas fa-plus-circle mr-2"></i>
                Nueva unidad de medida
            </h1>

            <p class="marisol-subtitulo mb-0">
                Registra una unidad para utilizarla en el sistema.
            </p>
        </div>

        <a
            href="{{ route('unidades-medida.index') }}"
            class="btn btn-secondary mt-2 mt-md-0"
        >
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-success">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-balance-scale mr-2"></i>
                Datos de la unidad
            </h3>
        </div>

        <div class="card-body">
            <form action="{{ route('unidades-medida.store') }}" method="POST">
                @csrf

                @include('unidades-medida._form', [
                    'textoBoton' => 'Guardar unidad'
                ])
            </form>
        </div>

    </div>
@stop