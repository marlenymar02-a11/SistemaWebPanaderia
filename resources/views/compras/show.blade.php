@extends('adminlte::page')

@section('title', 'Detalle de compra')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">Detalle de compra</h1>
            <p class="marisol-subtitulo mb-0">{{ $compra->codigo }}</p>
        </div>
        <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver a compras
        </a>
    </div>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card marisol-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold">Información general</h3>
            @if($compra->estado === 'pendiente')
                <span class="badge badge-warning">Pendiente</span>
            @elseif($compra->estado === 'confirmada')
                <span class="badge badge-success">Confirmada</span>
            @else
                <span class="badge badge-secondary">Anulada</span>
            @endif
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Código</small><strong>{{ $compra->codigo }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Fecha</small><strong>{{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y') }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Proveedor</small><strong>{{ $compra->proveedor->razon_social ?? '—' }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Registró</small><strong>{{ $compra->usuario->name ?? '—' }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Documento</small><strong>{{ $compra->tipo_documento ?: '—' }} {{ $compra->numero_documento ?: '' }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Confirmada</small><strong>{{ $compra->confirmada_en ? \Carbon\Carbon::parse($compra->confirmada_en)->format('d/m/Y H:i') : '—' }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Anulada</small><strong>{{ $compra->anulada_en ? \Carbon\Carbon::parse($compra->anulada_en)->format('d/m/Y H:i') : '—' }}</strong></div>
                <div class="col-md-3 mb-3"><small class="text-muted d-block">Total</small><strong class="text-primary">S/ {{ number_format((float) $compra->total, 2) }}</strong></div>
            </div>
            @if($compra->observaciones)
                <div class="border-top pt-3"><small class="text-muted d-block">Observaciones</small>{{ $compra->observaciones }}</div>
            @endif
            @if($compra->motivo_anulacion)
                <div class="alert alert-secondary mt-3 mb-0"><strong>Motivo de anulación:</strong> {{ $compra->motivo_anulacion }}</div>
            @endif
        </div>
    </div>

    <div class="card marisol-card">
        <div class="card-header"><h3 class="card-title font-weight-bold">Insumos comprados</h3></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover marisol-tabla">
                    <thead>
                        <tr>
                            <th>Insumo</th><th>Presentación (registro histórico)</th>
                            <th class="text-right">Cantidad</th><th class="text-right">Precio presentación</th>
                            <th class="text-right">Cantidad ingresada</th><th class="text-right">Costo por unidad base</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($compra->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->insumo->nombre ?? 'Insumo no disponible' }}</td>
                                <td>
                                    @if($detalle->tipo_contenido === 'medida')
                                        <small class="text-muted d-block">
                                            {{ $detalle->cantidad_contenido }}
                                            {{ $detalle->unidad_medida_abreviatura ?: $detalle->unidad_medida_nombre }}
                                        </small>
                                    @elseif($detalle->tipo_contenido === 'unidades')
                                        <small class="text-muted d-block">
                                            {{ $detalle->unidades_por_presentacion }} unidades
                                        </small>
                                    @else
                                        <small class="text-muted d-block">
                                            {{ $detalle->unidades_por_presentacion }}
                                            ×
                                            {{ $detalle->cantidad_contenido ?? $detalle->gramos_por_unidad }}
                                            {{ $detalle->unidad_medida_abreviatura ?: ($detalle->unidad_medida_nombre ?: 'g') }}
                                        </small>
                                    @endif
                                </td>
                                <td class="text-right">{{ number_format((float) $detalle->cantidad_presentaciones, 4) }}</td>
                                <td class="text-right">S/ {{ number_format((float) $detalle->costo_presentacion, 2) }}</td>
                                <td class="text-right">{{ number_format((float) $detalle->cantidad_base, 4) }}</td>
                                <td class="text-right">S/ {{ number_format((float) $detalle->costo_unitario_base, 4) }}</td>
                                <td class="text-right font-weight-bold">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Esta compra no tiene detalles.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr><th colspan="6" class="text-right">TOTAL</th><th class="text-right">S/ {{ number_format((float) $compra->total, 2) }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    @if($compra->movimientos->isNotEmpty())
        <div class="card marisol-card">
            <div class="card-header"><h3 class="card-title font-weight-bold">Movimientos de inventario relacionados</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-hover">
                    <thead><tr><th>Fecha</th><th>Insumo</th><th>Tipo</th><th>Origen</th><th class="text-right">Cantidad</th><th class="text-right">Stock anterior</th><th class="text-right">Stock nuevo</th><th>Usuario</th></tr></thead>
                    <tbody>
                        @foreach($compra->movimientos as $movimiento)
                            <tr>
                                <td>{{ $movimiento->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $movimiento->insumo->nombre ?? '—' }}</td>
                                <td>{{ ucfirst($movimiento->tipo) }}</td>
                                <td>{{ str_replace('_', ' ', ucfirst($movimiento->origen)) }}</td>
                                <td class="text-right">{{ number_format((float) $movimiento->cantidad, 4) }}</td>
                                <td class="text-right">{{ number_format((float) $movimiento->stock_anterior, 4) }}</td>
                                <td class="text-right">{{ number_format((float) $movimiento->stock_nuevo, 4) }}</td>
                                <td>{{ $movimiento->usuario->name ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="card marisol-card">
    <div class="card-body d-flex justify-content-end">
        @if($compra->estado === 'pendiente')
            @can('compras.editar')
                <a href="{{ route('compras.edit', $compra) }}" class="btn btn-outline-warning">
                    <i class="fas fa-edit mr-1"></i> Editar compra
                </a>
            @endcan
        @endif
    </div>
</div>
@stop