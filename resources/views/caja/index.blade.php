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

/* Campo de dinero inicial: mayor visibilidad */
.caja-monto-input {
    height: 44px !important;
    min-height: 44px !important;
    font-size: 1.05rem !important;
    font-weight: 700 !important;
    color: #000 !important;
    background: #fff !important;
    border: 1px solid #aaa !important;
    cursor: text !important;
    opacity: 1 !important;
}
.caja-monto-input:focus {
    border: 2px solid #9b7448 !important;
    box-shadow: 0 0 0 3px rgba(196,154,97,.18) !important;
    outline: none !important;
}

/* Alinear los campos del formulario de apertura */
.caja-monto-input,
.caja-observaciones-input {
    height: 40px !important;
    min-height: 40px !important;
    box-sizing: border-box !important;
}
.caja-monto-input {
    font-size: 1rem !important;
}
</style>
@stop

@section('title', 'Control de caja')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo"><i class="fas fa-cash-register mr-2"></i>Control de caja</h1>
            <p class="marisol-subtitulo mb-0">Apertura, movimientos y resumen de operaciones diarias</p>
        </div>
        <span class="marisol-badge-principal">
            <i class="far fa-calendar-alt mr-1"></i>{{ now()->format('d/m/Y') }}
        </span>
    </div>
@stop

@section('content')

@php
    $abierta = $cajaActual && $cajaActual->estado === 'abierta';
@endphp

{{-- CAJA DEL DIA --}}
<div class="marisol-card marisol-card-primary mb-4">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-wallet mr-2"></i>Caja del día</h3>
        @if($cajaActual)
            <span class="marisol-estado {{ $abierta ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                {{ $abierta ? 'Abierta' : 'Cerrada' }}
            </span>
        @endif
    </div>

    <div class="card-body">
        @if(!$cajaActual)
            <div class="mb-3">
    <h5 class="font-weight-bold mb-1" style="color:var(--ma-cafe)">
        <i class="fas fa-door-open mr-2" style="color:var(--ma-dorado)"></i>
        Apertura de caja
    </h5>
    <p class="text-muted small mb-0">
        Indica el efectivo inicial disponible para comenzar las operaciones del día.
    </p>
</div>

<form method="POST" action="{{ route('caja.abrir') }}" class="marisol-formulario">
    @csrf

    <div class="row align-items-end">
        <div class="col-md-3 form-group mb-2">
            <label>Dinero inicial (S/) <span style="color:#dc3545">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">S/</span>
                </div>
                <input class="form-control caja-monto-input" type="number" name="monto_apertura"
                       min="0" step="0.01" required
                       value="{{ old('monto_apertura', '0.00') }}" placeholder="0.00">
            </div>
        </div>

        <div class="col-md-6 form-group mb-2">
            <label>Observaciones <span class="text-muted font-weight-normal">(opcional)</span></label>
            <input class="form-control caja-observaciones-input" name="observaciones" maxlength="500"
                   value="{{ old('observaciones') }}"
                   placeholder="Ej. Efectivo recibido para iniciar el día">
        </div>

        <div class="col-md-3 form-group mb-2">
            <button type="submit" class="btn btn-primary btn-block"
                    style="min-height:40px">
                <i class="fas fa-lock-open mr-2"></i>Abrir caja
            </button>
        </div>
    </div>
