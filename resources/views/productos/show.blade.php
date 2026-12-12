
@extends('adminlte::page')

@section('title', 'Detalle del producto')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h1 class="marisol-titulo marisol-titulo-info">
            <i class="fas fa-box-open mr-2"></i>Detalle del producto
        </h1>
        <p class="marisol-subtitulo mb-0">
            Consulta la información, fotografía, presentación y precios del producto.
        </p>
    </div>

    <div class="mt-2 mt-md-0">
        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i>Volver
        </a>

        <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">
            <i class="fas fa-edit mr-1"></i>Editar producto
        </a>
    </div>
</div>
@stop

@section('content')

<div class="row">

    {{-- FOTOGRAFÍA --}}
    <div class="col-lg-4 mb-3">
        <div class="card marisol-card marisol-card-info">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-image mr-2"></i>Fotografía del producto
                </h3>
            </div>

            <div class="card-body text-center">
                @if($producto->imagen)
                    <img
                        src="{{ asset($producto->imagen) }}"
                        alt="Imagen de {{ $producto->nombre }}"
                        class="img-fluid rounded"
                        style="width:100%;max-height:300px;object-fit:contain;"
                    >
                @else
                    <div class="marisol-vacio d-flex flex-column align-items-center justify-content-center"
                         style="min-height:230px;">
                        <i class="fas fa-image fa-3x mb-3"></i>
                        <span>Este producto todavía no tiene fotografía.</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMACIÓN GENERAL --}}
    <div class="col-lg-8 mb-3">
        <div class="card marisol-card marisol-card-info">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i>Información general
                </h3>

                <span class="marisol-estado {{ $producto->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                    <i class="fas {{ $producto->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                    {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                </span>
            </div>

            <div class="card-body">

                <div class="marisol-detalle-item">
                    <div class="marisol-detalle-icono">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <div>
                        <small>Nombre del producto</small>
                        <strong>{{ $producto->nombre }}</strong>
                    </div>
                </div>

                <div class="marisol-detalle-item">
                    <div class="marisol-detalle-icono">
                        <i class="fas fa-folder"></i>
                    </div>
                    <div>
                        <small>Categoría</small>
                        <strong>{{ $producto->categoria->nombre ?? 'Sin categoría' }}</strong>
                    </div>
                </div>

                <div class="marisol-detalle-item">
                    <div class="marisol-detalle-icono">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <div>
                        <small>Unidad de medida</small>
                        <strong>
                            {{ $producto->unidadMedida->nombre ?? 'No especificada' }}
                            @if($producto->unidadMedida?->abreviatura)
                                ({{ $producto->unidadMedida->abreviatura }})
                            @endif
                        </strong>
                    </div>
                </div>

                <div class="marisol-observaciones">
                    <div class="marisol-detalle-icono">
                        <i class="fas fa-align-left"></i>
                    </div>
                    <div>
                        <small>Descripción</small>
                        @if($producto->descripcion)
                            <strong>{{ $producto->descripcion }}</strong>
                        @else
                            <span class="text-muted font-italic">
                                No se ha registrado una descripción para este producto.
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        {{-- PRESENTACIÓN Y PRECIOS --}}
        <div class="card marisol-card marisol-card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tags mr-2"></i>Presentación y precios
                </h3>
            </div>

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-shopping-basket"></i>
                            </div>
                            <div>
                                <small>Modalidad de venta</small>
                                <strong>
                                    @switch($producto->modalidad_venta ?? 'presentacion')
                                        @case('presentacion')
                                            Por presentación
                                            @break
                                        @case('unidad')
                                            Por unidad
                                            @break
                                        @case('importe')
                                            Por importe
                                            @break
                                        @case('ambos')
                                            Presentación o importe
                                            @break
                                        @default
                                            Por presentación
                                    @endswitch
                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-cubes"></i>
                            </div>
                            <div>
                                <small>Cantidad por presentación</small>
                                <strong>
                                    {{ rtrim(rtrim(number_format((float)$producto->cantidad_presentacion, 3, '.', ''), '0'), '.') }}
                                    {{ $producto->unidadMedida->abreviatura ?? '' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div>
                                <small>Precio de presentación</small>
                                <strong class="text-success">
                                    S/ {{ number_format((float)$producto->precio_presentacion, 2) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-calculator"></i>
                            </div>
                            <div>
                                <small>Precio por unidad</small>
                                <strong>
                                    S/ {{ number_format($producto->precio_por_unidad, 4) }}
                                </strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- INVENTARIO --}}
        <div class="marisol-observaciones">
            <div class="marisol-detalle-icono">
                <i class="fas fa-info-circle"></i>
            </div>
            <div>
                <small>Información de inventario</small>
                <span>
                    El inventario del producto se administra mediante los módulos de
                    inventario y producción. Esta vista es únicamente informativa.
                </span>
            </div>
        </div>

    </div>
</div>
@stop
