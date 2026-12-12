@extends('adminlte::page')

@section('title', 'Ficha técnica de receta')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info">
                <i class="fas fa-book-open mr-2"></i>
                Ficha técnica de receta
            </h1>
            <p class="marisol-subtitulo mb-0">
                Consulta la fórmula, los ingredientes y el procedimiento de elaboración.
            </p>
        </div>

        <div class="mt-2 mt-md-0">
            <a href="{{ route('recetas.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Volver
            </a>

            @can('produccion.registrar')
                <a href="{{ route('recetas.edit', $receta) }}" class="btn btn-warning">
                    <i class="fas fa-edit mr-1"></i>
                    Editar receta
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')

    @php
        $formatearNumero = fn ($numero) => rtrim(
            rtrim(number_format((float) $numero, 4, '.', ''), '0'),
            '.'
        );

        $rendimiento = $formatearNumero($receta->rendimiento);
        $unidadProducto = $receta->producto->unidadMedida->abreviatura ?? 'unid.';

        $pasosPreparacion = collect(
            preg_split('/\r\n|\r|\n/', trim($receta->preparacion ?? ''))
        )->filter(fn ($paso) => trim($paso) !== '')->values();

        $cantidadIngredientes = $receta->detalles->count();
        $hayInsumosInactivos = $receta->detalles->contains(
            fn ($detalle) => !$detalle->insumo->activo
        );
    @endphp

    {{-- IDENTIFICACIÓN DE LA RECETA --}}
    <div class="card marisol-card marisol-card-info mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start flex-wrap">

                <div class="mb-3 mb-md-0">
                    <span class="text-muted text-uppercase small font-weight-bold">
                        Receta de producción
                    </span>

                    <h2 class="font-weight-bold mt-2 mb-2">
                        {{ $receta->nombre }}
                    </h2>

                    <p class="text-muted mb-0">
                        {{ $receta->descripcion ?: 'Esta receta no tiene una descripción adicional.' }}
                    </p>
                </div>

                <div>
                    <span class="marisol-estado {{ $receta->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                        <i class="fas {{ $receta->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                        {{ $receta->activo ? 'Activa' : 'Inactiva' }}
                    </span>
                </div>

            </div>

            <hr>

            {{-- RESUMEN --}}
            <div class="row">

                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="marisol-detalle-item border-0">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-bread-slice"></i>
                        </div>
                        <div>
                            <small>Producto elaborado</small>
                            <strong>{{ $receta->producto->nombre }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3 mb-md-0">
                    <div class="marisol-detalle-item border-0">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <div>
                            <small>Rendimiento</small>
                            <strong>{{ $rendimiento }} {{ $unidadProducto }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="marisol-detalle-item border-0">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-list-ul"></i>
                        </div>
                        <div>
                            <small>Ingredientes</small>
                            <strong>{{ $cantidadIngredientes }} registrados</strong>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- INGREDIENTES --}}
    <div class="card marisol-card marisol-card-primary mb-4">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h3 class="card-title">
                    <i class="fas fa-flask mr-2"></i>
                    Fórmula de ingredientes
                </h3>
                <small class="text-muted d-block mt-1">
                    Cantidades requeridas para el rendimiento indicado de la receta.
                </small>
            </div>

            <span class="marisol-badge-principal mt-2 mt-md-0">
                {{ $cantidadIngredientes }} insumos
            </span>
        </div>

        <div class="card-body p-0">

            @if($receta->detalles->isNotEmpty())

                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 marisol-tabla">

                        <thead>
                            <tr>
                                <th class="text-center">N.º</th>
                                <th>Ingrediente / insumo</th>
                                <th>Unidad de medida</th>
                                <th class="text-right">Cantidad requerida</th>
                                <th class="text-center">Estado</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($receta->detalles as $detalle)
                                <tr>
                                    <td class="text-center text-muted">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        <strong>{{ $detalle->insumo->nombre }}</strong>
                                    </td>

                                    <td>
                                        {{ $detalle->insumo->unidadMedida->abreviatura ?? 'Sin unidad' }}
                                    </td>

                                    <td class="text-right font-weight-bold">
                                        {{ $formatearNumero($detalle->cantidad) }}
                                    </td>

                                    <td class="text-center">
                                        <span class="marisol-estado {{ $detalle->insumo->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                                            <i class="fas {{ $detalle->insumo->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                                            {{ $detalle->insumo->activo ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else
                <div class="marisol-vacio text-center py-5">
                    <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                    <h5>Sin ingredientes registrados</h5>
                    <p class="mb-0">Esta receta todavía no tiene insumos asociados.</p>
                </div>
            @endif

        </div>
    </div>

    {{-- ALERTA DE INSUMOS INACTIVOS --}}
    @if($hayInsumosInactivos)
        <div class="alert alert-warning mb-4">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Atención:</strong>
            Esta receta contiene insumos inactivos. Revisa su disponibilidad antes de registrar una nueva producción.
        </div>
    @endif

    {{-- PREPARACIÓN --}}
    <div class="card marisol-card marisol-card-info">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clipboard-list mr-2"></i>
                Procedimiento de elaboración
            </h3>
        </div>

        <div class="card-body">

            @if($pasosPreparacion->isNotEmpty())

                <ol class="pl-3 mb-0">
                    @foreach($pasosPreparacion as $paso)
                        <li class="mb-3 pl-2">
                            <div class="font-weight-bold">
                                Paso {{ $loop->iteration }}
                            </div>
                            <div class="text-muted mt-1">
                                {{ trim($paso) }}
                            </div>
                        </li>
                    @endforeach
                </ol>

            @else

                <div class="text-center py-4">
                    <i class="fas fa-clipboard fa-2x text-muted mb-3"></i>
                    <p class="text-muted mb-0">
                        No se han registrado instrucciones de preparación.
                    </p>
                </div>

            @endif

        </div>
    </div>

@stop