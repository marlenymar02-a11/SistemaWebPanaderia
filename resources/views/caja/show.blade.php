@extends('adminlte::page')

@section('adminlte_css')
<style>
/* ===== PANADERIA MARISOL - CAJA ===== */
.content-header {
    padding: 10px 1rem 5px !important;
}
.content {
    padding-top: 8px !important;
    padding-bottom: 18px !important;
}
.marisol-titulo {
    font-size: 1.35rem !important;
    font-weight: 700 !important;
    margin-bottom: 3px !important;
    color: #000000 !important;
}
.marisol-subtitulo {
    font-size: .82rem !important;
    margin-bottom: 0 !important;
}
.marisol-card {
    border-radius: 12px !important;
    overflow: hidden;
    margin-bottom: 14px !important;
    box-shadow: 0 3px 12px rgba(56,41,31,.055);
}
.marisol-card > .card-header {
    padding: 11px 15px !important;
    min-height: 42px;
}
.marisol-card > .card-body {
    padding: 14px 15px !important;
}
.marisol-card .card-title {
    font-size: .94rem !important;
    font-weight: 700 !important;
}
.marisol-card .card-footer {
    padding: 9px 14px !important;
    background: #fff !important;
}
.info-box {
    min-height: 70px !important;
    border-radius: 10px !important;
    overflow: hidden;
    box-shadow: 0 2px 9px rgba(56,41,31,.05);
    margin-bottom: 12px !important;
}
.info-box-icon {
    width: 62px !important;
    font-size: 1.4rem !important;
}
.info-box-content {
    padding: 8px 11px !important;
}
.info-box-text {
    font-size: .78rem !important;
}
.info-box-number {
    font-size: 1.15rem !important;
    font-weight: 700 !important;
}
.marisol-formulario label {
    font-size: .82rem !important;
    font-weight: 650 !important;
    margin-bottom: 5px !important;
    color: #000000 !important;
}
.marisol-formulario .form-control {
    min-height: 39px;
    height: 39px;
    font-size: .85rem;
    border-radius: 7px !important;
}
.marisol-formulario textarea.form-control {
    height: auto;
}
.marisol-formulario .form-group {
    margin-bottom: 10px !important;
}
.marisol-formulario .btn {
    min-height: 39px;
    border-radius: 7px;
    font-size: .84rem;
    font-weight: 600;
}
.marisol-card .btn {
    border-radius: 7px;
}
.marisol-tabla {
    margin-bottom: 0 !important;
    font-size: .83rem;
}
.marisol-tabla thead th {
    background: #f8f5f0;
    color: var(--ma-cafe);
    font-size: .75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .025em;
    border-top: 0 !important;
    white-space: nowrap;
}
.marisol-tabla td,
.marisol-tabla th {
    padding: 9px 12px !important;
    vertical-align: middle !important;
}
.marisol-tabla tbody tr:hover {
    background: #fcfaf7;
}
.marisol-estado {
    font-size: .73rem !important;
    font-weight: 700 !important;
    padding: 5px 9px !important;
    border-radius: 20px !important;
    white-space: nowrap;
}
.marisol-badge-principal {
    border-radius: 20px;
    padding: 6px 11px;
    font-size: .78rem;
}
.caja-indicador {
    height: 100%;
    min-height: 92px;
    padding: 13px 15px;
    border: 1px solid #eee8e0;
    border-radius: 11px;
    background: #fff;
    box-shadow: 0 2px 9px rgba(56,41,31,.04);
}
.caja-indicador small {
    display: block;
    color: #82766e;
    font-size: .77rem;
    margin-bottom: 5px;
}
.caja-indicador strong {
    display: block;
    font-size: 1.25rem;
    color: var(--ma-cafe);
    font-weight: 750;
}
.caja-indicador .caja-icono {
    float: right;
    font-size: 1.3rem;
    opacity: .75;
}
.caja-ayuda {
    color: #82766e;
    font-size: .78rem;
}
.caja-efectivo {
    border: 1px solid #eee4d6;
    background: #faf7f1;
    border-radius: 9px;
    padding: 11px 14px;
}
.caja-efectivo strong {
    font-size: 1.35rem;
    color: var(--ma-cafe);
}
.caja-acciones .btn {
    min-height: 39px;
    font-size: .83rem;
    font-weight: 600;
}
.table-responsive {
    margin-bottom: 0 !important;
}
.pagination {
    margin-bottom: 0;
}
@media (max-width: 767.98px) {
    .content-header { padding-left: 12px !important; }
    .content { padding-left: 10px !important; padding-right: 10px !important; }
    .marisol-card > .card-body { padding: 11px !important; }
    .caja-indicador { min-height: 78px; }
}
@media print {
    .main-sidebar,
    .main-header,
    .content-header,
    .main-footer,
    .btn,
    .no-print {
        display: none !important;
    }
    .content-wrapper {
        margin-left: 0 !important;
    }
    .content {
        padding: 0 !important;
    }
    .marisol-card,
    .caja-indicador {
        box-shadow: none !important;
        break-inside: avoid;
    }
    body {
        background: white !important;
    }
}
</style>
@stop

