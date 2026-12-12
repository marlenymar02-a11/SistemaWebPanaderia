@extends('adminlte::page')

@section('title', 'Detalle de producción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="font-weight-bold">Detalle de producción</h1>

        <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h4 class="font-weight-bold">{{ $produccion->codigo }}</h4>
                    <p class="text-muted mb-1">
                        Registrada el {{ $produccion->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                @if($produccion->estado === 'pendiente')
                    <span class="badge badge-warning p-2">Pendiente</span>
                @else
                    <span class="badge badge-success p-2">Finalizada</span>
                @endif
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1 text-muted">Producto elaborado</p>
                    <h5>{{ $produccion->producto->nombre }}</h5>
                </div>

                <div class="col-md-6">
                    <p class="mb-1 text-muted">Receta utilizada</p>
                    <h5>{{ $produccion->receta->nombre }}</h5>
                </div>

                <div class="col-md-6 mt-3">
                    <p class="mb-1 text-muted">Cantidad programada</p>
                    <h5>
                        {{ number_format((float) $produccion->cantidad_producir, 4) }}
                        {{ $produccion->producto->unidadMedida->abreviatura ?? 'unid.' }}
                    </h5>
                </div>

                <div class="col-md-6 mt-3">
                    <p class="mb-1 text-muted">Responsable</p>
                    <h5>{{ $produccion->usuario->name ?? 'Usuario eliminado' }}</h5>
                </div>

                @if($produccion->fecha_produccion)
                    <div class="col-md-6 mt-3">
                        <p class="mb-1 text-muted">Fecha de finalización</p>
                        <h5>{{ $produccion->fecha_produccion->format('d/m/Y H:i') }}</h5>
                    </div>
                @endif
            </div>

            @if($produccion->observaciones)
                <div class="mt-3">
                    <strong>Observaciones:</strong>
                    <p>{{ $produccion->observaciones }}</p>
                </div>
            @endif

            <hr>

            <h5 class="font-weight-bold mb-3">Ingredientes requeridos</h5>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Insumo</th>
                            <th>Unidad</th>
                            <th class="text-right">Cantidad requerida</th>
                            <th class="text-right">Cantidad consumida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produccion->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->insumo->nombre }}</td>
                                <td>{{ $detalle->unidad_medida }}</td>
                                <td class="text-right">
                                    {{ number_format((float) $detalle->cantidad_requerida, 4) }}
                                </td>
                                <td class="text-right">
                                    @if($detalle->cantidad_consumida !== null)
                                        {{ number_format((float) $detalle->cantidad_consumida, 4) }}
                                    @else
                                        <span class="text-muted">Pendiente</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($produccion->estado === 'finalizada')
                <hr>
                <h5 class="font-weight-bold mb-3">Movimientos generados</h5>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Artículo</th>
                                <th>Tipo</th>
                                <th class="text-right">Cantidad</th>
                                <th class="text-right">Stock anterior</th>
                                <th class="text-right">Stock nuevo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produccion->movimientosInventario as $movimiento)
                                <tr>
                                    <td>
                                        {{ $movimiento->insumo->nombre
                                            ?? $movimiento->producto->nombre
                                            ?? 'Artículo no disponible' }}
                                    </td>
                                    <td>
                                        @if($movimiento->tipo === 'entrada')
                                            <span class="badge badge-success">Entrada</span>
                                        @else
                                            <span class="badge badge-danger">Salida</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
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
            @endif

            @can('produccion.finalizar')
                @if($produccion->estado === 'pendiente')
                    <hr>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Al finalizar se descontarán los ingredientes y se incrementará
                        el stock del producto terminado. Esta acción no debe repetirse.
                    </div>

                    <form action="{{ route('producciones.finalizar', $produccion) }}"
                          method="POST"
                          onsubmit="return confirm('¿Confirmas que deseas finalizar esta producción y actualizar el inventario?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check mr-1"></i> Finalizar producción
                        </button>
                    </form>
                @endif
            @endcan
        </div>
    </div>
@stop