</form>

        @else
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="info-box">
                        <span class="info-box-icon" style="background:#e9f3ec;color:#39734b">
                            <i class="fas fa-wallet"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Monto de apertura</span>
                            <span class="info-box-number">S/ {{ number_format($cajaActual->monto_apertura, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="info-box">
                        <span class="info-box-icon" style="background:#f5eee2;color:#98702e">
                            <i class="fas fa-coins"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Efectivo esperado</span>
                            <span class="info-box-number">S/ {{ number_format($cajaActual->monto_esperado, 2) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="info-box">
                        <span class="info-box-icon" style="background:#e8eff5;color:#426783">
                            <i class="fas fa-receipt"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Ventas completadas</span>
                            <span class="info-box-number">{{ $resumen['ventas_operaciones'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($abierta)
                <div class="row mt-3">
                    <div class="col-lg-6 mb-4">
                        <div class="marisol-card marisol-card-info h-100">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-exchange-alt mr-2"></i>Registrar movimiento</h3>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('caja.movimiento') }}" class="marisol-formulario">
    @csrf

    <div class="row">
        <div class="col-md-4 form-group">
            <label>Tipo de movimiento</label>
            <select class="form-control" name="tipo" required>
                <option value="ingreso" {{ old('tipo') === 'ingreso' ? 'selected' : '' }}>Ingreso</option>
                <option value="egreso" {{ old('tipo') === 'egreso' ? 'selected' : '' }}>Egreso</option>
            </select>
        </div>

        <div class="col-md-5 form-group">
            <label>Concepto</label>
            <input class="form-control" name="concepto" maxlength="180"
                   value="{{ old('concepto') }}" placeholder="¿Por qué se registra?" required>
        </div>

        <div class="col-md-3 form-group">
            <label>Monto (S/)</label>
            <input class="form-control" type="number" name="monto"
                   min="0.01" step="0.01" value="{{ old('monto') }}" required>
        </div>

        <div class="col-md-8 form-group">
            <label>Observación <span class="text-muted font-weight-normal">(opcional)</span></label>
            <input class="form-control" name="observacion"
                   value="{{ old('observacion') }}" placeholder="Detalle adicional">
        </div>

        <div class="col-md-4 form-group d-flex align-items-end">
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-plus mr-1"></i>Registrar movimiento
            </button>
        </div>
    </div>
</form>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="marisol-card marisol-card-warning h-100">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-lock mr-2"></i>Cerrar caja</h3>
                            </div>
                            <div class="card-body">
                                <p class="marisol-subtitulo">
                                    Cuenta el efectivo disponible e ingresa el monto real.
                                    Los pagos digitales no forman parte del efectivo contado.
                                </p>

                                <div class="mb-3 p-3 rounded" style="background:#f8f5ef">
                                    <small class="text-muted d-block">Efectivo esperado</small>
                                    <strong class="h4 mb-0">S/ {{ number_format($cajaActual->monto_esperado, 2) }}</strong>
                                </div>

                                <form method="POST" action="{{ route('caja.cerrar') }}" class="marisol-formulario"
      onsubmit="event.preventDefault(); var formulario = this; Swal.fire({
          icon: 'warning',
          title: '¿Cerrar caja?',
          html: 'Se registrará el cierre con el efectivo contado. <strong>Después no podrás registrar más movimientos en esta caja.</strong>',
          showCancelButton: true,
          confirmButtonText: 'Sí, cerrar caja',
          cancelButtonText: 'Cancelar',
          confirmButtonColor: '#b02a37',
          cancelButtonColor: '#6c757d',
          reverseButtons: true,
          focusCancel: true
      }).then(function(resultado) {
          if (resultado.isConfirmed) {
              formulario.submit();
          }
      }); return false;">
    @csrf
    <div class="row align-items-end">
        <div class="col-md-7 form-group mb-2">
            <label>Monto contado (S/)</label>
            <input class="form-control" type="number" name="monto_cierre"
                   min="0" step="0.01" value="{{ old('monto_cierre') }}" required
                   placeholder="Ingresa el efectivo contado">
        </div>
        <div class="col-md-5 form-group mb-2">
            <button type="submit" class="btn btn-danger btn-block"
                <i class="fas fa-lock mr-1"></i>Cerrar caja
            </button>
        </div>
    </div>
</form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-secondary mb-0">
                    <i class="fas fa-check-circle mr-1"></i>
                    La caja de hoy ya fue cerrada.
                    Diferencia:
                    <strong>S/ {{ number_format($cajaActual->diferencia, 2) }}</strong>
                </div>
            @endif

            <a class="btn btn-outline-secondary btn-sm mt-2" href="{{ route('caja.show', $cajaActual) }}">
                <i class="fas fa-file-alt mr-1"></i>Ver reporte completo de caja
            </a>
        @endif
    </div>
</div>

{{-- RESUMEN DIARIO --}}
@if($cajaActual)
    <div class="mb-3">
        <h4 class="marisol-titulo marisol-titulo-info">
            <i class="fas fa-chart-bar mr-2"></i>Resumen del día
        </h4>
        <p class="marisol-subtitulo">Resultados de las operaciones registradas en esta caja.</p>
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="marisol-card marisol-card-primary mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Ventas directas</small>
                            <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['ventas_total'], 2) }}</h3>
                        </div>
                        <i class="fas fa-shopping-bag fa-2x" style="color:var(--ma-dorado)"></i>
                    </div>
                    <small class="text-muted">{{ $resumen['ventas_operaciones'] }} operaciones completadas</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="marisol-card marisol-card-success mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Producción finalizada</small>
                            <h3 class="font-weight-bold mb-0">{{ number_format($resumen['produccion_total'], 2) }}</h3>
                        </div>
                        <i class="fas fa-bread-slice fa-2x" style="color:var(--ma-verde)"></i>
                    </div>
                    <small class="text-muted">{{ $resumen['produccion_lotes'] }} lotes finalizados</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="marisol-card marisol-card-info mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Ingresos de efectivo</small>
                            <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['ingresos_efectivo'], 2) }}</h3>
                        </div>
                        <i class="fas fa-arrow-down fa-2x text-success"></i>
                    </div>
                    <small class="text-muted">Incluye movimientos manuales en efectivo</small>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="marisol-card marisol-card-warning mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="text-muted">Egresos de efectivo</small>
                            <h3 class="font-weight-bold mb-0">S/ {{ number_format($resumen['egresos_efectivo'], 2) }}</h3>
                        </div>
                        <i class="fas fa-arrow-up fa-2x" style="color:var(--ma-dorado)"></i>
                    </div>
                    <small class="text-muted">Salidas registradas en caja</small>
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
        {{-- VENTAS POR MEDIO --}}
        <div class="col-lg-6 mb-4">
            <div class="marisol-card marisol-card-primary h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-credit-card mr-2"></i>Ventas por medio de pago</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table marisol-tabla table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Medio de pago</th>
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
                                <tr><td colspan="3" class="text-center text-muted py-4">Todavía no hay ventas completadas.</td></tr>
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
                    <h3 class="card-title"><i class="fas fa-industry mr-2"></i>Producción finalizada</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table marisol-tabla table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-center">Lotes</th>
                                <th class="text-right">Cantidad elaborada</th>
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
                                <tr><td colspan="3" class="text-center text-muted py-4">No hay producción finalizada en esta fecha.</td></tr>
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
                    <h3 class="card-title"><i class="fas fa-bread-slice mr-2"></i>Productos vendidos</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table marisol-tabla table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-right">Cantidad vendida</th>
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
                                <tr><td colspan="3" class="text-center text-muted py-4">Todavía no hay productos vendidos.</td></tr>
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


