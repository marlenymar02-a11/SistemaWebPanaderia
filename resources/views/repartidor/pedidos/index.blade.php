@extends('adminlte::page')

@section('title', 'Mis entregas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold mb-1">Mis entregas</h1>
            <p class="text-muted mb-0">Pedidos asignados para reparto.</p>
        </div>
        <span class="badge badge-info p-2">
            {{ $pedidos->count() }} {{ $pedidos->count() === 1 ? 'pedido' : 'pedidos' }}
        </span>
    </div>
@stop

@section('content')
<style>
    .entrega-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 3px 14px rgba(0,0,0,.06);
        transition: transform .2s ease;
    }
    .entrega-card:hover { transform: translateY(-2px); }
    .entrega-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #f5eee5;
        color: #795548;
        font-size: 19px;
    }
    .dato-entrega { color: #6c757d; font-size: 13px; }
    .dato-entrega strong { color: #343a40; font-size: 14px; }
    .btn-entrega {
        background: #795548;
        border-color: #795548;
        color: white;
        border-radius: 8px;
    }
    .btn-entrega:hover { background: #604337; color: white; }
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

@if($pedidos->isEmpty())
    <div class="card entrega-card">
        <div class="card-body text-center py-5">
            <div class="entrega-icon mx-auto mb-3" style="width:64px;height:64px;font-size:26px;">
                <i class="fas fa-motorcycle"></i>
            </div>
            <h4 class="font-weight-bold">No tienes entregas asignadas</h4>
            <p class="text-muted mb-0">
                Cuando el administrador te asigne un pedido, aparecerá aquí.
            </p>
        </div>
    </div>
@else
    <div class="row">
        @foreach($pedidos as $pedido)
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

            <div class="col-12 col-lg-6">
                <div class="card entrega-card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <div class="entrega-icon mr-3">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <span class="text-muted small">Pedido</span>
                                    <h5 class="font-weight-bold mb-0">
                                        {{ $pedido->codigo }}
                                    </h5>
                                </div>
                            </div>
                            <span class="badge badge-{{ $estadoColor }} p-2">
                                {{ $estadoTexto }}
                            </span>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-2 dato-entrega">
                                <i class="fas fa-user mr-2"></i>
                                Cliente:
                                <strong>{{ $pedido->cliente_nombre }}</strong>
                            </div>

                            <div class="col-12 mb-2 dato-entrega">
                                <i class="fas fa-phone mr-2"></i>
                                Celular:
                                <strong>{{ $pedido->cliente_celular }}</strong>
                            </div>

                            <div class="col-12 mb-2 dato-entrega">
                                <i class="fas fa-calendar mr-2"></i>
                                Fecha:
                                <strong>{{ $pedido->fecha_entrega?->format('d/m/Y') }}</strong>
                            </div>

                            <div class="col-12 mb-2 dato-entrega">
                                <i class="fas fa-clock mr-2"></i>
                                Hora de entrega:
                                <strong>
                                    {{ $horaEntrega ? substr((string) $horaEntrega, 0, 5) : 'Por coordinar' }}
                                </strong>
                            </div>

                            <div class="col-12 mb-3 dato-entrega">
                                <i class="fas fa-map-marker-alt mr-2"></i>
                                Dirección:
                                <strong>{{ $pedido->direccion_entrega ?: 'No especificada' }}</strong>
                            </div>
                        </div>

                        <a href="{{ route('repartidor.pedidos.show', $pedido) }}"
                           class="btn btn-entrega btn-block">
                            Ver detalle de entrega
                            <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@stop