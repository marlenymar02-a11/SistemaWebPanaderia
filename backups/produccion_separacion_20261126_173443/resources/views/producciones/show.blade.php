@extends('adminlte::page')

@section('title', 'Detalle de producción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold">Detalle de producción</h1>
            <p class="text-muted mb-0">Consulta los ingredientes, resultados y movimientos de inventario.</p>
        </div>

        <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
    </div>
@stop

@section('content')
    @php
        $unidadProducto = $produccion->producto->unidadMedida->abreviatura ?? 'unid.';
        $cantidadBuena = $produccion->estado === 'finalizada'
            ? (float) $produccion->cantidad_elaborada - (float) $produccion->cantidad_defectuosa
            : null;
    @endphp

    <div class="card">
        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>No se pudo finalizar la producción.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="d-flex justify-content-between align-items-start flex-wrap">
                <div>
                    <h4 class="font-weight-bold">{{ $produccion->codigo }}</h4>
                    <p class="text-muted mb-1">
                        Registrada el {{ $produccion->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                @if($produccion->estado === 'pendiente')
                    <span class="badge badge-warning p-2">Pendiente</span>
                @else
                    <span class="badge badge-success p-2">Finalizada</span>
                @endif
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6">
                    <p class="mb-1 text-muted">Producto elaborado</p>
                    <h5>{{ $produccion->producto->nombre }}</h5>
                </div>

                <div class="col-md-6">
                    <p class="mb-1 text-muted">Receta utilizada</p>
                    <h5>{{ $produccion->receta->nombre }}</h5>
                </div>

                <div class="col-md-6 mt-3">
                    <p class="mb-1 text-muted">Cantidad programada</p>
                    <h5>
                        {{ number_format((float) $produccion->cantidad_producir, 4) }}
                        {{ $unidadProducto }}
                    </h5>
                </div>

                <div class="col-md-6 mt-3">
                    <p class="mb-1 text-muted">Responsable</p>
                    <h5>{{ $produccion->usuario->name ?? 'Usuario eliminado' }}</h5>
                </div>

                @if($produccion->fecha_produccion)
                    <div class="col-md-6 mt-3">
                        <p class="mb-1 text-muted">Fecha de finalización</p>
                        <h5>{{ $produccion->fecha_produccion->format('d/m/Y H:i') }}</h5>
                    </div>
                @endif
            </div>

            @if($produccion->observaciones)
                <div class="mt-3">
                    <strong>Observaciones:</strong>
                    <p>{{ $produccion->observaciones }}</p>
                </div>
            @endif

            @if($produccion->estado === 'finalizada')
                <hr>

                <h5 class="font-weight-bold mb-3">Resultado de la producción</h5>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Unidades elaboradas</small>
                            <h4 class="font-weight-bold mb-0">
                                {{ number_format((float) $produccion->cantidad_elaborada, 4) }}
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Unidades defectuosas</small>
                            <h4 class="font-weight-bold text-danger mb-0">
                                {{ number_format((float) $produccion->cantidad_defectuosa, 4) }}
                            </h4>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3 h-100">
                            <small class="text-muted d-block">Unidades buenas ingresadas al stock</small>
                            <h4 class="font-weight-bold text-success mb-0">
                                {{ number_format($cantidadBuena, 4) }}
                            </h4>
                        </div>
                    </div>
                </div>
            @endif

            <hr>

            <h5 class="font-weight-bold mb-3">Ingredientes requeridos</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Insumo</th>
                            <th>Unidad</th>
                            <th class="text-right">Cantidad calculada</th>
                            <th class="text-right">Cantidad descontada</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produccion->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->insumo->nombre ?? 'Insumo no disponible' }}</td>
                                <td>{{ $detalle->unidad_medida }}</td>
                                <td class="text-right">
                                    {{ number_format((float) $detalle->cantidad_requerida, 4) }}
                                </td>
                                <td class="text-right">
                                    @if($detalle->cantidad_consumida !== null)
                                        {{ number_format((float) $detalle->cantidad_consumida, 4) }}
                                    @else
                                        <span class="text-muted">Pendiente</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($produccion->estado === 'pendiente')
                @can('produccion.finalizar')
                    <hr>

                    <h5 class="font-weight-bold mb-3">Registrar resultado real</h5>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-1"></i>
                        Ingresa las unidades que realmente se elaboraron y las que resultaron defectuosas.
                        El sistema descontará los ingredientes calculados al registrar esta producción.
                        Solo las unidades buenas ingresarán al inventario.
                    </div>

                    <form id="formFinalizarProduccion"
                          action="{{ route('producciones.finalizar', $produccion) }}"
                          method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="cantidad_elaborada">Cantidad elaborada realmente *</label>

                                <input type="number"
                                       name="cantidad_elaborada"
                                       id="cantidad_elaborada"
                                       class="form-control"
                                       min="0"
                                       max="9999999999.9999"
                                       step="0.0001"
                                       value="{{ old('cantidad_elaborada') }}"
                                       placeholder="Ej. 490"
                                       required>

                                <small class="text-muted">
                                    Total de unidades obtenidas antes de separar las defectuosas.
                                </small>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="cantidad_defectuosa">Cantidad defectuosa *</label>

                                <input type="number"
                                       name="cantidad_defectuosa"
                                       id="cantidad_defectuosa"
                                       class="form-control"
                                       min="0"
                                       max="9999999999.9999"
                                       step="0.0001"
                                       value="{{ old('cantidad_defectuosa', '0') }}"
                                       placeholder="Ej. 10"
                                       required>

                                <small class="text-muted">
                                    Unidades defectuosas que no ingresarán al stock.
                                </small>
                            </div>
                        </div>

                        <div class="alert alert-light border">
                            <div class="d-flex justify-content-between align-items-center">
                                <strong>Unidades buenas que ingresarán al inventario:</strong>
                                <h4 class="font-weight-bold text-success mb-0">
                                    <span id="cantidadBuenaPreview">0</span>
                                    {{ $unidadProducto }}
                                </h4>
                            </div>
                            <small class="text-muted">
                                Resultado automático: elaboradas menos defectuosas.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check mr-1"></i> Finalizar producción
                        </button>
                    </form>
                @endcan
            @endif

            @if($produccion->estado === 'finalizada')
                <hr>

                <h5 class="font-weight-bold mb-3">Movimientos generados</h5>

                @if($produccion->movimientosInventario->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Artículo</th>
                                    <th>Tipo</th>
                                    <th class="text-right">Cantidad</th>
                                    <th class="text-right">Stock anterior</th>
                                    <th class="text-right">Stock nuevo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produccion->movimientosInventario as $movimiento)
                                    <tr>
                                        <td>
                                            {{ $movimiento->insumo->nombre
                                                ?? $movimiento->producto->nombre
                                                ?? 'Artículo no disponible' }}
                                        </td>
                                        <td>
                                            @if($movimiento->tipo === 'entrada')
                                                <span class="badge badge-success">Entrada</span>
                                            @else
                                                <span class="badge badge-danger">Salida</span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((float) $movimiento->cantidad, 4) }}
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((float) $movimiento->stock_anterior, 4) }}
                                        </td>
                                        <td class="text-right">
                                            {{ number_format((float) $movimiento->stock_nuevo, 4) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No se generaron movimientos de inventario.</p>
                @endif
            @endif
        </div>
    </div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const elaborada = document.getElementById('cantidad_elaborada');
    const defectuosa = document.getElementById('cantidad_defectuosa');
    const resultado = document.getElementById('cantidadBuenaPreview');

    function actualizarResultado() {
        if (!elaborada || !defectuosa || !resultado) {
            return;
        }

        const total = Number(elaborada.value);
        const malas = Number(defectuosa.value);

        if (
            elaborada.value === '' ||
            defectuosa.value === '' ||
            !Number.isFinite(total) ||
            !Number.isFinite(malas) ||
            total < 0 ||
            malas < 0 ||
            malas > total
        ) {
            resultado.textContent = '—';
            return;
        }

        resultado.textContent = (total - malas).toLocaleString('es-PE', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 4
        });
    }

    if (elaborada && defectuosa) {
        elaborada.addEventListener('input', actualizarResultado);
        defectuosa.addEventListener('input', actualizarResultado);
        actualizarResultado();
    }

    const formulario = document.getElementById('formFinalizarProduccion');

    if (formulario) {
        formulario.addEventListener('submit', function (event) {
            if (typeof Swal === 'undefined') {
                return;
            }

            event.preventDefault();

            Swal.fire({
                title: '¿Finalizar producción?',
                text: 'Se descontarán los ingredientes calculados y solo las unidades buenas ingresarán al inventario. Esta acción no se puede repetir.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, finalizar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true,
                focusCancel: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d'
            }).then(function (result) {
                if (result.isConfirmed) {
                    formulario.submit();
                }
            });
        });
    }
});
</script>
@stop