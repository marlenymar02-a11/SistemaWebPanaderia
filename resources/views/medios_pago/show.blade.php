@extends('adminlte::page')

@section('title', 'Detalle del medio de pago')

@section('content_header')
    <h1>Detalle del medio de pago</h1>
    <p class="text-muted mb-0">
        Información del medio de pago registrado.
    </p>
@stop

@section('content')

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-wallet mr-1"></i>
            {{ $medioPago->nombre }}
        </h3>

        <div class="card-tools">
            @if($medioPago->activo)
                <span class="badge badge-success">Activo</span>
            @else
                <span class="badge badge-secondary">Inactivo</span>
            @endif
        </div>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <th style="width: 30%">Código</th>
                    <td>{{ $medioPago->id }}</td>
                </tr>
                <tr>
                    <th>Nombre</th>
                    <td>{{ $medioPago->nombre }}</td>
                </tr>
                <tr>
                    <th>Estado</th>
                    <td>
                        @if($medioPago->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-secondary">Inactivo</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Pagos de compras registrados</th>
                    <td>{{ $cantidadPagos }}</td>
                </tr>
                <tr>
                    <th>Fecha de registro</th>
                    <td>{{ $medioPago->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Última actualización</th>
                    <td>{{ $medioPago->updated_at?->format('d/m/Y H:i') ?? '—' }}</td>
                </tr>
            </tbody>
        </table>

        @if($cantidadPagos > 0)
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle mr-1"></i>
                Este medio de pago tiene registros históricos. No se permite su eliminación definitiva.
            </div>
        @endif
    </div>

    <div class="card-footer">
        <a href="{{ route('medios-pago.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver al listado
        </a>

        @can('medios_pago.administrar')
            <a
                href="{{ route('medios-pago.edit', $medioPago) }}"
                class="btn btn-primary"
            >
                <i class="fas fa-edit mr-1"></i>
                Editar
            </a>
        @endcan
    </div>
</div>
@stop