@extends('adminlte::page')

@section('title', 'Detalle de entrega')

@section('content_header')
    <div class="d-flex align-items-center">
        <a href="{{ route('repartidor.pedidos.index') }}"
           class="btn btn-light mr-3">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="font-weight-bold mb-0">Detalle de entrega</h1>
            <p class="text-muted mb-0">Pedido {{ $pedido->codigo }}</p>
        </div>
    </div>
@stop

@section('content')
<style>
    .detalle-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(0,0,0,.06);
    }
    .dato-label {
        color: #888;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 3px;
    }
    .dato-valor {
        color: #343a40;
        font-weight: 600;
        overflow-wrap: anywhere;
    }
    .seccion-titulo {
        font-weight: 700;
        color: #604337;
        font-size: 16px;
    }
    .btn-accion {
        border-radius: 9px;
        padding: 12px;
        font-weight: 600;
    }
    .btn-cafe {
        background: #795548;
        border-color: #795548;
        color: white;
    }
    .btn-cafe:hover { background: #604337; color: white; }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

@php
    $horaEntrega = $pedido->hora_entrega_acordada
        ?: $pedido->hora_entrega_solicitada;

    $estadoTexto = [
        'pendiente_preparacion' => 'Pendiente de preparación',
        'listo_despacho' => 'Listo para despacho',
        'en_camino' => 'En camino',
        'entregado' => 'Entregado',
    ][$pedido->estado_entrega] ?? 'Pendiente';

    $estadoColor = [
        'pendiente_preparacion' => 'secondary',
        'listo_despacho' => 'warning',
        'en_camino' => 'primary',
        'entregado' => 'success',
    ][$pedido->estado_entrega] ?? 'secondary';
@endphp

<div class="row">
    <div class="col-lg-8">
        <div class="card detalle-card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                    <h5 class="font-weight-bold mb-2">
                        <i class="fas fa-user-circle mr-2 text-muted"></i>
                        Información del cliente
                    </h5>
                    <span class="badge badge-{{ $estadoColor }} p-2">
                        {{ $estadoTexto }}
                    </span>
                </div>

                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <div class="dato-label">Nombre del cliente</div>
                        <div class="dato-valor">{{ $pedido->cliente_nombre }}</div>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <div class="dato-label">Celular de contacto</div>
                        <div class="dato-valor">
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $pedido->cliente_celular) }}">
                                <i class="fas fa-phone mr-1"></i>
                                {{ $pedido->cliente_celular }}
                            </a>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <div class="dato-label">Dirección de entrega</div>
                        <div class="dato-valor">
                            <i class="fas fa-map-marker-alt text-danger mr-1"></i>
                            {{ $pedido->direccion_entrega ?: 'No especificada' }}
                        </div>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <div class="dato-label">Fecha de entrega</div>
                        <div class="dato-valor">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $pedido->fecha_entrega?->format('d/m/Y') }}
                        </div>
                    </div>

                    <div class="col-sm-6 mb-3">
                        <div class="dato-label">Hora de entrega</div>
                        <div class="dato-valor">
                            <i class="fas fa-clock mr-1"></i>
                            {{ $horaEntrega ? substr((string) $horaEntrega, 0, 5) : 'Por coordinar' }}
                        </div>
                        @if($pedido->hora_entrega_acordada)
                            <small class="text-success">Hora acordada con el administrador</small>
                        @else
                            <small class="text-muted">Hora solicitada por el cliente</small>
                        @endif
                    </div>

                    @if($pedido->observaciones)
                        <div class="col-12 mb-2">
                            <div class="dato-label">Observaciones</div>
                            <div class="dato-valor">{{ $pedido->observaciones }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card detalle-card mb-3">
            <div class="card-body">
                <h5 class="seccion-titulo mb-3">
                    <i class="fas fa-shopping-basket mr-2"></i>
                    Productos del pedido
                </h5>

                @foreach($pedido->detalles as $detalle)
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <div class="font-weight-bold">
                                {{ $detalle->producto_nombre }}
                            </div>
                            <small class="text-muted">
                                Cantidad: {{ rtrim(rtrim((string) $detalle->cantidad, '0'), '.') }}
                                {{ $detalle->unidad_medida }}
                            </small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card detalle-card">
            <div class="card-body">
                <h5 class="seccion-titulo mb-3">
                    <i class="fas fa-motorcycle mr-2"></i>
                    Estado de entrega
                </h5>

                @if($pedido->estado_entrega === 'pendiente_preparacion')
                    <div class="alert alert-secondary">
                        El pedido todavía está en preparación. Espera a que el administrador lo marque como listo para despacho.
                    </div>
                @elseif($pedido->estado_entrega === 'listo_despacho')
                    <div class="alert alert-warning">
                        El pedido está listo. Puedes iniciar la entrega cuando recibas el pedido.
                    </div>

                    <form method="POST"
                          action="{{ route('repartidor.pedidos.estado', $pedido) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado_entrega" value="en_camino">

                        <button type="submit" class="btn btn-cafe btn-block btn-accion">
                            <i class="fas fa-motorcycle mr-2"></i>
                            Iniciar entrega
                        </button>
                    </form>
                @elseif($pedido->estado_entrega === 'en_camino')
    <div class="alert alert-primary">
        La entrega está en curso. Cuando hayas entregado el pedido, registra la constancia.
    </div>

    <form method="POST"
          action="{{ route('repartidor.pedidos.estado', $pedido) }}"
          enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <input type="hidden" name="estado_entrega" value="entregado">

        <div class="form-group">
            <label for="foto_entrega">
                Fotografía de constancia <span class="text-danger">*</span>
            </label>

            <input
                type="file"
                name="foto_entrega"
                id="foto_entrega"
                class="form-control-file"
                accept="image/jpeg,image/png,image/webp"
                capture="environment"
                required
            >

            <small class="form-text text-muted">
                Adjunta una fotografía clara de la entrega. Máximo 5 MB.
            </small>

            @error('foto_entrega')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="recibido_por">
                Nombre de quien recibió <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                name="recibido_por"
                id="recibido_por"
                class="form-control"
                maxlength="150"
                value="{{ old('recibido_por') }}"
                placeholder="Nombre de la persona que recibió el pedido"
                required
            >

            @error('recibido_por')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="observacion_entrega">Observación (opcional)</label>

            <textarea
                name="observacion_entrega"
                id="observacion_entrega"
                class="form-control"
                rows="2"
                maxlength="1000"
                placeholder="Algún detalle adicional de la entrega"
            >{{ old('observacion_entrega') }}</textarea>

            @error('observacion_entrega')
                <small class="text-danger d-block">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-success btn-block btn-accion">
            <i class="fas fa-check-circle mr-2"></i>
            Registrar constancia y confirmar entrega
        </button>
    </form>
@elseif($pedido->estado_entrega === 'entregado')
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check-circle mr-1"></i>
                        Este pedido ya fue entregado.
                    </div>
                @endif
            </div>
        </div>

        <a href="{{ route('repartidor.pedidos.index') }}"
           class="btn btn-light btn-block mt-3">
            <i class="fas fa-list mr-1"></i>
            Volver a mis entregas
        </a>
    </div>
</div>
@stop