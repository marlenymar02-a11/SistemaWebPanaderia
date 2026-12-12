@extends('adminlte::page')

@section('title', 'Nuevo proveedor')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-plus-circle mr-2 proveedor-icono-create"></i>
                Nuevo proveedor
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra los datos de una empresa o persona proveedora.
            </p>
        </div>

        <a href="{{ route('proveedores.index') }}"
           class="btn btn-secondary shadow-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-success shadow-sm w-100">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-building text-success mr-2"></i>
                Información del proveedor
            </h3>
        </div>

        <form action="{{ route('proveedores.store') }}" method="POST">
            @csrf

            <div class="card-body">
                @include('proveedores.form', [
                    'textoBoton' => 'Guardar proveedor'
                ])
            </div>
        </form>
    </div>
@stop

@section('css')
<style>
    .proveedor-icono-create {
        color: #198754;
    }
</style>
@stop