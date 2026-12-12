@extends('adminlte::page')

@section('title', 'Inventario inicial')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-boxes mr-2"></i> Inventario inicial
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra las existencias físicas con las que comienza el control de inventario.
            </p>
        </div>

        <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Volver al inventario
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>No se pudo completar el registro.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card marisol-card marisol-card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clipboard-list mr-2"></i> Existencias físicas por insumo
            </h3>
        </div>

        <div class="card-body">
            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-1"></i>
                Revisa las cantidades y los costos unitarios antes de guardar.
                El sistema registrará una entrada de inventario inicial por cada insumo.
            </div>

            @if($yaRegistrado)
                <div class="alert alert-warning">
                    <i class="fas fa-lock mr-1"></i>
                    El inventario inicial ya fue registrado. No se permite repetir esta operación.
                </div>
            @endif

            @if(count($faltantes) > 0)
                <div class="alert alert-danger">
                    <strong>No se puede registrar todavía.</strong>
                    No se encontraron estos insumos en la base de datos:
                    {{ implode(', ', $faltantes) }}.
                </div>
            @endif

            <form method="POST" action="{{ route('inventario.inicial.store') }}"
                  id="form-inventario-inicial">
                @csrf

                <div class="table-responsive">
                    <table class="table table-hover table-striped marisol-tabla">
                        <thead>
                            <tr>
                                <th>Insumo</th>
                                <th>Unidad</th>
                                <th class="text-right">Cantidad física</th>
                                <th class="text-right">Costo por unidad (S/)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($insumos as $insumo)
                                <tr>
                                    <td class="font-weight-bold">
                                        {{ $insumo->nombre }}
                                    </td>
                                    <td>
                                        {{ $insumo->unidadMedida->abreviatura
                                            ?? $insumo->unidadMedida->nombre
                                            ?? '—' }}
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="cantidades[{{ $insumo->id }}]"
                                               class="form-control text-right"
                                               min="0.0001"
                                               max="999999999"
                                               step="0.0001"
                                               required
                                               value="{{ old('cantidades.' . $insumo->id, $insumo->cantidad_inicial_sugerida) }}"
                                               {{ $yaRegistrado || count($faltantes) > 0 ? 'disabled' : '' }}>
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="costos[{{ $insumo->id }}]"
                                               class="form-control text-right"
                                               min="0"
                                               max="999999999"
                                               step="0.0001"
                                               required
                                               value="{{ old('costos.' . $insumo->id, number_format($insumo->costo_inicial_sugerido, 4, '.', '')) }}"
                                               {{ $yaRegistrado || count($faltantes) > 0 ? 'disabled' : '' }}>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No se encontraron insumos para el inventario inicial.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="form-group mt-3">
                    <label for="observacion">Observación del registro</label>
                    <textarea name="observacion"
                              id="observacion"
                              class="form-control"
                              rows="2"
                              maxlength="500"
                              placeholder="Ejemplo: Conteo físico de existencias al inicio del control de inventario."
                              {{ $yaRegistrado || count($faltantes) > 0 ? 'disabled' : '' }}>{{ old('observacion') }}</textarea>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Al confirmar, se actualizarán las existencias y los costos actuales.
                    También quedará registrado el movimiento y el usuario responsable.
                    Esta operación no representa una compra.
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit"
                            class="btn btn-primary"
                            {{ $yaRegistrado || count($faltantes) > 0 || $insumos->isEmpty() ? 'disabled' : '' }}>
                        <i class="fas fa-save mr-1"></i> Registrar inventario inicial
                    </button>
                </div>
            </form>
        </div>
    </div>

@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formulario = document.getElementById('form-inventario-inicial');

    if (!formulario) {
        return;
    }

    formulario.addEventListener('submit', function (event) {
        if (typeof Swal === 'undefined') {
            if (!confirm('¿Confirmas el registro del inventario inicial? Se actualizarán las existencias y los costos.')) {
                event.preventDefault();
            }
            return;
        }

        event.preventDefault();

        Swal.fire({
            title: '¿Registrar inventario inicial?',
            html: 'Se actualizarán las existencias y los costos de los cinco insumos. También se guardará el historial de movimientos y el usuario responsable.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, registrar',
            cancelButtonText: 'Revisar',
            reverseButtons: true,
            focusCancel: true,
            confirmButtonColor: '#c49a61',
            cancelButtonColor: '#6c757d'
        }).then(function (respuesta) {
            if (respuesta.isConfirmed) {
                formulario.submit();
            }
        });
    });
});
</script>
@stop