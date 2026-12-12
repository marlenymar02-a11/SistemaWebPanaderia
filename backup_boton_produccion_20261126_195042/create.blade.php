@extends('adminlte::page')

@section('title', 'Registrar producción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold">Registrar producción</h1>
            <p class="text-muted mb-0">Calcula automáticamente los ingredientes según la receta.</p>
        </div>

        <a href="{{ route('producciones.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Volver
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
                    ];
                })->values(),
            ];
        })->values();
    @endphp

    <form action="{{ route('producciones.store') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>No se pudo registrar la producción.</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label for="receta_id">Receta *</label>

                        <select name="receta_id"
                                id="receta_id"
                                class="form-control"
                                required>
                            <option value="">Seleccionar receta</option>

                            @foreach($recetas as $receta)
                                <option value="{{ $receta->id }}"
                                    @selected(old('receta_id') == $receta->id)>
                                    {{ $receta->nombre }} — {{ $receta->producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-4">
                        <label for="cantidad_producir">Cantidad programada *</label>

                        <input type="number"
                               name="cantidad_producir"
                               id="cantidad_producir"
                               class="form-control"
                               min="0.0001"
                               max="9999999999.9999"
                               step="0.0001"
                               value="{{ old('cantidad_producir') }}"
                               placeholder="Ej. 500"
                               required>

                        <small class="text-muted">
                            Cantidad que deseas producir.
                        </small>
                    </div>
                </div>

                <div id="informacionReceta" class="alert alert-light border d-none">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted d-block">Producto</small>
                            <strong id="productoReceta">—</strong>
                        </div>

                        <div class="col-md-6">
                            <small class="text-muted d-block">Rendimiento de la receta</small>
                            <strong id="rendimientoReceta">—</strong>
                        </div>
                    </div>
                </div>

                <div id="alertaStock" class="alert alert-danger d-none mt-3"></div>
                <div id="panelIngredientes" class="d-none mt-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                        <div>
                            <h5 class="font-weight-bold mb-1">
                                <i class="fas fa-list-ul text-primary mr-1"></i>
                                Ingredientes necesarios
                            </h5>
                            <p class="text-muted mb-0">
                                Cantidades calculadas automáticamente para la producción programada.
                            </p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>Ingrediente</th>
                                    <th>Unidad</th>
                                    <th class="text-right">Cantidad según receta</th>
                                    <th class="text-right">Stock disponible</th>
                                    <th class="text-center">Disponibilidad</th>
                                </tr>
                            </thead>
                            <tbody id="tablaIngredientes">
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5" class="text-muted small">
                                        Las cantidades se guardarán al registrar la producción.
                                        El stock se verificará nuevamente al finalizar.
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div id="mensajeSinIngredientes" class="alert alert-secondary d-none mt-3">
                    Selecciona una receta y escribe una cantidad mayor que cero para calcular sus ingredientes.
                </div>

                <div class="form-group mt-4">
                    <label for="observaciones">Observaciones</label>
                    <textarea name="observaciones"
                              id="observaciones"
                              class="form-control"
                              rows="3"
                              maxlength="1000"
                              placeholder="Observaciones adicionales (opcional)">{{ old('observaciones') }}</textarea>
                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    La producción se registrará como pendiente. Este registro no modifica los stocks.
                    Los ingredientes se descontarán al finalizar y solo las unidades buenas ingresarán
                    al inventario de productos.
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('producciones.index') }}" class="btn btn-secondary mr-2">
                    Cancelar
                </a>

                <button type="submit" id="btnRegistrarProduccion" class="btn btn-primary" disabled>
                    <i class="fas fa-save mr-1"></i> Registrar producción
                </button>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const recetas = @json($datosRecetas);

    const selector = document.getElementById('receta_id');
    const cantidadInput = document.getElementById('cantidad_producir');

    const informacion = document.getElementById('informacionReceta');
    const panelIngredientes = document.getElementById('panelIngredientes');
    const mensajeSinIngredientes = document.getElementById('mensajeSinIngredientes');
    const tablaIngredientes = document.getElementById('tablaIngredientes');
    const botonRegistrar = document.getElementById('btnRegistrarProduccion');
    const alertaStock = document.getElementById('alertaStock');
    const formulario = document.querySelector('form');
    let registroPermitido = false;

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
        registroPermitido = false;
        botonRegistrar.disabled = true;
        alertaStock.classList.add('d-none');
        alertaStock.textContent = '';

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

        const faltantes = [];

        receta.ingredientes.forEach(function (ingrediente) {
            const requerida = Number((
                (cantidad / receta.rendimiento) * ingrediente.cantidad
            ).toFixed(4));

            const stock = Number(ingrediente.stock);
            const suficiente = stock >= requerida;

            if (!suficiente) {
                faltantes.push(ingrediente.nombre + ': falta ' + formatoNumero(requerida - stock) + ' ' + (ingrediente.unidad || ''));
            }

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
                formatoNumero(stock) + ' ' + (ingrediente.unidad || ''),
                'text-right'
            );

            const celdaEstado = document.createElement('td');
            celdaEstado.className = 'text-center';

            const etiqueta = document.createElement('span');
            etiqueta.className = suficiente
                ? 'badge badge-success'
                : 'badge badge-danger';

            etiqueta.textContent = suficiente
                ? 'Stock suficiente'
                : 'Stock insuficiente';

            celdaEstado.appendChild(etiqueta);
            fila.appendChild(celdaEstado);

            tablaIngredientes.appendChild(fila);
        });
    }

    formulario.addEventListener('submit', function (evento) {
        if (!registroPermitido) {
            evento.preventDefault();
            alert('No puedes registrar la producción porque faltan insumos.');
        }
    });

    selector.addEventListener('change', mostrarIngredientes);
    cantidadInput.addEventListener('input', mostrarIngredientes);

    mostrarIngredientes();
});
</script>
@stop