@extends('adminlte::page')

@section('title', 'Editar producción')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-warning mb-1">
                <i class="fas fa-edit mr-2"></i>
                Editar producción
            </h1>
            <p class="marisol-subtitulo mb-0">
                Modifica la receta, la cantidad programada y las observaciones.
            </p>
        </div>

        <a href="{{ route('producciones.show', $produccion) }}" class="btn btn-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver al detalle
        </a>
    </div>
@stop

@section('content')
    @php
        $datosRecetas = $recetas->map(function ($receta) {
            return [
                'id' => $receta->id,
                'nombre' => $receta->nombre,
                'producto' => $receta->producto->nombre,
                'rendimiento' => (float) $receta->rendimiento,
                'unidad_producto' => $receta->producto->unidadMedida->abreviatura ?? 'unid.',
                'ingredientes' => $receta->detalles->map(function ($detalle) {
                    return [
                        'nombre' => $detalle->insumo->nombre ?? 'Insumo no disponible',
                        'unidad' => $detalle->insumo->unidadMedida->abreviatura ?? '',
                        'cantidad' => (float) $detalle->cantidad,
                        'stock' => (float) ($detalle->insumo->stock_actual ?? 0),
                        'controla_stock' => (bool) ($detalle->insumo->controla_stock ?? true),
                    ];
                })->values(),
            ];
        })->values();
    @endphp

    <div id="datosRecetasJson"
         data-recetas="{{ json_encode($datosRecetas, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG) }}"
         hidden></div>

    <form action="{{ route('producciones.update', $produccion) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card marisol-card marisol-card-warning w-100">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <span class="font-weight-bold">
                            <i class="fas fa-clipboard-list mr-1"></i>
                            Producción {{ $produccion->codigo }}
                        </span>
                        <span class="badge badge-warning ml-2">Pendiente</span>
                    </div>

                    <small class="text-muted mt-1 mt-md-0">
                        <i class="far fa-calendar-alt mr-1"></i>
                        Registrada el {{ $produccion->created_at->format('d/m/Y H:i') }}
                    </small>
                </div>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            No se pudo actualizar la producción.
                        </strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="alert alert-info">
                    <i class="fas fa-info-circle mr-1"></i>
                    Esta producción sigue pendiente. Guardar los cambios no modifica los stocks
                    ni genera movimientos de inventario.
                </div>

                <h5 class="font-weight-bold mb-3">
                    <i class="fas fa-sliders-h mr-1 text-warning"></i>
                    Datos de programación
                </h5>

                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label for="receta_id">
                            Receta <span class="text-danger">*</span>
                        </label>

                        <select name="receta_id"
                                id="receta_id"
                                class="form-control"
                                required>
                            <option value="">Seleccionar receta</option>

                            @foreach($recetas as $receta)
                                <option value="{{ $receta->id }}"
                                    @selected(old('receta_id', $produccion->receta_id) == $receta->id)>
                                    {{ $receta->nombre }} — {{ $receta->producto->nombre }}
                                </option>
                            @endforeach
                        </select>

                        <small class="form-text text-muted">
                            Puedes conservar la receta actual o seleccionar otra.
                        </small>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="cantidad_producir">
                            Cantidad programada <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="cantidad_producir"
                               id="cantidad_producir"
                               class="form-control"
                               min="0.0001"
                               max="9999999999.9999"
                               step="0.0001"
                               value="{{ old('cantidad_producir', $produccion->cantidad_producir) }}"
                               required>

                        <small class="form-text text-muted">
                            Cantidad que deseas producir.
                        </small>
                    </div>
                </div>

                <div id="informacionReceta" class="alert alert-light border d-none mt-2">
                    <div class="row">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <small class="text-muted d-block">Producto que se elaborará</small>
                            <strong id="productoReceta">—</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Rendimiento de la receta</small>
                            <strong id="rendimientoReceta">—</strong>
                        </div>
                    </div>
                </div>

                <div class="divider my-4"></div>

                <div id="panelIngredientes" class="d-none mt-3">
                    <h5 class="font-weight-bold mb-1">
                        <i class="fas fa-list-ul text-warning mr-1"></i>
                        Ingredientes necesarios
                    </h5>

                    <p class="text-muted mb-3">
                        Las cantidades se recalculan según la receta y la cantidad programada.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover marisol-tabla">
                            <thead>
                                <tr>
                                    <th>Ingrediente</th>
                                    <th>Unidad</th>
                                    <th class="text-right">Cantidad requerida</th>
                                    <th class="text-right">Stock disponible</th>
                                    <th class="text-center">Disponibilidad</th>
                                </tr>
                            </thead>
                            <tbody id="tablaIngredientes"></tbody>
                        </table>
                    </div>
                </div>

                <div id="mensajeSinIngredientes" class="alert alert-secondary d-none mt-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    Selecciona una receta y escribe una cantidad mayor que cero para calcular sus ingredientes.
                </div>

                <div class="form-group mt-4">
                    <label for="observaciones">
                        <i class="far fa-comment-alt mr-1"></i>
                        Observaciones
                    </label>

                    <textarea name="observaciones"
                              id="observaciones"
                              class="form-control"
                              rows="3"
                              maxlength="1000"
                              placeholder="Escribe observaciones adicionales (opcional)">{{ old('observaciones', $produccion->observaciones) }}</textarea>

                    <small class="form-text text-muted">
                        Campo opcional. Máximo 1000 caracteres.
                    </small>
                </div>


                <hr class="my-4">

                <h6 class="text-uppercase text-muted font-weight-bold mb-3">
                    <i class="fas fa-database mr-2"></i>
                    Datos generados por el sistema
                </h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div>
                                <small>Fecha de registro</small>
                                <strong>
                                    {{ $produccion->created_at?->format('d/m/Y H:i') ?? '—' }}
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="marisol-detalle-item">
                            <div class="marisol-detalle-icono">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <small>Última actualización</small>
                                <strong>
                                    {{ $produccion->updated_at?->format('d/m/Y H:i') ?? '—' }}
                                </strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Importante:</strong>
                    Al cambiar la receta se reemplazará el detalle de ingredientes de esta producción.
                    Los nuevos requerimientos y costos se calcularán nuevamente.
                    Los inventarios solo se modificarán cuando finalices la producción.
                </div>
            </div>

            <div class="card-footer d-flex flex-wrap justify-content-end">
                <a href="{{ route('producciones.show', $produccion) }}"
                   class="btn btn-secondary mr-2 mb-1">
                    <i class="fas fa-times mr-1"></i>
                    Cancelar
                </a>

                <button type="submit" class="btn btn-warning mb-1">
                    <i class="fas fa-save mr-1"></i>
                    Guardar cambios
                </button>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const contenedorDatos = document.getElementById('datosRecetasJson');
    const recetas = JSON.parse(contenedorDatos.dataset.recetas || '[]');

    const selector = document.getElementById('receta_id');
    const cantidadInput = document.getElementById('cantidad_producir');

    const informacion = document.getElementById('informacionReceta');
    const panelIngredientes = document.getElementById('panelIngredientes');
    const mensajeSinIngredientes = document.getElementById('mensajeSinIngredientes');
    const tablaIngredientes = document.getElementById('tablaIngredientes');

    const productoReceta = document.getElementById('productoReceta');
    const rendimientoReceta = document.getElementById('rendimientoReceta');

    function formatoNumero(valor) {
        return Number(valor).toLocaleString('es-PE', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 4
        });
    }

    function agregarCelda(fila, contenido, clase) {
        const celda = document.createElement('td');

        if (clase) {
            celda.className = clase;
        }

        celda.textContent = contenido;
        fila.appendChild(celda);

        return celda;
    }

    function mostrarIngredientes() {
        const recetaId = Number(selector.value);
        const receta = recetas.find(item => Number(item.id) === recetaId);
        const cantidad = Number(cantidadInput.value);

        tablaIngredientes.innerHTML = '';

        if (!receta) {
            informacion.classList.add('d-none');
            panelIngredientes.classList.add('d-none');
            mensajeSinIngredientes.classList.add('d-none');
            return;
        }

        informacion.classList.remove('d-none');
        productoReceta.textContent = receta.producto;

        rendimientoReceta.textContent =
            formatoNumero(receta.rendimiento) + ' ' + receta.unidad_producto;

        if (!Number.isFinite(cantidad) || cantidad <= 0) {
            panelIngredientes.classList.add('d-none');
            mensajeSinIngredientes.classList.remove('d-none');
            return;
        }

        mensajeSinIngredientes.classList.add('d-none');
        panelIngredientes.classList.remove('d-none');

        receta.ingredientes.forEach(function (ingrediente) {
            const requerida = Number((
                (cantidad / receta.rendimiento) * ingrediente.cantidad
            ).toFixed(4));

            const controlaStock = ingrediente.controla_stock === true;
            const stock = Number(ingrediente.stock);
            const suficiente = !controlaStock || stock >= requerida;

            const fila = document.createElement('tr');

            agregarCelda(fila, ingrediente.nombre);
            agregarCelda(fila, ingrediente.unidad || '—');

            agregarCelda(
                fila,
                formatoNumero(requerida) + ' ' + (ingrediente.unidad || ''),
                'text-right font-weight-bold'
            );

            agregarCelda(
                fila,
                controlaStock ? formatoNumero(stock) + ' ' + (ingrediente.unidad || '') : 'No aplica',
                'text-right'
            );

            const celdaEstado = document.createElement('td');
            celdaEstado.className = 'text-center';

            const etiqueta = document.createElement('span');
            etiqueta.className = !controlaStock
                ? 'badge badge-info'
                : (suficiente ? 'badge badge-success' : 'badge badge-danger');

            etiqueta.textContent = !controlaStock
                ? 'No requiere stock'
                : (suficiente ? 'Stock suficiente' : 'Stock insuficiente');

            celdaEstado.appendChild(etiqueta);
            fila.appendChild(celdaEstado);

            tablaIngredientes.appendChild(fila);
        });
    }

    selector.addEventListener('change', mostrarIngredientes);
    cantidadInput.addEventListener('input', mostrarIngredientes);

    mostrarIngredientes();
});
</script>
@stop