@extends('adminlte::page')

@section('title', 'Detalle de producción')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info mb-1">
                <i class="fas fa-clipboard-list mr-2"></i>
                Detalle de producción
            </h1>
            <p class="marisol-subtitulo mb-0">
                Consulta la elaboración, los insumos utilizados y los movimientos de inventario.
            </p>
        </div>

        <div class="d-flex align-items-center flex-wrap mt-2 mt-md-0">
            @if($produccion->estado === 'pendiente')
                @can('produccion.registrar')
                    <a href="{{ route('producciones.edit', $produccion) }}"
                       class="btn btn-warning mr-2 mb-1">
                        <i class="fas fa-edit mr-1"></i>
                        Editar producción
                    </a>
                @endcan
            @endif

            <a href="{{ route('producciones.index') }}" class="btn btn-secondary mb-1">
                <i class="fas fa-arrow-left mr-1"></i>
                Volver
            </a>
        </div>
    </div>
@stop

@section('content')
    @php
        $unidadProducto = $produccion->producto->unidadMedida->abreviatura ?? 'unid.';
    @endphp

    <div class="card marisol-card marisol-card-info w-100">
        <div class="card-header">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <h5 class="font-weight-bold mb-1">
                        <i class="fas fa-industry mr-2"></i>
                        Producción {{ $produccion->codigo }}
                    </h5>
                    <small class="text-muted">
                        <i class="far fa-calendar-alt mr-1"></i>
                        Registrada el {{ $produccion->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>

                <div class="mt-2 mt-md-0">
                    @if($produccion->estado === 'pendiente')
                        <span class="marisol-estado badge-warning">
                            <i class="fas fa-clock mr-1"></i>
                            Pendiente
                        </span>
                    @else
                        <span class="marisol-estado badge-success">
                            <i class="fas fa-check-circle mr-1"></i>
                            Finalizada
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-body">

            @if($produccion->estado === 'pendiente')
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle mr-1"></i>
                    <strong>Producción pendiente.</strong>
                    Los inventarios todavía no han sido modificados.
                    Los insumos se descontarán y la cantidad realmente elaborada
                    ingresará al inventario cuando finalices la producción.
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-1"></i>
                    <strong>Producción finalizada.</strong>
                    Los insumos fueron descontados y la cantidad total elaborada
                    fue ingresada al inventario de productos.
                </div>
            @endif

            <h5 class="font-weight-bold mb-3">
                <i class="fas fa-info-circle text-info mr-2"></i>
                Información de la producción
            </h5>

            <div class="row">
                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="marisol-detalle-item h-100">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-bread-slice"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Producto</small>
                            <strong>{{ $produccion->producto->nombre ?? 'Producto no disponible' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="marisol-detalle-item h-100">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Receta</small>
                            <strong>{{ $produccion->receta->nombre ?? 'Receta no disponible' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="marisol-detalle-item h-100">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Cantidad programada</small>
                            <strong>
                                {{ number_format((float) $produccion->cantidad_producir, 4) }}
                                {{ $unidadProducto }}
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-3">
                    <div class="marisol-detalle-item h-100">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Responsable</small>
                            <strong>{{ $produccion->usuario->name ?? 'Usuario eliminado' }}</strong>
                        </div>
                    </div>
                </div>

                @if($produccion->fecha_produccion)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="marisol-detalle-item h-100">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Fecha de finalización</small>
                                <strong>{{ $produccion->fecha_produccion->format('d/m/Y H:i') }}</strong>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            @if($produccion->observaciones)
                <div class="mt-2">
                    <h6 class="font-weight-bold">
                        <i class="far fa-comment-alt text-info mr-1"></i>
                        Observaciones
                    </h6>
                    <div class="marisol-observaciones">
                        {{ $produccion->observaciones }}
                    </div>
                </div>
            @endif

            @if($produccion->estado === 'finalizada')
                <hr class="my-4">

                <h5 class="font-weight-bold mb-3">
                    <i class="fas fa-chart-bar text-success mr-2"></i>
                    Resultado de producción
                </h5>

                <div class="row">
                    <div class="col-md-6 col-lg-5 mb-3">
                        <div class="marisol-detalle-item h-100">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-industry"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block">Cantidad realmente elaborada</small>
                                <h4 class="font-weight-bold text-success mb-0">
                                    {{ number_format((float) $produccion->cantidad_elaborada, 4) }}
                                    {{ $unidadProducto }}
                                </h4>
                                <small class="text-muted">Cantidad ingresada al inventario</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <hr class="my-4">

            <h5 class="font-weight-bold mb-1">
                <i class="fas fa-list-ul text-info mr-2"></i>
                Insumos de la producción
            </h5>

            <p class="text-muted mb-3">
                Cantidades calculadas según la receta y estado del consumo de cada insumo.
            </p>

            <div class="table-responsive">
                <table class="table table-hover marisol-tabla">
                    <thead>
                        <tr>
                            <th>Insumo</th>
                            <th>Unidad</th>
                            <th class="text-right">Cantidad requerida</th>
                            <th class="text-right">Cantidad descontada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produccion->detalles as $detalle)
                            <tr>
                                <td>
                                    <strong>{{ $detalle->insumo->nombre ?? 'Insumo no disponible' }}</strong>
                                </td>
                                <td>{{ $detalle->unidad_medida }}</td>
                                <td class="text-right">
                                    {{ number_format((float) $detalle->cantidad_requerida, 4) }}
                                </td>
                                <td class="text-right">
                                    @if($detalle->cantidad_consumida !== null)
                                        <span class="font-weight-bold text-success">
                                            {{ number_format((float) $detalle->cantidad_consumida, 4) }}
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="fas fa-clock mr-1"></i>
                                            Aún no descontado
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    No hay insumos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($produccion->estado === 'finalizada')
                <hr class="my-4">

                <h5 class="font-weight-bold mb-1">
                    <i class="fas fa-exchange-alt text-info mr-2"></i>
                    Movimientos de inventario
                </h5>

                <p class="text-muted mb-3">
                    Entradas de productos terminados y salidas de insumos generadas al finalizar.
                </p>

                @if($produccion->movimientosInventario->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-hover marisol-tabla">
                            <thead>
                                <tr>
                                    <th>Artículo</th>
                                    <th>Movimiento</th>
                                    <th class="text-right">Cantidad</th>
                                    <th class="text-right">Stock anterior</th>
                                    <th class="text-right">Stock nuevo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produccion->movimientosInventario as $movimiento)
                                    <tr>
                                        <td>
                                            <strong>
                                                {{ $movimiento->insumo->nombre
                                                    ?? $movimiento->producto->nombre
                                                    ?? 'Artículo no disponible' }}
                                            </strong>
                                        </td>
                                        <td>
                                            @if($movimiento->tipo === 'entrada')
                                                <span class="badge badge-success">
                                                    <i class="fas fa-arrow-down mr-1"></i>
                                                    Entrada
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    <i class="fas fa-arrow-up mr-1"></i>
                                                    Salida
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold">
                                            {{ number_format((float) $movimiento->cantidad, 4) }}
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((float) $movimiento->stock_anterior, 4) }}
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((float) $movimiento->stock_nuevo, 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="marisol-vacio text-center py-4">
                        <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
                        No se encontraron movimientos de inventario.
                    </div>
                @endif
            @endif
        </div>

        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Volver al listado
            </a>
        </div>
    </div>
@stop