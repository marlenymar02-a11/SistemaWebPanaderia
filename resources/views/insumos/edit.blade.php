
@extends('adminlte::page')

@section('title', 'Editar insumo')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning mb-1">
                <i class="fas fa-edit mr-2"></i>
                Editar insumo
            </h1>
            <p class="marisol-subtitulo mb-0">
                Actualiza la información del insumo seleccionado.
            </p>
        </div>
    </div>
@stop

@section('content')
    @php
        $rutaFormulario = route('insumos.update', $insumo);
        $metodoFormulario = 'PUT';
    @endphp

    @include('insumos._form')
@stop
