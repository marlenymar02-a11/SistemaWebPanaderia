
@extends('adminlte::page')

@section('title', 'Editar categoría')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning mb-1">
                <i class="fas fa-edit mr-2"></i>
                Editar categoría
            </h1>

            <p class="marisol-subtitulo mb-0">
                Modifica la información de la categoría.
            </p>
        </div>

        <div class="d-flex flex-wrap mt-2 mt-md-0">
            <a href="{{ route('categorias.show', $categoria) }}"
               class="btn btn-info mr-2">
                <i class="fas fa-eye mr-1"></i>
                Ver
            </a>

            <a href="{{ route('categorias.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card marisol-card marisol-card-warning w-100">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-pen mr-2"></i>
                Datos que puedes modificar
            </h3>
        </div>

        <form action="{{ route('categorias.update', $categoria) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                @include('categorias._form')

                <hr class="my-4">

                <h6 class="text-uppercase text-muted font-weight-bold mb-3">
                    Datos generados por el sistema
                </h6>

                <div class="row">
                    <div class="col-md-6">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div>
                                <small>Fecha de registro</small>
                                <strong>
                                    {{ $categoria->created_at?->format('d/m/Y H:i') ?? '—' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <small>Última actualización</small>
                                <strong>
                                    {{ $categoria->updated_at?->format('d/m/Y H:i') ?? '—' }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i>
                    Actualizar categoría
                </button>
            </div>
        </form>
    </div>
@stop
