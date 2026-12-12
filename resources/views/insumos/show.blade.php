
@extends('adminlte::page')

@section('title', 'Detalle del insumo')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-box-open mr-2"></i>
                Detalle del insumo
            </h1>
            <p class="marisol-subtitulo mb-0">
                Consulta la información registrada del insumo.
            </p>
        </div>

        <a href="{{ route('insumos.index') }}" class="btn btn-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle mr-2"></i>
                Información del insumo
            </h3>

            <div class="card-tools">
                @if($insumo->activo)
                    <span class="marisol-estado marisol-estado-activo">Activo</span>
                @else
                    <span class="marisol-estado marisol-estado-inactivo">Inactivo</span>
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <small class="text-muted">Nombre del insumo</small>
                            <h5 class="mb-0 font-weight-bold">{{ $insumo->nombre }}</h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-tags"></i>
                        </div>
                        <div>
                            <small class="text-muted">Categoría</small>
                            <h5 class="mb-0">
                                {{ $insumo->categoria?->nombre ?? 'Sin categoría' }}
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-ruler"></i>
                        </div>
                        <div>
                            <small class="text-muted">Unidad de medida</small>
                            <h5 class="mb-0">
                                @if($insumo->unidadMedida)
                                    {{ $insumo->unidadMedida->nombre }}
                                    ({{ $insumo->unidadMedida->abreviatura }})
                                @else
                                    Sin unidad
                                @endif
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-coins"></i>
                        </div>
                        <div>
                            <small class="text-muted">Costo unitario</small>
                            <h5 class="mb-0 font-weight-bold">
                                S/ {{ number_format((float) $insumo->costo_unitario, 4) }}
                            </h5>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="marisol-observaciones">
                        <small class="text-muted d-block mb-2">
                            <i class="fas fa-align-left mr-1"></i>
                            Descripción
                        </small>

                        {{ $insumo->descripcion ?: 'No se registró una descripción.' }}
                    </div>
                </div>

                <div class="col-12 mt-3">
                    <small class="text-muted">
                        Registrado: {{ $insumo->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </small>
                    <br>
                    <small class="text-muted">
                        Última actualización: {{ $insumo->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </small>
                </div>
            </div>
        </div>

        <div class="card-footer text-right">
            <a href="{{ route('insumos.edit', $insumo) }}" class="btn btn-warning">
                <i class="fas fa-edit mr-1"></i>
                Editar insumo
            </a>

            <a href="{{ route('insumos.index') }}" class="btn btn-secondary">
                Volver al listado
            </a>
        </div>
    </div>
@stop
