
@extends('adminlte::page')

@section('title', 'Nuevo insumo')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-success mb-1">
                <i class="fas fa-box-open mr-2"></i>
                Registrar insumo
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra una materia prima o insumo para la producción.
            </p>
        </div>
    </div>
@stop

@section('content')
    @php
        $rutaFormulario = route('insumos.store');
        $metodoFormulario = 'POST';
    @endphp

    @include('insumos._form')
@stop
