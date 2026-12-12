
@extends('adminlte::page')

@section('title', 'Detalle de categoría')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info mb-1">
                <i class="fas fa-eye mr-2"></i>
                Detalle de categoría
            </h1>

            <p class="marisol-subtitulo mb-0">
                Consulta la información de la categoría registrada.
            </p>
        </div>

        <div class="d-flex flex-wrap mt-2 mt-md-0">
            <a href="{{ route('categorias.edit', $categoria) }}"
               class="btn btn-warning mr-2">
                <i class="fas fa-edit mr-1"></i>
                Editar categoría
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
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="card marisol-card marisol-card-info w-100">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title">
                <i class="fas fa-tags mr-2"></i>
                {{ $categoria->nombre }}
            </h3>

            <span class="marisol-estado {{ $categoria->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                <i class="fas {{ $categoria->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                {{ $categoria->activo ? 'Activo' : 'Desactivado' }}
            </span>
        </div>

        <div class="card-body">
            <h6 class="text-uppercase text-muted font-weight-bold mb-3">
                Información ingresada
            </h6>

            <div class="row">
                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-tag"></i>
                        </div>
                        <div>
                            <small>Nombre de categoría</small>
                            <strong>{{ $categoria->nombre }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div>
                            <small>Tipo de categoría</small>
                            <strong>
                                {{ $categoria->tipo === 'producto' ? 'Producto' : 'Insumo' }}
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="marisol-observaciones mt-3">
                <div class="marisol-detalle-icono">
                    <i class="fas fa-align-left"></i>
                </div>
                <div>
                    <small>Descripción</small>
                    <strong>
                        {{ $categoria->descripcion ?: 'No se ha registrado una descripción.' }}
                    </strong>
                </div>
            </div>

            <hr class="my-4">

            <h6 class="text-uppercase text-muted font-weight-bold mb-3">
                Registros relacionados
            </h6>

            <div class="row">
                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div>
                            <small>Productos asociados</small>
                            <strong>{{ $categoria->productos_count }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <div>
                            <small>Insumos asociados</small>
                            <strong>{{ $categoria->insumos_count }}</strong>
                        </div>
                    </div>
                </div>
            </div>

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
    </div>
@stop
