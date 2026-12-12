@extends('adminlte::page')

@section('title', 'Detalle de produccion')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold">Detalle de produccion</h1>
            <p class="text-muted mb-0">Consulta de ingredientes, resultados y movimientos de inventario.</p>
        </div>

        <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver al listado
        </a>
    </div>
@stop

@section('content')
    @php
        $unidadProducto = $produccion->producto->unidadMedida->abreviatura ?? 'unid.';
        $cantidadBuena = $produccion->estado === 'finalizada'
            ? (float) $produccion->cantidad_elaborada - (float) $produccion->cantidad_defectuosa
            : null;
    @endphp

    <div class="card">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h4 class="font-weight-bold mb-1">{{ $produccion->codigo }}</h4>
                    <p class="text-muted mb-1">
                        Registrada el {{ $produccion->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                @if($produccion->estado === 'pendiente')
                    <span class="badge badge-warning p-2">Pendiente de cierre</span>
                @else
                    <span class="badge badge-success p-2">Finalizada</span>
                @endif
            </div>

            <hr>

            @if($produccion->estado === 'pendiente')
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle mr-1"></i>
                    Esta produccion esta pendiente. Los inventarios todavia no han sido modificados.
                    El cierre se realiza desde la accion correspondiente del listado.
                </div>
            @else
                <div class="alert alert-success">
                    <i class="fas fa-check-circle mr-1"></i>
                    La produccion fue finalizada. Los movimientos de inventario se muestran en esta pantalla.
                </div>
            @endif

            <h5 class="font-weight-bold mb-3">Informacion general</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Producto elaborado</small>
                    <h5>{{ $produccion->producto->nombre ?? 'Producto no disponible' }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Receta utilizada</small>
                    <h5>{{ $produccion->receta->nombre ?? 'Receta no disponible' }}</h5>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Cantidad programada</small>
                    <h5>
                        {{ number_format((float) $produccion->cantidad_producir, 4) }}
                        {{ $unidadProducto }}
                    </h5>
                </div>

                <div class="col-md-6 mb-3">
                    <small class="text-muted d-block">Responsable del registro</small>
                    <h5>{{ $produccion->usuario->name ?? 'Usuario eliminado' }}</h5>
                </div>

                @if($produccion->fecha_produccion)
                    <div class="col-md-6 mb-3">
                        <small class="text-muted d-block">Fecha de finalizacion</small>
                        <h5>{{ $produccion->fecha_produccion->format('d/m/Y H:i') }}</h5>
                    </div>
                @endif
            </div>

            @if($produccion->observaciones)
                <div class="mt-2">
                    <strong>Observaciones del registro:</strong>
                    <p class="mb-0">{{ $produccion->observaciones }}</p>
                </div>
            @endif

            @if($produccion->estado === 'finalizada')
                <hr>

                <h5 class="font-weight-bold mb-3">Resultado de la produccion</h5>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Unidades elaboradas</small>
                            <h4 class="font-weight-bold mb-0">
                                {{ number_format((float) $produccion->cantidad_elaborada, 4) }}
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Unidades defectuosas</small>
                            <h4 class="font-weight-bold text-danger mb-0">
                                {{ number_format((float) $produccion->cantidad_defectuosa, 4) }}
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Unidades buenas ingresadas al stock</small>
                            <h4 class="font-weight-bold text-success mb-0">
                                {{ number_format($cantidadBuena, 4) }}
                            </h4>
                        </div>
                    </div>
                </div>
            @endif

            <hr>

            <h5 class="font-weight-bold mb-3">Ingredientes de la produccion</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Insumo</th>
                            <th>Unidad</th>
                            <th class="text-right">Cantidad calculada</th>
                            <th class="text-right">Cantidad descontada</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($produccion->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->insumo->nombre ?? 'Insumo no disponible' }}</td>
                                <td>{{ $detalle->unidad_medida }}</td>
                                <td class="text-right">
                                    {{ number_format((float) $detalle->cantidad_requerida, 4) }}
                                </td>
                                <td class="text-right">
                                    @if($detalle->cantidad_consumida !== null)
                                        {{ number_format((float) $detalle->cantidad_consumida, 4) }}
                                    @else
                                        <span class="text-muted">Aun no descontado</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No hay ingredientes registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($produccion->estado === 'finalizada')
                <hr>

                <h5 class="font-weight-bold mb-3">Movimientos de inventario generados</h5>

                @if($produccion->movimientosInventario->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Articulo</th>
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
                                                ?? 'Articulo no disponible' }}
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
                @else
                    <p class="text-muted">No se generaron movimientos de inventario.</p>
                @endif
            @endif

        </div>
    </div>
@stop