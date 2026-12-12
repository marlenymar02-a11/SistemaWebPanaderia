@extends('adminlte::page')

@section('title', 'Pagos de compra')

@section('content_header')
    <h1>Pagos de compra</h1>
@stop

@section('content')
<div class="mb-3">
    <a href="{{ route('compras.show', $compra) }}" class="btn btn-default">
        <i class="fas fa-arrow-left"></i> Volver a la compra
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            Compra {{ $compra->codigo }} — {{ $compra->proveedor->razon_social }}
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <p class="text-muted mb-1">Total de compra</p>
                <h4>S/ {{ number_format($compra->total, 2) }}</h4>
            </div>
            <div class="col-md-4">
                <p class="text-muted mb-1">Total pagado</p>
                <h4 class="text-success">S/ {{ number_format($totalPagado, 2) }}</h4>
            </div>
            <div class="col-md-4">
                <p class="text-muted mb-1">Saldo pendiente</p>
                <h4 class="{{ $saldo > 0 ? 'text-danger' : 'text-success' }}">
                    S/ {{ number_format($saldo, 2) }}
                </h4>
            </div>
        </div>
    </div>
</div>

@if($compra->estado !== 'anulada' && $saldo > 0)
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Registrar pago</h3>
    </div>
    <form method="POST" action="{{ route('compras.pagos.store', $compra) }}">
        @csrf
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-4">
                    <label>Fecha de pago</label>
                    <input type="date" name="fecha_pago"
                        class="form-control" required
                        value="{{ old('fecha_pago', now()->format('Y-m-d')) }}">
                </div>

                <div class="col-md-4">
                    <label>Monto (S/)</label>
                    <input type="number" name="monto"
                        class="form-control" required min="0.01"
                        max="{{ number_format($saldo, 2, '.', '') }}"
                        step="0.01" value="{{ old('monto') }}"
                        placeholder="0.00">
                    <small class="text-muted">
                        Máximo permitido: S/ {{ number_format($saldo, 2) }}
                    </small>
                </div>

                <div class="col-md-4">
                    <label>Medio de pago</label>
                    <select name="medio_pago" class="form-control" required>
                        <option value="">Seleccionar</option>
                        @foreach($mediosPago as $medio)
                            <option
                                value="{{ $medio->nombre }}"
                                @selected(old('medio_pago') === $medio->nombre)
                            >
                                {{ $medio->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @if($mediosPago->isEmpty())
                        <small class="text-danger">
                            No hay medios activos. Configúralos en Administración.
                        </small>
                    @endif
                </div>

                <div class="col-md-6 mt-3">
                    <label>Referencia (opcional)</label>
                    <input type="text" name="referencia"
                        class="form-control" maxlength="100"
                        value="{{ old('referencia') }}"
                        placeholder="Número de operación">
                </div>

                <div class="col-md-6 mt-3">
                    <label>Observación (opcional)</label>
                    <input type="text" name="observacion"
                        class="form-control" maxlength="2000"
                        value="{{ old('observacion') }}"
                        placeholder="Detalle del pago">
                </div>
            </div>
        </div>
        <div class="card-footer text-right">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Registrar pago
            </button>
        </div>
    </form>
</div>
@endif

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Historial de pagos</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Medio</th>
                    <th>Referencia</th>
                    <th>Registrado por</th>
                    <th class="text-right">Monto</th>
                </tr>
            </thead>
            <tbody>
                @forelse($compra->pagos->sortByDesc('fecha_pago') as $pago)
                    <tr>
                        <td>{{ $pago->fecha_pago->format('d/m/Y') }}</td>
                        <td>
                            {{ $pago->medio_pago === 'yape' ? 'Yape' : 'Efectivo' }}
                        </td>
                        <td>{{ $pago->referencia ?: '—' }}</td>
                        <td>{{ $pago->usuario->name ?? 'Usuario no disponible' }}</td>
                        <td class="text-right">
                            S/ {{ number_format($pago->monto, 2) }}
                        </td>
                    </tr>
                    @if($pago->observacion)
                        <tr>
                            <td colspan="5" class="text-muted pt-0">
                                Observación: {{ $pago->observacion }}
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Esta compra todavía no tiene pagos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
