@extends('adminlte::page')

@section('title', 'Editar proveedor')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-edit mr-2 proveedor-icono-edit"></i>
                Editar proveedor
            </h1>
            <p class="marisol-subtitulo mb-0">
                Actualiza la información de {{ $proveedor->razon_social }}.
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
    <div class="card card-outline shadow-sm w-100 tarjeta-editar-proveedor">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit mr-2 proveedor-icono-edit"></i>
                Actualizar información del proveedor
            </h3>
        </div>

        <form action="{{ route('proveedores.update', $proveedor) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                @include('proveedores.form', [
                    'textoBoton' => 'Actualizar proveedor'
                ])
            </div>
        </form>
    </div>
@stop

@section('css')
<style>
    .proveedor-icono-edit {
        color: #D99A45;
    }

    .tarjeta-editar-proveedor {
        border-top: 3px solid #D99A45 !important;
    }
</style>
@stop