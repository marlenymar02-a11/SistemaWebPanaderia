@extends('adminlte::page')

@section('title', 'Nueva unidad de medida')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-plus-circle mr-2 unidad-icono-create"></i>
                Nueva unidad de medida
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra una unidad para utilizarla en el sistema.
            </p>
        </div>

        <a href="{{ route('unidades-medida.index') }}"
           class="btn btn-secondary shadow-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card card-outline shadow-sm tarjeta-formulario-unidad">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-balance-scale mr-2 text-muted"></i>
                Datos de la unidad
            </h3>
        </div>

        <div class="card-body">
            <form action="{{ route('unidades-medida.store') }}" method="POST">
                @csrf
                @include('unidades-medida.form', [
                    'textoBoton' => 'Guardar unidad'
                ])
            </form>
        </div>
    </div>
@stop

@section('css')
<style>
    .unidad-icono-create {
        color: #198754;
    }

    .tarjeta-formulario-unidad {
        border-top: 3px solid #198754 !important;
        border-radius: .5rem;
        overflow: hidden;
    }

    .tarjeta-formulario-unidad .card-header {
        background: #FFFFFF;
    }

    .tarjeta-formulario-unidad .input-group-text {
        background: #F7F2EA;
        border-color: #ded6ce;
        color: #82766E;
    }

    .tarjeta-formulario-unidad .form-control {
        border-color: #ded6ce;
    }

    .tarjeta-formulario-unidad .form-control:focus {
        border-color: #D99A45;
        box-shadow: 0 0 0 .2rem rgba(217, 154, 69, .15);
    }
</style>
@stop