@section('title', 'Reporte de caja')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info">
                <i class="fas fa-file-invoice-dollar mr-2"></i>Reporte de caja
            </h1>
            <p class="marisol-subtitulo mb-0">Resumen de operaciones del {{ $caja->fecha->format('d/m/Y') }}</p>
        </div>
        <span class="marisol-estado {{ $caja->estado === 'abierta' ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
            {{ ucfirst($caja->estado) }}
        </span>
    </div>
@stop

@section('content')

{{-- RESUMEN DE EFECTIVO --}}
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-primary mb-3">
            <div class="card-body">
                <small class="text-muted">Monto de apertura</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($caja->monto_apertura, 2) }}</h3>
                <small class="text-muted">Efectivo inicial</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-info mb-3">
            <div class="card-body">
                <small class="text-muted">Efectivo esperado</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($caja->monto_esperado, 2) }}</h3>
                <small class="text-muted">Según movimientos de efectivo</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-success mb-3">
            <div class="card-body">
                <small class="text-muted">Efectivo contado</small>
                <h3 class="font-weight-bold mb-0">
                    {{ $caja->monto_cierre === null ? 'Pendiente' : 'S/ '.number_format($caja->monto_cierre, 2) }}
                </h3>
                <small class="text-muted">Conteo al cierre</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-warning mb-3">
            <div class="card-body">
                <small class="text-muted">Diferencia</small>
                <h3 class="font-weight-bold mb-0">
                    {{ $caja->diferencia === null ? 'Pendiente' : 'S/ '.number_format($caja->diferencia, 2) }}
                </h3>
                <small class="text-muted">Contado menos esperado</small>
            </div>
        </div>
    </div>
</div>

{{-- INFORMACION DE LA CAJA --}}
<div class="marisol-card marisol-card-primary mb-4">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i>Información de la caja</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block">Fecha</small>
                <strong>{{ $caja->fecha->format('d/m/Y') }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block">Responsable de apertura</small>
                <strong>{{ $caja->usuarioApertura?->name ?? '—' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block">Responsable de cierre</small>
                <strong>{{ $caja->usuarioCierre?->name ?? 'Pendiente' }}</strong>
            </div>
            <div class="col-md-3 mb-3">
                <small class="text-muted d-block">Estado</small>
                <span class="marisol-estado {{ $caja->estado === 'abierta' ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                    {{ ucfirst($caja->estado) }}
                </span>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">Apertura</small>
                <strong>{{ $caja->abierta_en ? $caja->abierta_en->format('d/m/Y H:i') : '—' }}</strong>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">Cierre</small>
                <strong>{{ $caja->cerrada_en ? $caja->cerrada_en->format('d/m/Y H:i') : 'Pendiente' }}</strong>
            </div>
            @if($caja->observaciones)
                <div class="col-12 mt-3">
                    <small class="text-muted d-block">Observaciones</small>
                    {{ $caja->observaciones }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- RESULTADOS DEL DIA --}}
<h4 class="marisol-titulo marisol-titulo-info mb-3">
    <i class="fas fa-chart-line mr-2"></i>Resultados del día
</h4>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-primary mb-3">
            <div class="card-body">
                <small class="text-muted">Ventas directas</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['ventas_total'], 2) }}</h3>
                <small class="text-muted">{{ $resumen['ventas_operaciones'] }} operaciones</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-success mb-3">
            <div class="card-body">
                <small class="text-muted">Producción finalizada</small>
                <h3 class="font-weight-bold mb-0">{{ number_format($resumen['produccion_total'], 2) }}</h3>
                <small class="text-muted">{{ $resumen['produccion_lotes'] }} lotes</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-info mb-3">
            <div class="card-body">
                <small class="text-muted">Ingresos de efectivo</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['ingresos_efectivo'], 2) }}</h3>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-warning mb-3">
            <div class="card-body">
                <small class="text-muted">Egresos de efectivo</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['egresos_efectivo'], 2) }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- PAGOS DE PEDIDOS Y RECAUDACION --}}
