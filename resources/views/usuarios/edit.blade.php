
@extends('adminlte::page')

@section('title', 'Editar usuario')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning mb-1">
                <i class="fas fa-user-edit mr-2"></i>
                Editar usuario
            </h1>
            <p class="marisol-subtitulo mb-0">
                Modifica los datos y permisos de la cuenta seleccionada.
            </p>
        </div>
    </div>
@stop

@section('content')

    <div class="card marisol-card marisol-card-warning">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-cog mr-2"></i>
                Modificar información del usuario
            </h3>
        </div>

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                @include('usuarios._form')
            </div>

            <div class="card-footer d-flex flex-wrap justify-content-between">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Volver al listado
                </a>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i>
                    Guardar cambios
                </button>
            </div>
        </form>

    </div>
@stop
