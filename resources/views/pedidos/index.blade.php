@extends('adminlte::page')

@section('title', 'Pedidos recibidos')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">
                <i class="fas fa-shopping-bag text-primary mr-2"></i>
                Pedidos recibidos
            </h1>
            <p class="text-muted mb-0">
                Administra y revisa los pedidos de tus clientes.
            </p>
        </div>
    </div>
@stop

@section('content')

<style>
    .pedidos-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,.06);
        overflow: hidden;
    }

    .pedidos-card .card-header {
        background: #fff;
        border-bottom: 1px solid #f0f0f0;
        padding: 18px 22px;
    }

    .pedidos-card .card-body {
        padding: 0;
    }

    .tabla-pedidos {
        margin-bottom: 0;
        min-width: 950px;
    }

    .tabla-pedidos thead th {
        background: #f8f9fc;
        color: #626b78;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        border-top: none;
        border-bottom: 1px solid #e9edf2;
        padding: 15px 12px;
        white-space: nowrap;
    }

    .tabla-pedidos tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        border-top: 1px solid #f0f2f5;
        color: #414957;
    }

    .tabla-pedidos tbody tr:hover {
        background: #fafbfe;
    }

    .pedido-codigo {
        color: #3454a1;
        font-weight: 700;
        white-space: nowrap;
    }

    .pedido-cliente {
        font-weight: 600;
        color: #343a40;
    }

    .pedido-total {
        font-weight: 700;
        color: #263b63;
        white-space: nowrap;
    }

    .estado-etiqueta {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        margin-bottom: 4px;
    }

    .estado-confirmado {
        background: #e4f5eb;
        color: #218653;
    }

    .estado-pedido-pendiente {
        background: #fff3d9;
        color: #a56b00;
    }

    .estado-pagado {
        background: #e2f4e9;
        color: #218653;
    }

    .estado-pago-pendiente {
        background: #fff3d9;
        color: #a56b00;
    }

    .estado-rechazado {
        background: #fde8e8;
        color: #bd3d3d;
    }

    .btn-revisar {
        border-radius: 7px;
        padding: 6px 13px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    .pedidos-vacio {
        padding: 55px 20px !important;
        color: #8490a0;
    }

    .pedidos-vacio i {
        font-size: 38px;
        color: #cbd2dc;
        margin-bottom: 12px;
    }

    @media (max-width: 767px) {
        .pedidos-card .card-header {
            padding: 15px;
        }
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="card pedidos-card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-clipboard-list text-primary mr-2"></i>
                Lista de pedidos
            </h3>
            <div class="text-muted small mt-1">
                Pedidos registrados por los clientes
            </div>
        </div>

        <span class="badge badge-light px-3 py-2 mt-2 mt-md-0">
            {{ $pedidos->total() }} pedidos registrados
        </span>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-hover tabla-pedidos">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Cliente</th>
                    <th>Fecha del pedido</th>
                    <th>Fecha de entrega</th>
                    <th>Entrega</th>
                    <th>Pago</th>
                    <th>Total</th>
                    <th>Estado del pedido</th>
                    <th>Estado del pago</th>
                    <th class="text-center">Acción</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pedidos as $pedido)
                    <tr>
                        <td>
                            <span class="pedido-codigo">
                                {{ $pedido->codigo }}
                            </span>
                        </td>

                        <td>
                            <div class="pedido-cliente">
                                {{ $pedido->cliente_nombre }}
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-phone-alt mr-1"></i>
                                {{ $pedido->cliente_celular ?: 'Sin celular' }}
                            </small>
                        </td>

                        <td>
                            <div>{{ $pedido->created_at?->format('d/m/Y') }}</div>
                            <small class="text-muted">
                                {{ $pedido->created_at?->format('h:i A') }}
                            </small>
                        </td>

                        <td>
                            {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'No indicada' }}
                        </td>

                        <td>
                            @if($pedido->tipo_entrega === 'delivery')
                                <span class="text-info">
                                    <i class="fas fa-motorcycle mr-1"></i> Delivery
                                </span>
                            @else
                                <span class="text-secondary">
                                    <i class="fas fa-store mr-1"></i> Recojo
                                </span>
                            @endif
                        </td>

                        <td>
                            {{ $pedido->modalidad_pago }}
                        </td>

                        <td>
                            <span class="pedido-total">
                                S/ {{ number_format((float) $pedido->total, 2) }}
                            </span>
                        </td>

                        <td>
                            @if($pedido->estado_pedido === 'confirmado')
                                <span class="estado-etiqueta estado-confirmado">
                                    <i class="fas fa-check mr-1"></i> Confirmado
                                </span>
                            @else
                                <span class="estado-etiqueta estado-pedido-pendiente">
                                    <i class="fas fa-clock mr-1"></i> Pendiente
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($pedido->estado_pago === 'pagado')
                                <span class="estado-etiqueta estado-pagado">
                                    <i class="fas fa-check-circle mr-1"></i> Pagado
                                </span>
                            @elseif($pedido->estado_pago === 'rechazado')
                                <span class="estado-etiqueta estado-rechazado">
                                    <i class="fas fa-times-circle mr-1"></i> Rechazado
                                </span>
                            @else
                                <span class="estado-etiqueta estado-pago-pendiente">
                                    <i class="fas fa-hourglass-half mr-1"></i> Pendiente
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('admin.pedidos.show', $pedido) }}"
                               class="btn btn-primary btn-sm btn-revisar">
                                <i class="fas fa-eye mr-1"></i> Revisar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center pedidos-vacio">
                            <i class="fas fa-shopping-basket d-block"></i>
                            <strong>No hay pedidos registrados</strong>
                            <div class="small mt-1">
                                Cuando tus clientes realicen pedidos, aparecerán aquí.
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pedidos->hasPages())
        <div class="card-footer bg-white">
            {{ $pedidos->links() }}
        </div>
    @endif
</div>

@stop