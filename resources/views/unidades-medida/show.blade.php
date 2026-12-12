@extends('adminlte::page')

@section('title', 'Detalle de la unidad')

@section('content_header')
    <div class="marisol-encabezado d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info mb-1">
                <i class="fas fa-eye mr-2"></i>
                Detalle de la unidad
            </h1>

            <p class="marisol-subtitulo mb-0">
                Información general de {{ $unidad->nombre }}.
            </p>
        </div>

        <a
            href="{{ route('unidades-medida.index') }}"
            class="btn btn-secondary mt-2 mt-md-0"
        >
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-info">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title">
                <i class="fas fa-balance-scale mr-2"></i>
                {{ $unidad->nombre }}
            </h3>

            @if($unidad->activo)
                <span class="marisol-estado marisol-estado-activo">
                    <i class="fas fa-check-circle mr-1"></i>
                    Activo
                </span>
            @else
                <span class="marisol-estado marisol-estado-inactivo">
                    <i class="fas fa-ban mr-1"></i>
                    Inactivo
                </span>
            @endif
        </div>

        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-balance-scale"></i>
                        </div>

                        <div>
                            <small>Nombre de la unidad</small>
                            <strong>{{ $unidad->nombre }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-font"></i>
                        </div>

                        <div>
                            <small>Abreviatura</small>
                            <strong>{{ $unidad->abreviatura }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-layer-group"></i>
                        </div>

                        <div>
                            <small>Tipo de unidad</small>
                            <strong>{{ ucfirst($unidad->tipo) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-link"></i>
                        </div>

                        <div>
                            <small>Unidad base</small>
                            <strong>
                                @if($unidad->unidadBase)
                                    {{ $unidad->unidadBase->nombre }}
                                    ({{ $unidad->unidadBase->abreviatura }})
                                @else
                                    Unidad base
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-calculator"></i>
                        </div>

                        <div>
                            <small>Factor de conversión</small>
                            <strong>
                                {{ rtrim(rtrim(number_format((float) $unidad->factor_conversion, 6, '.', ''), '0'), '.') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-exchange-alt"></i>
                        </div>

                        <div>
                            <small>Equivalencia</small>
                            <strong>
                                @if($unidad->unidadBase)
                                    1 {{ $unidad->abreviatura }} =
                                    {{ rtrim(rtrim(number_format((float) $unidad->factor_conversion, 6, '.', ''), '0'), '.') }}
                                    {{ $unidad->unidadBase->abreviatura }}
                                @else
                                    Unidad principal
                                @endif
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            @if($unidad->derivadas()->exists())
                <div class="alert alert-info mt-3 mb-0">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle mr-2 mt-1"></i>

                        <div>
                            <strong>Unidades derivadas</strong>

                            <p class="mb-0 mt-1">
                                Esta unidad es utilizada como base por
                                {{ $unidad->derivadas()->count() }}
                                unidad(es) derivada(s). No se puede eliminar
                                mientras existan esas relaciones.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

        </div>

        <div class="card-footer">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div class="marisol-auditoria">
                    <div class="marisol-auditoria-item">
                        <i class="far fa-calendar-plus"></i>
                        <span>
                            <span class="marisol-auditoria-label">Creado el</span>
                            <span class="marisol-auditoria-valor">
                                {{ $unidad->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                            </span>
                        </span>
                    </div>

                    <div class="marisol-auditoria-item">
                        <i class="far fa-clock"></i>
                        <span>
                            <span class="marisol-auditoria-label">Última modificación</span>
                            <span class="marisol-auditoria-valor">
                                {{ $unidad->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                            </span>
                        </span>
                    </div>
                </div>

                <a
                    href="{{ route('unidades-medida.edit', $unidad) }}"
                    class="btn btn-warning mt-2 mt-md-0"
                >
                    <i class="fas fa-edit mr-1"></i>
                    Editar unidad
                </a>
            </div>
        </div>

    </div>
@stop