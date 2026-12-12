@php
    $esEdicion = isset($compra);
    $detallesIniciales = $esEdicion
        ? $compra->detalles->map(fn ($d) => [
            'insumo_id' => (int) $d->insumo_id,
            'presentacion_id' => (int) $d->presentacion_id,
            'cantidad_presentaciones' => (float) $d->cantidad_presentaciones,
            'costo_presentacion' => (float) $d->costo_presentacion,
        ])->values()
        : collect();
    $insumosJson = $insumos->map(fn ($i) => [
        'id' => $i->id,
        'nombre' => $i->nombre,
        'unidad' => $i->unidadMedida?->abreviatura ?? $i->unidadMedida?->nombre ?? '',
        'presentaciones' => $i->presentaciones->map(fn ($p) => [
            'id' => $p->id,
            'nombre' => $p->nombre,
            'tipo' => $p->tipo_contenido,
            'cantidad' => $p->cantidad_contenido,
            'unidad' => $p->unidadMedida?->abreviatura ?? $p->unidadMedida?->nombre ?? '',
            'unidades' => $p->unidades_por_presentacion,
            'gramos' => $p->gramos_por_unidad,
        ])->values(),
    ])->values();
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        <strong><i class="fas fa-exclamation-circle mr-1"></i> Revisa los datos ingresados.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ $esEdicion ? route('compras.update', $compra) : route('compras.store') }}" id="formCompra">
    @csrf
    @if($esEdicion)
        @method('PUT')
    @endif

    <div class="card marisol-card">
        <div class="card-header">
            <h3 class="card-title font-weight-bold"><i class="fas fa-file-invoice mr-2"></i>Datos de la compra</h3>
        </div>
        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="proveedor_id">Proveedor <span class="text-danger">*</span></label>
                    <select name="proveedor_id" id="proveedor_id" class="form-control" required>
                        <option value="">Selecciona un proveedor</option>
                        @foreach($proveedores as $proveedor)
                            <option value="{{ $proveedor->id }}"
                                @selected(old('proveedor_id', $compra->proveedor_id ?? '') == $proveedor->id)>
                                {{ $proveedor->razon_social }}
                                @if($proveedor->nombre_comercial) — {{ $proveedor->nombre_comercial }} @endif
                            </option>
                        @endforeach
                    </select>
                    @error('proveedor_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="form-group col-md-3">
                    <label for="fecha_compra">Fecha de compra <span class="text-danger">*</span></label>
                    <input type="date" name="fecha_compra" id="fecha_compra" class="form-control" required
                           value="{{ old('fecha_compra', isset($compra) ? \Carbon\Carbon::parse($compra->fecha_compra)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="tipo_documento">Tipo de documento</label>
                    <select name="tipo_documento" id="tipo_documento" class="form-control">
                        <option value="">Sin documento</option>
                        @foreach(['Factura', 'Boleta', 'Nota de venta', 'Guía de remisión', 'Otro'] as $tipo)
                            <option value="{{ $tipo }}" @selected(old('tipo_documento', $compra->tipo_documento ?? '') === $tipo)>{{ $tipo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label for="numero_documento">Número de documento</label>
                    <input type="text" name="numero_documento" id="numero_documento" class="form-control"
                           maxlength="50" value="{{ old('numero_documento', $compra->numero_documento ?? '') }}">
                </div>
                <div class="form-group col-md-8">
                    <label for="observaciones">Observaciones</label>
                    <input type="text" name="observaciones" id="observaciones" class="form-control"
                           maxlength="2000" value="{{ old('observaciones', $compra->observaciones ?? '') }}"
                           placeholder="Información adicional (opcional)">
                </div>
            </div>
        </div>
    </div>

    <div class="card marisol-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold"><i class="fas fa-boxes mr-2"></i>Detalle de insumos</h3>
            <button type="button" class="btn btn-sm btn-outline-primary" id="agregarDetalle">
                <i class="fas fa-plus mr-1"></i> Agregar insumo
            </button>
        </div>
        <div class="card-body">
            <div class="alert alert-light border">
                <i class="fas fa-info-circle text-info mr-1"></i>
                La compra se guardará como pendiente. El inventario solo cambiará cuando confirmes la compra.
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="tablaDetalles">
                    <thead class="thead-light">
                        <tr>
                            <th style="min-width:190px;">Insumo</th>
                            <th style="min-width:190px;">Presentación</th>
                            <th style="width:130px;">Cantidad</th>
                            <th style="width:150px;">Precio por presentación (S/)</th>
                            <th style="width:140px;" class="text-right">Subtotal</th>
                            <th style="width:55px;" class="text-center">Quitar</th>
                        </tr>
                    </thead>
                    <tbody id="detalleCompraBody"></tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">TOTAL</th>
                            <th class="text-right"><span id="totalCompra">S/ 0.00</span></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <small class="text-muted">El precio ingresado corresponde a una presentación completa, no al precio por kilogramo o unidad base.</small>
        </div>
        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('compras.index') }}" class="btn btn-secondary mr-2">
                <i class="fas fa-times mr-1"></i> Cancelar
            </a>
            <button type="submit" class="btn btn-primary" id="guardarCompra">
                <i class="fas fa-save mr-1"></i> {{ $esEdicion ? 'Guardar cambios' : 'Registrar compra pendiente' }}
            </button>
        </div>
    </div>
</form>


@push('js')

<script type="application/json" id="insumosCompraData">
    @json($insumosJson)
</script>

<script type="application/json" id="inicialesCompraData">
    @json($detallesIniciales)
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const insumos = JSON.parse(
        document.getElementById('insumosCompraData')?.textContent || '[]'
    );

    const iniciales = JSON.parse(
        document.getElementById('inicialesCompraData')?.textContent || '[]'
    );

    const tabla = document.getElementById('detalleCompraBody');
    const botonAgregar = document.getElementById('agregarDetalle');
    const totalCompra = document.getElementById('totalCompra');
    const formulario = document.getElementById('formCompra');

    if (!tabla || !botonAgregar || !totalCompra || !formulario) {
        console.error('No se encontraron todos los elementos del formulario de compras.');
        return;
    }

    let contador = 0;

    function moneda(valor) {
        return 'S/ ' + (Number(valor) || 0).toLocaleString('es-PE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function descripcionPresentacion(p) {

        if (p.tipo === 'medida') {
            return `${p.nombre} (${p.cantidad} ${p.unidad})`;
        }

        if (p.tipo === 'unidades') {
            return `${p.nombre} (${p.unidades} unidades)`;
        }

        const cantidad = p.cantidad ?? p.gramos;
        const unidad = p.unidad || (p.gramos ? 'g' : '');

        return `${p.nombre} (${p.unidades} × ${cantidad} ${unidad})`;
    }

    function escapeHtml(texto) {
        return String(texto ?? '').replace(/[&<>"']/g, caracter => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[caracter]);
    }

    function opcionesInsumos(seleccionado) {

        let html = '<option value="">Selecciona un insumo</option>';

        insumos.forEach(insumo => {

            const selected =
                Number(seleccionado) === Number(insumo.id)
                    ? 'selected'
                    : '';

            html += `
                <option value="${insumo.id}" ${selected}>
                    ${escapeHtml(insumo.nombre)}
                    (${escapeHtml(insumo.unidad)})
                </option>
            `;
        });

        return html;
    }

    function agregarFila(datos = {}) {

        const id = contador++;

        const plantilla = document.createElement('template');

        plantilla.innerHTML = `
            <tr data-index="${id}">
                <td>
                    <select
                        name="detalles[${id}][insumo_id]"
                        class="form-control form-control-sm select-insumo"
                        required>
                        ${opcionesInsumos(datos.insumo_id)}
                    </select>

                    <small class="text-danger error-presentacion d-none"></small>
                </td>

                <td>
                    <select
                        name="detalles[${id}][presentacion_id]"
                        class="form-control form-control-sm select-presentacion"
                        required>
                        <option value="">Primero selecciona un insumo</option>
                    </select>

                    <small class="text-muted descripcion-base"></small>
                </td>

                <td>
                    <input
                        type="number"
                        name="detalles[${id}][cantidad_presentaciones]"
                        class="form-control form-control-sm input-cantidad"
                        min="0.0001"
                        step="0.0001"
                        value="${datos.cantidad_presentaciones ?? 1}"
                        required>
                </td>

                <td>
                    <input
                        type="number"
                        name="detalles[${id}][costo_presentacion]"
                        class="form-control form-control-sm input-precio"
                        min="0.01"
                        step="0.01"
                        value="${datos.costo_presentacion ?? ''}"
                        required>
                </td>

                <td class="text-right align-middle subtotal-fila">
                    S/ 0.00
                </td>

                <td class="text-center align-middle">
                    <button
                        type="button"
                        class="btn btn-xs btn-outline-danger quitar-fila"
                        title="Quitar">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;

        const fila = plantilla.content.firstElementChild;

        tabla.appendChild(fila);

        cargarPresentaciones(fila, datos.presentacion_id);

        calcularTotales();
    }

    function cargarPresentaciones(fila, seleccionada = null) {

        const insumoId = Number(
            fila.querySelector('.select-insumo').value
        );

        const insumo = insumos.find(
            item => Number(item.id) === insumoId
        );

        const select = fila.querySelector('.select-presentacion');

        select.innerHTML =
            '<option value="">Selecciona una presentación</option>';

        if (!insumo) {

            fila.querySelector('.descripcion-base').textContent = '';

            calcularTotales();

            return;
        }

        fila.querySelector('.descripcion-base').textContent =
            'Unidad base: ' + insumo.unidad;

        insumo.presentaciones.forEach(presentacion => {

            const opcion = document.createElement('option');

            opcion.value = presentacion.id;

            opcion.textContent = descripcionPresentacion(presentacion);

            if (Number(seleccionada) === Number(presentacion.id)) {
                opcion.selected = true;
            }

            select.appendChild(opcion);
        });

        if (!insumo.presentaciones.length) {

            const opcion = document.createElement('option');

            opcion.value = '';
            opcion.disabled = true;
            opcion.textContent =
                'Este insumo no tiene presentaciones activas';

            select.appendChild(opcion);
        }

        calcularTotales();
    }

    function calcularTotales() {

        let total = 0;

        tabla.querySelectorAll('tr').forEach(fila => {

            const cantidad = Number(
                fila.querySelector('.input-cantidad').value
            ) || 0;

            const precio = Number(
                fila.querySelector('.input-precio').value
            ) || 0;

            const subtotal = cantidad * precio;

            total += subtotal;

            fila.querySelector('.subtotal-fila').textContent =
                moneda(subtotal);
        });

        totalCompra.textContent = moneda(total);
    }

    // Agregar una nueva fila.
    botonAgregar.addEventListener('click', function () {
        agregarFila();
    });

    // Cambiar el insumo y cargar sus presentaciones.
    tabla.addEventListener('change', function (event) {

        if (event.target.classList.contains('select-insumo')) {

            const fila = event.target.closest('tr');

            cargarPresentaciones(fila);
        }
    });

    // Actualizar los totales cuando cambian cantidades o precios.
    tabla.addEventListener('input', function (event) {

        if (
            event.target.classList.contains('input-cantidad') ||
            event.target.classList.contains('input-precio')
        ) {
            calcularTotales();
        }
    });

    tabla.addEventListener('change', function (event) {

        if (
            event.target.classList.contains('input-cantidad') ||
            event.target.classList.contains('input-precio')
        ) {
            calcularTotales();
        }
    });

    // Quitar una fila.
    tabla.addEventListener('click', function (event) {

        const boton = event.target.closest('.quitar-fila');

        if (!boton) {
            return;
        }

        boton.closest('tr').remove();

        calcularTotales();
    });

    // Recuperar los detalles cuando se edita una compra.
    if (iniciales.length > 0) {

        iniciales.forEach(detalle => {
            agregarFila(detalle);
        });

    } else {

        agregarFila();
    }

    // Validar que exista al menos un detalle.
    formulario.addEventListener('submit', function (event) {

        if (tabla.querySelectorAll('tr').length === 0) {

            event.preventDefault();

            if (window.Swal) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Detalle requerido',
                    text: 'Agrega al menos un insumo a la compra.'
                });

            } else {

                alert('Agrega al menos un insumo a la compra.');
            }
        }
    });

    calcularTotales();

});
</script>

@endpush
