@extends('adminlte::page')

@section('title', 'Detalle del pedido')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">Detalle del pedido</h1>
            <p class="text-muted mb-0">Pedido {{ $pedido->codigo }}</p>
        </div>
        <a href="{{ route('admin.pedidos.index') }}" class="btn btn-outline-secondary mt-2">
            <i class="fas fa-arrow-left mr-1"></i> Volver a pedidos
        </a>
    </div>
@stop

@section('css')
<style>
    .pedido-card {
        border: 0;
        border-radius: 12px;
        box-shadow: 0 3px 15px rgba(0,0,0,.055);
        margin-bottom: 22px;
        overflow: hidden;
    }
    .pedido-card .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f3;
        padding: 16px 20px;
    }
    .pedido-card .card-title {
        font-weight: 700;
        color: #343a40;
        font-size: 16px;
    }
    .pedido-card .card-body {
        padding: 20px;
    }
    .dato-label {
        color: #89929c;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin-bottom: 4px;
    }
    .dato-valor {
        color: #343a40;
        font-weight: 600;
        margin-bottom: 17px;
        overflow-wrap: anywhere;
    }
    .total-pedido {
        background: #f7f9fc;
        border-radius: 10px;
        padding: 16px;
    }
    .total-pedido .importe {
        font-size: 27px;
        font-weight: 800;
        color: #21865a;
    }
    .pedido-card .table thead th {
        background: #f7f9fc;
        color: #657080;
        border-top: 0;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .pedido-card .table td {
        vertical-align: middle;
    }
    .estado-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }
    .estado-pendiente { background: #fff3cd; color: #856404; }
    .estado-confirmado, .estado-pagado { background: #d4edda; color: #155724; }
    .estado-rechazado { background: #f8d7da; color: #721c24; }
    .estado-otro { background: #e9ecef; color: #495057; }
    .pago-item {
        border: 1px solid #edf0f3;
        border-radius: 10px;
        padding: 17px;
        margin-bottom: 15px;
    }
    .pago-item:last-child { margin-bottom: 0; }
    .accion-revision {
        background: #fffaf0;
        border: 1px solid #f4e4bd;
        border-radius: 9px;
        padding: 16px;
    }
    @media (max-width: 576px) {
        .pedido-card .card-body { padding: 15px; }
        .total-pedido .importe { font-size: 23px; }
    }
</style>
@stop

@section('content')
    <div class="row">
        <div class="col-lg-7">
            <div class="card pedido-card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-circle text-primary mr-2"></i>
                        Información del cliente
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="dato-label">Nombre del cliente</div>
                            <div class="dato-valor">{{ $pedido->cliente_nombre }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dato-label">Celular</div>
                            <div class="dato-valor">{{ $pedido->cliente_celular }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dato-label">Tipo de entrega</div>
                            <div class="dato-valor">
                                @if($pedido->tipo_entrega === 'delivery')
                                    <i class="fas fa-motorcycle text-primary mr-1"></i> Delivery
                                @else
                                    <i class="fas fa-store text-success mr-1"></i> Recojo en panadería
                                @endif
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dato-label">Fecha de entrega</div>
                            <div class="dato-valor">
                                {{ $pedido->fecha_entrega?->format('d/m/Y') ?? 'No especificada' }}
                            </div>
                        </div>
                        @if($pedido->direccion_entrega)
                            <div class="col-12">
                                <div class="dato-label">Dirección de entrega</div>
                                <div class="dato-valor">{{ $pedido->direccion_entrega }}</div>
                            </div>
                        @endif
                        <div class="col-sm-6">
                            <div class="dato-label">Modalidad de pago</div>
                            <div class="dato-valor">{{ $pedido->modalidad_pago }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dato-label">Fecha del pedido</div>
                            <div class="dato-valor">
                                {{ $pedido->created_at?->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        @if($pedido->observaciones)
                            <div class="col-12">
                                <div class="dato-label">Observaciones del cliente</div>
                                <div class="alert alert-light border mb-0">
                                    {{ $pedido->observaciones }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card pedido-card">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-receipt text-success mr-2"></i>
                        Resumen del pedido
                    </h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <strong>S/ {{ number_format((float) $pedido->subtotal, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Costo de entrega</span>
                        <strong>S/ {{ number_format((float) $pedido->costo_entrega, 2) }}</strong>
                    </div>

                    <div class="total-pedido mb-3">
                        <div class="dato-label">Total del pedido</div>
                        <div class="importe">
                            S/ {{ number_format((float) $pedido->total, 2) }}
                        </div>
                    </div>

                    <div class="dato-label">Estado del pedido</div>
                    <div class="mb-3">
                        <span class="estado-badge
                            {{ $pedido->estado_pedido === 'pendiente' ? 'estado-pendiente' : ($pedido->estado_pedido === 'confirmado' ? 'estado-confirmado' : 'estado-otro') }}">
                            {{ ucfirst($pedido->estado_pedido) }}
                        </span>
                    </div>

                    @if($pedido->estado_pedido === 'pendiente')
                        <form method="POST"
                            action="{{ route('admin.pedidos.confirmar', $pedido) }}"
                            class="mb-3 formulario-confirmacion"
                            data-swal-title="¿Confirmar pedido?"
                            data-swal-text="Se verificará el adelanto y se confirmará el pedido."
                            data-swal-icon="question"
                            data-swal-confirm="Sí, confirmar">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-check-circle mr-1"></i>
                                Confirmar pedido
                            </button>
                        </form>
                    @elseif($pedido->estado_pedido === 'confirmado')
                        <div class="alert alert-success py-2">
                            <i class="fas fa-check-circle mr-1"></i>
                            Pedido confirmado por el administrador.
                        </div>
                    @endif

                    <hr>

                    <div class="dato-label">Estado del pago</div>
                    <div class="mb-3">
                        <span class="estado-badge
                            {{ $pedido->estado_pago === 'pendiente' ? 'estado-pendiente' : ($pedido->estado_pago === 'pagado' ? 'estado-pagado' : ($pedido->estado_pago === 'rechazado' ? 'estado-rechazado' : 'estado-otro')) }}">
                            {{ ucfirst($pedido->estado_pago) }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Adelanto requerido</span>
                        <strong>S/ {{ number_format((float) $pedido->adelanto_requerido, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Monto pagado</span>
                        <strong class="text-success">S/ {{ number_format((float) $pedido->monto_pagado, 2) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Saldo pendiente</span>
                        <strong class="text-danger">S/ {{ number_format((float) $pedido->saldo_pendiente, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($pedido->tipo_entrega === 'recojo'
        && $pedido->estado_pedido === 'confirmado'
        && $pedido->estado_entrega === 'pendiente_preparacion')
        <div class="card pedido-card">
            <div class="card-body">
                <h5 class="font-weight-bold mb-3">
                    <i class="fas fa-tasks text-success mr-1"></i>
                    Preparación del pedido
                </h5>

                <p class="text-muted">
                    Cuando el pedido esté preparado, puedes marcarlo como listo para recoger.
                </p>

                <form method="POST"
                    action="{{ route('admin.pedidos.estado-entrega', $pedido) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado_entrega" value="listo_despacho">

                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-check-circle mr-1"></i>
                        Marcar como listo para recoger
                    </button>
                </form>
            </div>
        </div>
    @elseif($pedido->tipo_entrega === 'recojo'
        && $pedido->estado_pedido === 'confirmado'
        && $pedido->estado_entrega === 'listo_despacho')
        <div class="card pedido-card">
            <div class="card-body">
                <div class="alert alert-info mb-0">
                    <i class="fas fa-store mr-1"></i>
                    El pedido está listo para recoger en la panadería.
                    El cliente puede completar el pago pendiente al recogerlo, si corresponde.
                </div>

                <form method="POST"
                    action="{{ route('admin.pedidos.estado-entrega', $pedido) }}"
                    class="mt-3"
                    onsubmit="var formulario = this; event.preventDefault(); Swal.fire({ icon: 'question', title: '¿Confirmar entrega?', text: 'Confirma únicamente si el cliente ya recibió todos sus productos.', showCancelButton: true, confirmButtonText: 'Sí, confirmar entrega', cancelButtonText: 'Cancelar', confirmButtonColor: '#6b3e2e', cancelButtonColor: '#6c757d' }).then(function(resultado) { if (resultado.isConfirmed) formulario.submit(); }); return false;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado_entrega" value="entregado">

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle mr-1"></i>
                        Confirmar entrega al cliente
                    </button>
                </form>
            </div>
        </div>
    @endif
    @if($pedido->tipo_entrega === 'delivery')
        <div class="card pedido-card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-motorcycle text-primary mr-2"></i>
                    Gestión de entrega delivery
                </h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="dato-label">Hora solicitada por el cliente</div>
                        <div class="dato-valor">
                            {{ $pedido->hora_entrega_solicitada
                                ? substr((string) $pedido->hora_entrega_solicitada, 0, 5)
                                : 'No especificada' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="dato-label">Hora acordada con el cliente</div>
                        <div class="dato-valor">
                            {{ $pedido->hora_entrega_acordada
                                ? substr((string) $pedido->hora_entrega_acordada, 0, 5)
                                : 'Pendiente de coordinación' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="dato-label">Repartidor asignado</div>
                        <div class="dato-valor">
                            @if($pedido->repartidor)
                                <i class="fas fa-user-check text-success mr-1"></i>
                                {{ $pedido->repartidor->name }}
                            @else
                                <span class="text-muted">Todavía no hay repartidor asignado.</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="dato-label">Estado de la entrega</div>
                        <div class="dato-valor">
                            @if($pedido->estado_entrega === 'pendiente_preparacion')
                                <span class="badge badge-warning">Pendiente de preparación</span>
                            @elseif($pedido->estado_entrega === 'listo_despacho')
                                <span class="badge badge-info">Listo para despacho</span>
                            @elseif($pedido->estado_entrega === 'en_camino')
                                <span class="badge badge-primary">En camino</span>
                            @elseif($pedido->estado_entrega === 'entregado')
                                <span class="badge badge-success">Entregado</span>
                            @else
                                <span class="badge badge-secondary">{{ $pedido->estado_entrega }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if($pedido->estado_pedido !== 'confirmado')
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Debes confirmar el pedido antes de asignar un repartidor o gestionar su entrega.
                    </div>
                @elseif($pedido->estado_entrega !== 'en_camino' && $pedido->estado_entrega !== 'entregado')
                    <hr>

                    <h5 class="font-weight-bold mb-3">
                        <i class="fas fa-user-plus text-primary mr-1"></i>
                        Asignación de repartidor
                    </h5>

                    @if($repartidores->isEmpty())
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            No hay repartidores activos registrados. Primero debes habilitar un usuario con el rol de repartidor.
                        </div>
                    @else
                        <form method="POST"
                            action="{{ route('admin.pedidos.repartidor.asignar', $pedido) }}">
                            @csrf
                            @method('PATCH')

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="repartidor_id">Seleccionar repartidor</label>
                                    <select name="repartidor_id" id="repartidor_id"
                                        class="form-control" required>
                                        <option value="">Selecciona un repartidor</option>
                                        @foreach($repartidores as $repartidor)
                                            <option value="{{ $repartidor->id }}"
                                                {{ (string) old('repartidor_id', $pedido->repartidor_id) === (string) $repartidor->id ? 'selected' : '' }}>
                                                {{ $repartidor->name }}
                                                {{ $repartidor->tiene_entrega_en_curso ? '(Con entrega en curso)' : '(Disponible)' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="hora_entrega_acordada">Hora acordada (opcional)</label>
                                    <input type="time"
                                        name="hora_entrega_acordada"
                                        id="hora_entrega_acordada"
                                        class="form-control"
                                        value="{{ old('hora_entrega_acordada', $pedido->hora_entrega_acordada ? substr((string) $pedido->hora_entrega_acordada, 0, 5) : '') }}">
                                    <small class="form-text text-muted">
                                        Registra aquí la hora coordinada con el cliente.
                                    </small>
                                </div>
                            </div>

                            @if($repartidores->contains('tiene_entrega_en_curso', true))
                                <div class="alert alert-info py-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Algunos repartidores tienen una entrega en curso. Puedes asignarles este pedido si su entrega está programada para un horario posterior.
                                </div>
                            @endif

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-motorcycle mr-1"></i>
                                {{ $pedido->repartidor_id ? 'Actualizar asignación' : 'Asignar repartidor' }}
                            </button>
                        </form>
                    @endif
                @endif

                @if($pedido->estado_pedido === 'confirmado' && $pedido->estado_entrega !== 'entregado')
                    <hr>

                    @if($pedido->estado_entrega === 'pendiente_preparacion')
                        <h5 class="font-weight-bold mb-3">
                            <i class="fas fa-tasks text-success mr-1"></i>
                            Preparación del pedido
                        </h5>

                        <form method="POST"
                            action="{{ route('admin.pedidos.estado-entrega', $pedido) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado_entrega" value="listo_despacho">

                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-check-circle mr-1"></i>
                                {{ $pedido->tipo_entrega === 'recojo' ? 'Marcar como listo para recoger' : 'Marcar como listo para despacho' }}
                            </button>
                        </form>

                    @elseif($pedido->estado_entrega === 'listo_despacho')
                        <div class="alert alert-info mb-0">
                            @if($pedido->tipo_entrega === 'recojo')
                                <i class="fas fa-store mr-1"></i>
                                El pedido está listo para recoger en la panadería.
                                El cliente puede acercarse para recogerlo y completar el pago pendiente, si corresponde.
                            @else
                                <i class="fas fa-motorcycle mr-1"></i>
                                El pedido está listo para despacho.
                                El responsable asignado puede iniciar la entrega desde el módulo Repartidor.
                            @endif
                        </div>

                    @elseif($pedido->estado_entrega === 'en_camino')
                        <div class="alert alert-primary mb-0">
                            <i class="fas fa-truck mr-1"></i>
                            La entrega está en curso.
                            La confirmación debe registrarla el responsable asignado desde el módulo Repartidor, con su fotografía y los datos de recepción.
                        </div>
                    @endif

                @elseif($pedido->estado_entrega === 'entregado')
                    <hr>

                    <h5 class="font-weight-bold mb-3 text-success">
                        <i class="fas fa-clipboard-check mr-1"></i>
                        Constancia de entrega
                    </h5>

                    <div class="alert alert-success">
                        <i class="fas fa-check-circle mr-1"></i>
                        Este pedido fue entregado y la confirmación quedó registrada.
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="dato-label">Recibido por</div>
                            <div class="dato-valor">
                                {{ $pedido->recibido_por ?: 'No registrado' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="dato-label">Confirmado por (cuenta del sistema)</div>
                            <div class="dato-valor">
                                {{ $pedido->entregadoPor?->name ?? 'No registrado' }}
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="dato-label">Fecha y hora de entrega</div>
                            <div class="dato-valor">
                                {{ $pedido->entregado_en?->format('d/m/Y h:i A') ?? 'No registrada' }}
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="dato-label">Observación</div>
                            <div class="dato-valor">
                                {{ $pedido->observacion_entrega ?: 'Sin observaciones' }}
                            </div>
                        </div>

                        @if($pedido->constancia_entrega_archivo)
                            <div class="col-md-12">
                                <div class="dato-label mb-2">Fotografía de constancia</div>
                                <a href="{{ asset('storage/' . $pedido->constancia_entrega_archivo) }}"
                                    target="_blank" rel="noopener">
                                    <img
                                        src="{{ asset('storage/' . $pedido->constancia_entrega_archivo) }}"
                                        alt="Fotografía de constancia de entrega"
                                        class="img-fluid rounded"
                                        style="max-width: 420px; max-height: 320px; object-fit: contain;">
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif
    @if($pedido->tipo_entrega === 'recojo' && $pedido->estado_entrega === 'entregado')
    <div class="card pedido-card border-success mb-3">
        <div class="card-header">
            <h3 class="card-title mb-0 text-success">
                <i class="fas fa-clipboard-check mr-2"></i>
                Constancia de entrega - recojo
            </h3>
        </div>
        <div class="card-body">
            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-1"></i>
                Pedido entregado correctamente. La confirmación quedó registrada.
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="dato-label">Estado de entrega</div>
                    <div class="dato-valor">
                        <span class="badge badge-success">ENTREGADO</span>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="dato-label">Recibido por</div>
                    <div class="dato-valor">
                        {{ $pedido->recibido_por ?: 'No registrado' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="dato-label">Confirmado por</div>
                    <div class="dato-valor">
                        {{ $pedido->entregadoPor?->name ?? 'No registrado' }}
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="dato-label">Fecha y hora de entrega</div>
                    <div class="dato-valor">
                        {{ $pedido->entregado_en?->format('d/m/Y h:i A') ?? 'No registrada' }}
                    </div>
                </div>

                <div class="col-md-12 mb-3">
                    <div class="dato-label">Observación</div>
                    <div class="dato-valor">
                        {{ $pedido->observacion_entrega ?: 'Sin observaciones' }}
                    </div>
                </div>

                @if($pedido->constancia_entrega_archivo)
                    <div class="col-md-12">
                        <div class="dato-label mb-2">Fotografía de constancia</div>
                        <a href="{{ asset('storage/' . $pedido->constancia_entrega_archivo) }}"
                           target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $pedido->constancia_entrega_archivo) }}"
                                 alt="Fotografía de constancia de entrega"
                                 class="img-fluid rounded"
                                 style="max-width: 420px; max-height: 320px; object-fit: contain;">
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
<div class="card pedido-card">
        <div class="card-header">
            <h3 class="card-title mb-0">
                <i class="fas fa-bread-slice text-warning mr-2"></i>
                Productos solicitados
            </h3>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-right">Precio unitario</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedido->detalles as $detalle)
                        <tr>
                            <td class="font-weight-bold">{{ $detalle->producto_nombre }}</td>
                            <td class="text-center">
                                {{ number_format((float) $detalle->cantidad, 3) }}
                                {{ $detalle->unidad_medida }}
                            </td>
                            <td class="text-right">
                                S/ {{ number_format((float) $detalle->precio_unitario, 2) }}
                            </td>
                            <td class="text-right font-weight-bold">
                                S/ {{ number_format((float) $detalle->subtotal, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No hay productos registrados en este pedido.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($saldoDisponibleRegistro > 0 && $mediosPago->isNotEmpty())
        <div class="card pedido-card">
            <div class="card-header">
                <h3 class="card-title mb-0">
                    <i class="fas fa-plus-circle text-success mr-2"></i>
                    Registrar nuevo pago o abono
                </h3>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    Saldo disponible para registrar (descontando Yape pendiente de revision):
                    <strong>S/ {{ number_format((float) $saldoDisponibleRegistro, 2) }}</strong>
                </div>

                <form method="POST"
                    action="{{ route('admin.pedidos.pagos.store', $pedido) }}"
                    enctype="multipart/form-data"
                    class="formulario-confirmacion"
                    data-swal-title="¿Registrar este pago?"
                    data-swal-text="Verifica el importe y el medio de pago antes de continuar."
                    data-swal-icon="question"
                    data-swal-confirm="Sí, registrar pago">
                    @csrf

                    <div class="form-group">
                        <label for="medio_pago_id">Medio de pago</label>
                        <select name="medio_pago_id" id="medio_pago_id"
                                class="form-control" required>
                            <option value="">Seleccionar medio de pago</option>
                            @foreach($mediosPago as $medio)
                                <option value="{{ $medio->id }}"
                                    {{ old('medio_pago_id') == $medio->id ? 'selected' : '' }}>
                                    {{ $medio->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="monto">Importe recibido o abonado (S/)</label>
                        <input type="number" name="monto" id="monto"
                               class="form-control" min="0.01"
                               max="{{ number_format((float) $saldoDisponibleRegistro, 2, '.', '') }}"
                               step="0.01" value="{{ old('monto') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="referencia">Referencia (opcional)</label>
                        <input type="text" name="referencia" id="referencia"
                               class="form-control" maxlength="100"
                               value="{{ old('referencia') }}"
                               placeholder="Numero de operacion u observacion">
                    </div>

                    <div class="form-group">
                        <label for="comprobante">Comprobante de Yape</label>
                        <input type="file" name="comprobante" id="comprobante"
                               class="form-control-file"
                               accept=".jpg,.jpeg,.png,.webp">
                        <small class="form-text text-muted">
                            Obligatorio cuando el medio de pago sea Yape.
                            Imagenes de hasta 5 MB.
                        </small>
                    </div>

                    <button type="submit" class="btn btn-success">                    
                        <i class="fas fa-save mr-1"></i>
                        Registrar pago
                    </button>
                </form>
            </div>
        </div>
    @endif
    <div class="card pedido-card">
        <div class="card-header">
            <h3 class="card-title mb-0">
                <i class="fas fa-money-check-alt text-warning mr-2"></i>
                Revisión de pagos
            </h3>
        </div>
        <div class="card-body">
            @forelse($pedido->pagos as $pago)
                <div class="pago-item">
                    <div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
                        <div>
                            <h5 class="font-weight-bold mb-1">
                                {{ $pago->medioPago?->nombre ?? $pago->tipo_pago }}
                            </h5>
                            <span class="text-muted small">
                                Registro de pago #{{ $pago->id }}
                            </span>
                        </div>
                        <span class="estado-badge
                            {{ $pago->estado === 'pendiente' ? 'estado-pendiente' : ($pago->estado === 'confirmado' ? 'estado-confirmado' : ($pago->estado === 'rechazado' ? 'estado-rechazado' : 'estado-otro')) }}">
                            {{ ucfirst($pago->estado) }}
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-sm-6">
                            <div class="dato-label">Monto</div>
                            <div class="dato-valor">
                                S/ {{ number_format((float) $pago->monto, 2) }}
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="dato-label">Fecha de confirmación</div>
                            <div class="dato-valor">
                                {{ $pago->pagado_en?->format('d/m/Y H:i') ?? 'Pendiente de confirmación' }}
                            </div>
                        </div>
                        @if($pago->referencia)
                            <div class="col-12">
                                <div class="dato-label">Referencia</div>
                                <div class="dato-valor">{{ $pago->referencia }}</div>
                            </div>
                        @endif
                    </div>

                    @if($pago->comprobante_archivo)
    @php($extensionComprobante = strtolower(pathinfo($pago->comprobante_archivo, PATHINFO_EXTENSION)))

    @if(in_array($extensionComprobante, ['jpg', 'jpeg', 'png', 'webp'], true))
        <div class="mb-3">
            <div class="dato-label mb-2">Imagen del comprobante de pago</div>

            <a href="{{ route('admin.pedidos.comprobante', [$pedido, $pago]) }}"
               target="_blank"
               rel="noopener"
               title="Ampliar comprobante">
                <img
                    src="{{ route('admin.pedidos.comprobante', [$pedido, $pago]) }}"
                    alt="Comprobante de pago Yape"
                    loading="lazy"
                    style="display:block; max-width:320px; width:100%; max-height:420px; object-fit:contain; object-position:left center; border:1px solid #dee2e6; border-radius:10px; padding:5px; background:#fff; cursor:zoom-in;">
            </a>

            <small class="text-muted d-block mt-2">
                <i class="fas fa-search-plus mr-1"></i>
                Haz clic en la imagen para verla en tamaño completo.
            </small>
        </div>
    @endif

    <a href="{{ route('admin.pedidos.comprobante', [$pedido, $pago]) }}"
       target="_blank" rel="noopener"
       class="btn btn-outline-primary btn-sm mb-3">
        <i class="fas fa-file-image mr-1"></i>
        Ver comprobante
    </a>
@else
    <p class="text-muted small mb-3">
        <i class="fas fa-info-circle mr-1"></i>
        Este pago no tiene comprobante adjunto.
    </p>
@endif

                    @if($pago->tipo_pago === 'Yape'
                        && $pago->estado === 'pendiente'
                        && $pago->comprobante_archivo)

                        <div class="accion-revision">
                            <p class="font-weight-bold mb-3">
                                Verifica que el dinero haya llegado a tu cuenta de Yape antes de confirmar.
                            </p>

                            <form method="POST"
                                action="{{ route('admin.pedidos.pago.confirmar', [$pedido, $pago]) }}"
                                class="mb-3 formulario-confirmacion"
                                data-swal-title="¿Confirmar pago Yape?"
                                data-swal-text="Confirma únicamente si verificaste que el dinero llegó a tu cuenta."
                                data-swal-icon="question"
                                data-swal-confirm="Sí, confirmar pago">                            
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check mr-1"></i>
                                    Confirmar pago
                                </button>
                            </form>

                            <form method="POST"
                                action="{{ route('admin.pedidos.pago.rechazar', [$pedido, $pago]) }}"
                                class="formulario-confirmacion"
                                data-swal-title="¿Rechazar este pago?"
                                data-swal-text="Se rechazará el comprobante. Verifica que el motivo esté correctamente escrito."
                                data-swal-icon="warning"
                                data-swal-confirm="Sí, rechazar pago">                            
                                @csrf
                                @method('PATCH')
                                <label for="observacion">Motivo del rechazo</label>
                                <textarea id="observacion" name="observacion"
                                          class="form-control mb-2" rows="2"
                                          maxlength="1000" required></textarea>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-times mr-1"></i>
                                    Rechazar pago
                                </button>
                            </form>
                        </div>
                    @elseif($pago->estado === 'rechazado' && $pago->observacion)
                        <div class="alert alert-danger mb-0">
                            <strong>Motivo del rechazo:</strong>
                            {{ $pago->observacion }}
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="fas fa-wallet fa-2x mb-2"></i>
                    <p class="mb-0">No hay pagos registrados para este pedido.</p>
                </div>
            @endforelse
        </div>
    </div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.formulario-confirmacion').forEach(function (formulario) {

        formulario.addEventListener('submit', function (event) {

            event.preventDefault();

            Swal.fire({
                title: formulario.dataset.swalTitle || '¿Estás seguro?',
                text: formulario.dataset.swalText || 'Confirma esta acción.',
                icon: formulario.dataset.swalIcon || 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#6c757d',
                confirmButtonText: formulario.dataset.swalConfirm || 'Sí, continuar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            }).then(function (resultado) {

                if (resultado.isConfirmed) {
                    formulario.submit();
                }

            });

        });

    });

});
</script>
@stop