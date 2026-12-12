```blade
@extends('adminlte::page')

@section('title', 'Detalle de venta')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info">
                <i class="fas fa-file-invoice-dollar mr-2"></i>Detalle de venta
            </h1>
            <p class="marisol-subtitulo mb-0">Informaci&oacute;n y comprobante de la operaci&oacute;n.</p>
        </div>

        <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver a ventas
        </a>
    </div>
@stop

@section('content')

<div class="card marisol-card marisol-card-info">

    {{-- CABECERA --}}
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">
            <i class="fas fa-receipt mr-2"></i>{{ $venta->codigo }}
        </h3>

        @if($venta->estado === 'completada')
            <span class="marisol-estado marisol-estado-activo">Completada</span>
        @else
            <span class="marisol-estado marisol-estado-inactivo">Anulada</span>
        @endif
    </div>

    <div class="card-body">

        {{-- INFORMACIÓN GENERAL: SE CONSERVA --}}
        <h5 class="font-weight-bold mb-3">Informaci&oacute;n general</h5>

        <div class="row marisol-info-venta">
            <div class="col-md-3 col-sm-6 mb-3">
                <small class="text-muted d-block">Fecha</small>
                <strong>{{ $venta->created_at->format('d/m/Y H:i') }}</strong>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <small class="text-muted d-block">Cliente</small>
                <strong>{{ $venta->cliente?->user?->name ?? 'Cliente general' }}</strong>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <small class="text-muted d-block">Atendi&oacute;</small>
                <strong>{{ $venta->usuario?->name ?? 'No registrado' }}</strong>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
                <small class="text-muted d-block">Medio de pago</small>
                <strong>{{ $venta->medioPago?->nombre ?? 'No registrado' }}</strong>
            </div>
        </div>

        <hr class="marisol-separador">

        {{-- PRODUCTOS --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
            <h5 class="font-weight-bold mb-0">
                <i class="fas fa-boxes mr-2 text-muted"></i>Productos vendidos
            </h5>
            <span class="marisol-total-productos">
                {{ $venta->detalles->count() }} productos
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover marisol-tabla-detalle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-right">Precio unitario</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($venta->detalles as $d)
                        <tr>
                            <td class="marisol-producto-nombre">
                                {{ $d->producto_nombre }}
                            </td>
                            <td class="text-center">
                                {{ number_format($d->cantidad, 4) }}
                            </td>
                            <td class="text-right text-nowrap">
                                S/ {{ number_format($d->precio_unitario, 4) }}
                            </td>
                            <td class="text-right text-nowrap marisol-importe">
                                S/ {{ number_format($d->subtotal, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- RESUMEN --}}
        <div class="d-flex justify-content-end mt-3">
            <div class="marisol-resumen-venta">
                <div class="marisol-resumen-fila">
                    <span>Subtotal</span>
                    <strong>S/ {{ number_format($venta->subtotal, 2) }}</strong>
                </div>

                <div class="marisol-resumen-fila">
                    <span>Descuento</span>
                    <strong>S/ {{ number_format($venta->descuento, 2) }}</strong>
                </div>

                <div class="marisol-resumen-total">
                    <span>TOTAL</span>
                    <strong>S/ {{ number_format($venta->total, 2) }}</strong>
                </div>
            </div>
        </div>

        {{-- INFORMACIÓN DE ANULACIÓN, SI CORRESPONDE --}}
        @if($venta->estado === 'anulada')
            <div class="marisol-aviso-anulada mt-3">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Venta anulada</strong>
                    <div>{{ $venta->motivo_anulacion ?: 'Sin motivo registrado.' }}</div>
                    <small>
                        {{ $venta->anulada_en?->format('d/m/Y H:i') ?? 'Fecha no registrada' }}
                        · {{ $venta->anulador?->name ?? 'No registrado' }}
                    </small>
                </div>
            </div>
        @endif

        <hr class="marisol-separador">

        {{-- COMPROBANTE --}}
        <h5 class="font-weight-bold mb-3">
            <i class="fas fa-file-pdf mr-2 text-muted"></i>Comprobante de venta
        </h5>

        @if($venta->comprobante)
            <div class="marisol-comprobante">
                <div class="marisol-comprobante-icono">
                    <i class="fas fa-file-pdf"></i>
                </div>

                <div class="marisol-comprobante-info">
                    <strong>{{ $venta->comprobante->numero }}</strong>
                    <small>
                        Emitido el
                        {{ $venta->comprobante->emitido_en?->format('d/m/Y H:i') ?? 'Fecha no registrada' }}
                    </small>
                    <small>Documento de control interno de la venta.</small>
                </div>

                <span class="marisol-comprobante-estado">
                    <i class="fas fa-check-circle mr-1"></i>Registrado
                </span>
            </div>
        @else
            <div class="marisol-sin-comprobante">
                <i class="fas fa-exclamation-circle mr-2"></i>
                Esta venta no tiene un comprobante registrado.
            </div>
        @endif

        {{-- BOTONES AL FINAL --}}
        @if($venta->comprobante)
            <div class="marisol-acciones-comprobante">
                <a href="{{ route('ventas.comprobante.descargar', $venta) }}"
                   class="btn marisol-btn-descargar">
                    <i class="fas fa-download mr-2"></i>Descargar PDF
                </a>

                <a href="{{ route('ventas.comprobante.imprimir', $venta) }}"
                   target="_blank" rel="noopener"
                   class="btn marisol-btn-imprimir">
                    <i class="fas fa-print mr-2"></i>Imprimir
                </a>
            </div>
        @endif

    </div>
</div>

@stop

@section('css')
<style>
    /* Información general */
    .marisol-info-venta strong {
        display: block;
        color: #49382d;
        font-size: .88rem;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .marisol-info-venta small {
        color: #948476 !important;
        font-size: .76rem;
        margin-bottom: 4px;
    }

    .marisol-separador {
        border: 0;
        border-top: 1px solid #eee8e2;
        margin: 17px 0;
    }

    /* Encabezado de productos */
    .marisol-total-productos {
        background: #f6f1eb;
        color: #806347;
        border-radius: 20px;
        padding: 5px 11px;
        font-size: .74rem;
        font-weight: 700;
    }

    /* Tabla */
    .marisol-tabla-detalle {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }

    .marisol-tabla-detalle thead th {
        background: #f7f4f0;
        color: #756253;
        border: 0;
        border-bottom: 1px solid #e9e1d9;
        padding: 11px 13px;
        font-size: .73rem;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .marisol-tabla-detalle tbody td {
        padding: 12px 13px;
        border: 0;
        border-bottom: 1px solid #f0ece8;
        color: #5c4b3e;
        font-size: .85rem;
        vertical-align: middle;
    }

    .marisol-tabla-detalle tbody tr:last-child td {
        border-bottom: 0;
    }

    .marisol-producto-nombre {
        color: #49382d !important;
        font-weight: 700;
    }

    .marisol-importe {
        color: #38291f !important;
        font-weight: 800;
    }

    /* Resumen */
    .marisol-resumen-venta {
        width: 100%;
        max-width: 315px;
        padding: 13px 16px;
        background: #faf8f6;
        border: 1px solid #eae2da;
        border-radius: 9px;
    }

    .marisol-resumen-fila {
        display: flex;
        justify-content: space-between;
        gap: 20px;
        padding: 4px 0;
        color: #817164;
        font-size: .84rem;
    }

    .marisol-resumen-fila strong {
        color: #574638;
        white-space: nowrap;
    }

    .marisol-resumen-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        border-top: 1px solid #e7ded5;
        margin-top: 9px;
        padding-top: 11px;
        color: #38291f;
        font-size: .86rem;
        font-weight: 800;
    }

    .marisol-resumen-total strong {
        color: #9b7447;
        font-size: 1.25rem;
        white-space: nowrap;
    }

    /* Comprobante */
    .marisol-comprobante {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px 15px;
        background: #faf8f6;
        border: 1px solid #eee7e0;
        border-radius: 9px;
    }

    .marisol-comprobante-icono {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        background: #f8eae7;
        color: #b45d50;
        border-radius: 9px;
        font-size: 1.15rem;
    }

    .marisol-comprobante-info {
        min-width: 0;
        flex: 1;
    }

    .marisol-comprobante-info strong,
    .marisol-comprobante-info small {
        display: block;
    }

    .marisol-comprobante-info strong {
        color: #49382d;
        font-size: .88rem;
    }

    .marisol-comprobante-info small {
        color: #918174;
        font-size: .74rem;
        margin-top: 3px;
    }

    .marisol-comprobante-estado {
        color: #568269;
        background: #edf5ef;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .marisol-sin-comprobante {
        padding: 12px 14px;
        background: #fff8ed;
        border: 1px solid #f0dfc5;
        border-radius: 8px;
        color: #896a43;
        font-size: .84rem;
    }

    /* Aviso de venta anulada */
    .marisol-aviso-anulada {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        padding: 12px 14px;
        background: #fff9f0;
        border: 1px solid #efdfc9;
        border-radius: 8px;
        color: #795e3e;
        font-size: .83rem;
    }

    .marisol-aviso-anulada > i {
        color: #b58a58;
        margin-top: 3px;
    }

    .marisol-aviso-anulada strong {
        display: block;
        margin-bottom: 3px;
    }

    .marisol-aviso-anulada small {
        display: block;
        color: #9b846b;
        margin-top: 4px;
    }

    /* Acciones al final */
    .marisol-acciones-comprobante {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 9px;
        margin-top: 16px;
    }

    .marisol-acciones-comprobante .btn {
        border-radius: 7px;
        padding: 9px 16px;
        font-size: .83rem;
        font-weight: 700;
        transition: .15s ease;
    }

    .marisol-acciones-comprobante .btn:hover {
        transform: translateY(-1px);
    }

    .marisol-btn-descargar {
        background: #a94e45;
        color: #fff;
        border: 1px solid #a94e45;
    }

    .marisol-btn-descargar:hover {
        background: #913e36;
        color: #fff;
    }

    .marisol-btn-imprimir {
        background: #806347;
        color: #fff;
        border: 1px solid #806347;
    }

    .marisol-btn-imprimir:hover {
        background: #674d36;
        color: #fff;
    }

    @media (max-width: 576px) {
        .marisol-comprobante {
            flex-wrap: wrap;
        }

        .marisol-comprobante-estado {
            margin-left: 54px;
        }

        .marisol-acciones-comprobante {
            justify-content: stretch;
        }

        .marisol-acciones-comprobante .btn {
            flex: 1;
            text-align: center;
        }

        .marisol-resumen-venta {
            max-width: 100%;
        }
    }

/* Tabla integrada al contenido de la tarjeta */
.marisol-card .card-body .table-responsive {
    width: 100%;
    margin: 0;
    padding: 0;
    overflow-x: auto;
    border: 1px solid #eee7e0;
    border-radius: 8px;
    background: #fff;
}

.marisol-card .marisol-tabla-detalle {
    width: 100% !important;
    margin: 0 !important;
    background: #fff;
    border-collapse: collapse !important;
    border-spacing: 0 !important;
}

.marisol-card .marisol-tabla-detalle thead th {
    background: #f7f4f0 !important;
    border: 0 !important;
    border-bottom: 1px solid #e9e1d9 !important;
    padding: 12px 15px !important;
}

.marisol-card .marisol-tabla-detalle tbody td {
    background: #fff;
    border: 0 !important;
    border-bottom: 1px solid #f0ece8 !important;
    padding: 12px 15px !important;
}

.marisol-card .marisol-tabla-detalle tbody tr:last-child td {
    border-bottom: 0 !important;
}

.marisol-card .marisol-tabla-detalle tbody tr:hover td {
    background: #fcfaf8 !important;
}
</style>
@stop
```