@extends('adminlte::page')

@section('title', 'Finalizar producción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning mb-1">
                <i class="fas fa-check-circle mr-2"></i>
                Finalizar producción
            </h1>
            <p class="marisol-subtitulo mb-0">
                Registra la cantidad realmente elaborada y actualiza el inventario.
            </p>
        </div>

        <a href="{{ route('producciones.show', $produccion) }}"
           class="btn btn-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver al detalle
        </a>
    </div>
@stop

@section('content')
    @php
        $unidadProducto = $produccion->producto->unidadMedida->abreviatura ?? 'unid.';
    @endphp

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>No se pudo finalizar la producción.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card marisol-card marisol-card-warning w-100">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-clipboard-check mr-2"></i>
                Resultado que registrarás
            </h3>

            <div class="card-tools">
                <span class="badge badge-warning p-2">
                    Pendiente de cierre
                </span>
            </div>
        </div>

        <div class="card-body">

            <div class="alert alert-light border">
                <i class="fas fa-info-circle text-info mr-1"></i>
                Registra todas las unidades que realmente elaboraste.
                La cantidad completa ingresará al inventario.
                Los productos defectuosos se identificarán posteriormente
                durante el cierre diario de ventas y se registrarán como merma.
            </div>

            <h5 class="font-weight-bold mb-3">Información de la producción</h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-barcode"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Código</small>
                            <strong>{{ $produccion->codigo }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-bread-slice"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Producto</small>
                            <strong>{{ $produccion->producto->nombre }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Receta</small>
                            <strong>{{ $produccion->receta->nombre }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="marisol-detalle-item">
                        <div class="marisol-detalle-icono">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block">Cantidad programada</small>
                            <strong>
                                {{ number_format((float) $produccion->cantidad_producir, 4) }}
                                {{ $unidadProducto }}
                            </strong>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <h5 class="font-weight-bold mb-3">Insumos que se descontarán</h5>

            <div class="table-responsive">
                <table class="table marisol-tabla table-hover">
                    <thead>
                        <tr>
                            <th>Insumo</th>
                            <th>Unidad</th>
                            <th class="text-right">Cantidad requerida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produccion->detalles as $detalle)
                            <tr>
                                <td>{{ $detalle->insumo->nombre ?? 'Insumo no disponible' }}</td>
                                <td>{{ $detalle->unidad_medida }}</td>
                                <td class="text-right">
                                    {{ number_format((float) $detalle->cantidad_requerida, 4) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No hay insumos registrados.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <hr class="my-4">

            <form id="formFinalizarProduccion"
                  action="{{ route('producciones.finalizar', $produccion) }}"
                  method="POST">
                @csrf
                @method('PATCH')

                <h5 class="font-weight-bold mb-3">Cantidad realmente elaborada</h5>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="cantidad_elaborada">
                            Unidades elaboradas *
                        </label>

                        <input type="number"
                               name="cantidad_elaborada"
                               id="cantidad_elaborada"
                               class="form-control @error('cantidad_elaborada') is-invalid @enderror"
                               min="0"
                               max="9999999999.9999"
                               step="0.0001"
                               value="{{ old('cantidad_elaborada') }}"
                               placeholder="Ej. 500"
                               required>

                        @error('cantidad_elaborada')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="form-text text-muted">
                            Registra el total obtenido en la producción.
                        </small>
                    </div>
                </div>

                <div class="alert alert-light border">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <strong>Unidades que ingresarán al inventario</strong>
                            <small class="text-muted d-block">
                                Se registrará la cantidad total elaborada.
                            </small>
                        </div>

                        <h3 class="font-weight-bold text-success mb-0">
                            <span id="cantidadIngresoPreview">0</span>
                            {{ $unidadProducto }}
                        </h3>
                    </div>
                </div>

                <div class="alert alert-warning mb-4">
                    <strong>Antes de confirmar:</strong>
                    el sistema volverá a verificar el stock de los insumos.
                    Si alguno es insuficiente, no se realizará ningún movimiento
                    de inventario.
                </div>

                <div class="d-flex justify-content-end flex-wrap">
                    <a href="{{ route('producciones.show', $produccion) }}"
                       class="btn btn-secondary mr-2 mb-2">
                        Cancelar
                    </a>

                    <button type="submit" class="btn btn-warning mb-2">
                        <i class="fas fa-check-circle mr-1"></i>
                        Confirmar y finalizar
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const elaborada = document.getElementById('cantidad_elaborada');
    const resultado = document.getElementById('cantidadIngresoPreview');
    const formulario = document.getElementById('formFinalizarProduccion');

    function actualizarResultado() {
        const total = Number(elaborada.value);

        if (
            elaborada.value === '' ||
            !Number.isFinite(total) ||
            total < 0
        ) {
            resultado.textContent = '0';
            return;
        }

        resultado.textContent = total.toLocaleString('es-PE', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 4
        });
    }

    elaborada.addEventListener('input', actualizarResultado);
    actualizarResultado();

    formulario.addEventListener('submit', function (event) {
        const total = Number(elaborada.value);

        if (
            elaborada.value === '' ||
            !Number.isFinite(total) ||
            total < 0
        ) {
            event.preventDefault();
            elaborada.focus();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Revisa la cantidad',
                    text: 'Debes indicar una cantidad elaborada válida.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido'
                });
            }

            return;
        }

        if (typeof Swal === 'undefined') {
            if (!confirm('¿Confirmas la producción? Toda la cantidad elaborada ingresará al inventario.')) {
                event.preventDefault();
            }
            return;
        }

        event.preventDefault();

        Swal.fire({
            title: '¿Finalizar producción?',
            html: 'Se descontarán los insumos y las <strong>' +
                resultado.textContent +
                '</strong> unidades elaboradas ingresarán al inventario.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, finalizar',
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