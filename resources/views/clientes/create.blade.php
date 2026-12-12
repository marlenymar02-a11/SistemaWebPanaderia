@extends('adminlte::page')

@section('title', 'Registrar cliente')

@section('content_header')
    <h1 class="marisol-titulo marisol-titulo-success mb-1">
        <i class="fas fa-user-plus mr-2"></i> Registrar cliente
    </h1>
    <p class="marisol-subtitulo">Crea una cuenta de cliente y registra sus datos de contacto.</p>
@stop

@section('content')
    <div class="card marisol-card marisol-card-success">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-id-card mr-2"></i> Datos del nuevo cliente</h3>
        </div>

        <form action="{{ route('clientes.store') }}" method="POST">
            @csrf
            <div class="card-body">
                @include('clientes._form')
            </div>
            <div class="card-footer d-flex justify-content-between flex-wrap">
                <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al listado
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i> Registrar cliente
                </button>
            </div>
        </form>
    </div>
@stop