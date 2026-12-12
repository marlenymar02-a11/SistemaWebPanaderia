@extends('adminlte::page')

@section('title', 'Detalle de la unidad')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-eye mr-2 unidad-icono-show"></i>
                Detalle de la unidad
            </h1>
            <p class="marisol-subtitulo mb-0">
                Información general de {{ $unidad->nombre }}.
            </p>
        </div>

        <a href="{{ route('unidades-medida.index') }}"
           class="btn btn-secondary shadow-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')

    <div class="card card-outline card-info shadow-sm tarjeta-show-unidad">

        <div class="card-header py-2">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-balance-scale mr-2 unidad-icono-dato"></i>
                {{ $unidad->nombre }}
            </h3>

            <div class="card-tools">
                @if($unidad->activo)
                    <span class="badge badge-success">Activo</span>
                @else
                    <span class="badge badge-secondary">Inactivo</span>
                @endif
            </div>
        </div>

        <div class="card-body py-3">

            <div class="row">

                <div class="col-md-6">
                    <div class="unidad-detalle-item">
                        <i class="fas fa-balance-scale unidad-detalle-icono"></i>
                        <div>
                            <small>Nombre de la unidad</small>
                            <strong>{{ $unidad->nombre }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="unidad-detalle-item">
                        <i class="fas fa-font unidad-detalle-icono"></i>
                        <div>
                            <small>Abreviatura</small>
                            <strong>{{ $unidad->abreviatura }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="unidad-detalle-item">
                        <i class="fas fa-layer-group unidad-detalle-icono"></i>
                        <div>
                            <small>Tipo de unidad</small>
                            <strong>{{ ucfirst($unidad->tipo) }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="unidad-detalle-item">
                        <i class="fas fa-link unidad-detalle-icono"></i>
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
                    <div class="unidad-detalle-item">
                        <i class="fas fa-calculator unidad-detalle-icono"></i>
                        <div>
                            <small>Factor de conversión</small>
                            <strong>
                                {{ rtrim(rtrim(number_format((float) $unidad->factor_conversion, 6, '.', ''), '0'), '.') }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="unidad-detalle-item">
                        <i class="fas fa-exchange-alt unidad-detalle-icono"></i>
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
                <div class="unidad-observaciones">
                    <i class="fas fa-info-circle unidad-detalle-icono"></i>
                    <div>
                        <small>Unidades derivadas</small>
                        <p class="mb-0">
                            Esta unidad es utilizada como base por
                            {{ $unidad->derivadas()->count() }}
                            unidad(es) derivada(s). No se puede eliminar mientras existan esas relaciones.
                        </p>
                    </div>
                </div>
            @endif

        </div>

        <div class="card-footer bg-white py-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="far fa-calendar-alt mr-1"></i>
                    Registrado: {{ $unidad->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    <span class="mx-2">|</span>
                    Actualizado: {{ $unidad->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                </small>

                <a href="{{ route('unidades-medida.edit', $unidad) }}"
                   class="btn btn-warning btn-sm mt-2 mt-md-0">
                    <i class="fas fa-edit mr-1"></i>
                    Editar unidad
                </a>
            </div>
        </div>

    </div>

@stop

@section('css')
<style>
    .unidad-icono-show {
        color: #17A2B8;
    }

    .tarjeta-show-unidad {
        border-top: 3px solid #17A2B8 !important;
    }

    .unidad-icono-dato,
    .unidad-detalle-icono {
        color: #82766E !important;
    }

    .unidad-detalle-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 10px 12px;
        margin-bottom: 8px;
        border: 1px solid #E9E1D8;
        border-radius: 7px;
        background: #FFFFFF;
        min-height: 62px;
    }

    .unidad-detalle-icono {
        width: 34px;
        height: 34px;
        min-width: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #F0EEEC;
        border-radius: 7px;
        font-size: 14px;
    }

    .unidad-detalle-item small,
    .unidad-observaciones small {
        display: block;
        color: #82766E;
        font-size: 12px;
        margin-bottom: 2px;
    }

    .unidad-detalle-item strong {
        display: block;
        color: #40352F;
        font-size: 13px;
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .unidad-observaciones {
        display: flex;
        align-items: flex-start;
        gap: 13px;
        padding: 12px;
        margin-top: 5px;
        border: 1px solid #E9E1D8;
        border-radius: 7px;
    }

    .unidad-observaciones p {
        color: #40352F;
        font-size: 13px;
    }

    @media (max-width: 576px) {
        .unidad-detalle-item {
            margin-bottom: 7px;
        }
    }
</style>
@stop