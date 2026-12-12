@extends('adminlte::page')

@section('title', 'Editar cliente')

@section('content_header')
    <h1 class="marisol-titulo marisol-titulo-warning mb-1">
        <i class="fas fa-user-edit mr-2"></i> Editar cliente
    </h1>
    <p class="marisol-subtitulo">Actualiza los datos personales y de contacto del cliente.</p>
@stop

@section('content')
    <div class="card marisol-card marisol-card-warning">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-address-card mr-2"></i> Informacion del cliente</h3>
        </div>

        <form action="{{ route('clientes.update', $cliente) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('clientes._form')
            </div>
            <div class="card-footer d-flex justify-content-between flex-wrap">
                <a href="{{ route('clientes.show', $cliente) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al detalle
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Guardar cambios
                </button>
            </div>
        </form>
    </div>
@stop