<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-info mb-3">
            <div class="card-body">
                <small class="text-muted">Pagos de pedidos recibidos</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['pagos_pedidos_total'], 2) }}</h3>
                <small class="text-muted">{{ $resumen['pagos_pedidos_operaciones'] }} pagos confirmados</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6">
        <div class="marisol-card marisol-card-success mb-3">
            <div class="card-body">
                <small class="text-muted">Recaudación total</small>
                <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['recaudacion_total'], 2) }}</h3>
                <small class="text-muted">Ventas directas + pagos de pedidos</small>
            </div>
        </div>
    </div>
</div>
<div class="row">
    {{-- MEDIOS DE PAGO --}}
    <div class="col-lg-6 mb-4">
        <div class="marisol-card marisol-card-primary h-100">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-credit-card mr-2"></i>Ventas por medio de pago</h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table marisol-tabla table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Medio</th>
                            <th class="text-center">Operaciones</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumen['ventas_por_medio'] as $item)
                            <tr>
                                <td>{{ $item['medio'] }}</td>
                                <td class="text-center">{{ $item['operaciones'] }}</td>
                                <td class="text-right font-weight-bold">S/ {{ number_format($item['total'], 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Sin ventas completadas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- PRODUCCION --}}
    <div class="col-lg-6 mb-4">
        <div class="marisol-card marisol-card-success h-100">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-industry mr-2"></i>Producción por producto</h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table marisol-tabla table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-center">Lotes</th>
                            <th class="text-right">Cantidad</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumen['produccion_por_producto'] as $item)
                            <tr>
                                <td>{{ $item['nombre'] }}</td>
                                <td class="text-center">{{ $item['lotes'] }}</td>
                                <td class="text-right font-weight-bold">{{ number_format($item['cantidad'], 4) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Sin producción finalizada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- PRODUCTOS VENDIDOS --}}
    <div class="col-12 mb-4">
        <div class="marisol-card marisol-card-info">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-bread-slice mr-2"></i>Detalle de productos vendidos</h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table marisol-tabla table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th class="text-right">Cantidad</th>
                            <th class="text-right">Importe</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resumen['productos_vendidos'] as $item)
                            <tr>
                                <td>{{ $item['nombre'] }}</td>
                                <td class="text-right">{{ number_format($item['cantidad'], 4) }}</td>
                                <td class="text-right font-weight-bold">S/ {{ number_format($item['total'], 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">Sin productos vendidos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

    {{-- PAGOS DE PEDIDOS POR MEDIO --}}
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="marisol-card marisol-card-info h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-receipt mr-2"></i>Pagos de pedidos por medio</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table marisol-tabla table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Medio de pago</th>
                                <th class="text-center">Operaciones</th>
                                <th class="text-right">Total recibido</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resumen['pagos_pedidos_por_medio'] as $item)
                                <tr>
                                    <td>{{ $item['medio'] }}</td>
                                    <td class="text-center">{{ $item['operaciones'] }}</td>
                                    <td class="text-right font-weight-bold">S/ {{ number_format($item['total'], 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Todavía no hay pagos de pedidos registrados en esta caja.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="marisol-card marisol-card-primary h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie mr-2"></i>Recaudación total por medio</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table marisol-tabla table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Medio de pago</th>
                                <th class="text-center">Operaciones</th>
                                <th class="text-right">Total recaudado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resumen['recaudacion_por_medio'] as $item)
                                <tr>
                                    <td>{{ $item['medio'] }}</td>
                                    <td class="text-center">{{ $item['operaciones'] }}</td>
                                    <td class="text-right font-weight-bold">S/ {{ number_format($item['total'], 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted py-4">Todavía no hay recaudación registrada.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
{{-- MOVIMIENTOS DE CAJA --}}
<div class="marisol-card marisol-card-primary mb-4">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-list-alt mr-2"></i>Movimientos de caja</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table marisol-tabla table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha y hora</th>
                    <th>Tipo</th>
                    <th>Concepto</th>
                    <th>Medio</th>
                    <th>Usuario</th>
                    <th class="text-right">Monto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($caja->movimientos as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="marisol-estado {{ $m->tipo === 'ingreso' ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                                {{ ucfirst($m->tipo) }}
                            </span>
                        </td>
                        <td>
                            {{ $m->concepto }}
                            @if($m->observacion)
                                <small class="d-block text-muted">{{ $m->observacion }}</small>
                            @endif
                        </td>
                        <td>{{ $m->medio ?? '—' }}</td>
                        <td>{{ $m->usuario?->name ?? '—' }}</td>
                        <td class="text-right font-weight-bold">S/ {{ number_format($m->monto, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No hay movimientos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between mb-4">
    <a href="{{ route('caja.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left mr-1"></i>Volver a caja
    </a>
    <button type="button" class="btn btn-primary" onclick="window.print()">
        <i class="fas fa-print mr-1"></i>Imprimir reporte
    </button>
</div>

@stop