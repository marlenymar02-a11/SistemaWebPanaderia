@extends('adminlte::page')

@section('title', 'Editar unidad de medida')

@section('content_header')
    <div class="marisol-encabezado d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning mb-1">
                <i class="fas fa-edit mr-2"></i>
                Editar unidad de medida
            </h1>

            <p class="marisol-subtitulo mb-0">
                Modifica la información de {{ $unidad->nombre }}.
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
    <div class="card marisol-card marisol-card-warning">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-balance-scale mr-2"></i>
                Datos de la unidad
            </h3>
        </div>

        <div class="card-body">
            <form action="{{ route('unidades-medida.update', $unidad) }}" method="POST">
                @csrf
                @method('PUT')

                @include('unidades-medida._form', [
                    'unidad' => $unidad,
                    'textoBoton' => 'Actualizar unidad'
                ])
            </form>
        </div>

    </div>
@stop