@endif

{{-- HISTORIAL --}}
<div class="marisol-card marisol-card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-history mr-2"></i>Historial de cajas</h3>
    </div>
    <div class="card-body p-0 table-responsive">
        <table class="table marisol-tabla table-hover mb-0">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th class="text-right">Apertura</th>
                    <th class="text-right">Esperado</th>
                    <th class="text-right">Contado</th>
                    <th class="text-right">Diferencia</th>
                    <th>Estado</th>
                    <th class="text-center">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cajas as $c)
                    <tr>
                        <td>{{ $c->fecha->format('d/m/Y') }}</td>
                        <td class="text-right">S/ {{ number_format($c->monto_apertura, 2) }}</td>
                        <td class="text-right">S/ {{ number_format($c->monto_esperado, 2) }}</td>
                        <td class="text-right">{{ $c->monto_cierre === null ? '—' : 'S/ '.number_format($c->monto_cierre, 2) }}</td>
                        <td class="text-right">{{ $c->diferencia === null ? '—' : 'S/ '.number_format($c->diferencia, 2) }}</td>
                        <td>
                            <span class="marisol-estado {{ $c->estado === 'abierta' ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                                {{ ucfirst($c->estado) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('caja.show', $c) }}" title="Ver reporte">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Todavía no hay cajas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($cajas->hasPages())
        <div class="card-footer">{{ $cajas->links() }}</div>
        @endif
</div>

@stop
