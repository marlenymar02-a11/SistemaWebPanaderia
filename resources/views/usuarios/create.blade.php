
@extends('adminlte::page')

@section('title', 'Registrar usuario')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-success mb-1">
                <i class="fas fa-user-plus mr-2"></i>
                Registrar usuario
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra una nueva cuenta y asigna sus permisos de acceso.
            </p>
        </div>
    </div>
@stop

@section('content')

    <div class="card marisol-card marisol-card-success">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-plus mr-2"></i>
                Datos del nuevo usuario
            </h3>
        </div>

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="card-body">
                @include('usuarios._form')
            </div>

            <div class="card-footer d-flex flex-wrap justify-content-between">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Volver al listado
                </a>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save mr-1"></i>
                    Registrar usuario
                </button>
            </div>
        </form>

    </div>
@stop
