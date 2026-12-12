@extends('adminlte::page')

@section('title', 'Nueva venta')

@section('content_header')
    <h1>Registrar venta</h1>
@stop

@section('content')
@if(!$productos->count())
    <div class="alert alert-warning">
        No hay productos activos con stock disponible. Registra producción o revisa el inventario.
    </div>
@endif

<form method="POST" action="{{ route('ventas.store') }}" id="formVenta">
    @csrf

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Datos de la venta</h3>
        </div>

        <div class="card-body">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Cliente</label>
                    <select class="form-control" name="cliente_id">
                        <option value="">Cliente general</option>
                        @foreach($clientes as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->user?->name }} — {{ $c->celular }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label>Medio de pago</label>
                    <select class="form-control" name="medio_pago_id" required>
                        @foreach($medios as $m)
                            <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label>Descuento (S/)</label>
                    <input class="form-control" type="number" name="descuento"
                        id="descuento" min="0" step="0.01" value="0">
                </div>
            </div>

            <div class="form-group">
                <label>Observaciones</label>
                <input class="form-control" name="observaciones" maxlength="2000">
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5>Productos</h5>
                <button type="button" class="btn btn-sm btn-outline-primary" id="agregarFila">
                    <i class="fas fa-plus mr-1"></i> Agregar producto
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered" id="tablaItems">
                    <thead>
                        <tr>
                            <th style="min-width:180px">Producto</th>
                            <th>Stock</th>
                            <th style="min-width:130px">Modalidad</th>
                            <th style="min-width:140px">Cantidad / Importe</th>
                            <th>Precio unitario</th>
                            <th>Unidades calculadas</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <div class="text-right">
                <h5>Subtotal: S/ <span id="subtotalVista">0.00</span></h5>
                <h4>Total: S/ <span id="totalVista">0.00</span></h4>
            </div>
        </div>

        <div class="card-footer">
            <button class="btn btn-primary"
                {{ !$productos->count() || !$medios->count() ? 'disabled' : '' }}>
                <i class="fas fa-check mr-1"></i> Registrar venta
            </button>

            <a href="{{ route('ventas.index') }}" class="btn btn-secondary">
                Cancelar
            </a>
        </div>
    </div>
</form>
@stop

@section('js')
<script>
(function () {
    const productos = {{ \Illuminate\Support\Js::from($productos->map(function ($p) {
        return [
            'id' => $p->id,
            'nombre' => $p->nombre,
            'stock' => (float) $p->stock_actual,
            'precio' => (float) $p->precio_por_unidad,
            'unidad' => $p->unidadMedida?->abreviatura,
        ];
    })->values()) }};

    const tbody = document.querySelector('#tablaItems tbody');
    let contador = 0;

    function calcularFila(tr) {
        const opcion = tr.querySelector('.producto').selectedOptions[0];
        const precio = Number(opcion?.dataset.precio || 0);
        const modo = tr.querySelector('.modo').value;
        const entrada = Number(tr.querySelector('.valor').value || 0);

        let cantidad = 0;

        if (precio > 0 && entrada > 0) {
            cantidad = modo === 'unidad'
                ? entrada
                : Math.floor((entrada / precio) * 10000 + 0.0000001) / 10000;
        }

        const subtotal = Math.round(cantidad * precio * 100) / 100;

        tr.querySelector('.calculado').textContent = cantidad.toFixed(4).replace(/\.?0+$/, '') || '0';
        tr.querySelector('.linea').textContent = subtotal.toFixed(2);

        return subtotal;
    }

    function recalcular() {
        let subtotal = 0;

        tbody.querySelectorAll('tr').forEach(tr => {
            subtotal += calcularFila(tr);
        });

        const descuento = Number(document.querySelector('#descuento').value || 0);

        document.querySelector('#subtotalVista').textContent = subtotal.toFixed(2);
        document.querySelector('#totalVista').textContent =
            Math.max(0, subtotal - descuento).toFixed(2);
    }

    function actualizarModalidad(tr) {
        const modo = tr.querySelector('.modo').value;
        const entrada = tr.querySelector('.valor');

        if (modo === 'unidad') {
            entrada.name = `items[${tr.dataset.indice}][cantidad]`;
            entrada.placeholder = 'Ej. 5';
            entrada.step = '0.0001';
            entrada.min = '0.0001';
            entrada.value = '1';
            tr.querySelector('.etiqueta-valor').textContent = 'Unidades';
        } else {
            entrada.name = `items[${tr.dataset.indice}][monto]`;
            entrada.placeholder = 'Ej. 2.00';
            entrada.step = '0.01';
            entrada.min = '0.01';
            entrada.value = '';
            tr.querySelector('.etiqueta-valor').textContent = 'Importe (S/)';
        }

        recalcular();
    }

    function agregar() {
        const indice = contador++;
        const tr = document.createElement('tr');
        tr.dataset.indice = indice;

        const celdaProducto = document.createElement('td');
        const selectProducto = document.createElement('select');
        selectProducto.className = 'form-control producto';
        selectProducto.name = `items[${indice}][producto_id]`;
        selectProducto.required = true;

        const inicial = new Option('Seleccionar...', '');
        selectProducto.add(inicial);

        productos.forEach(p => {
            const opcion = new Option(p.nombre, p.id);
            opcion.dataset.stock = p.stock;
            opcion.dataset.precio = p.precio;
            selectProducto.add(opcion);
        });

        celdaProducto.appendChild(selectProducto);

        const celdaStock = document.createElement('td');
        celdaStock.className = 'stock';
        celdaStock.textContent = '—';

        const celdaModo = document.createElement('td');
        const selectModo = document.createElement('select');
        selectModo.className = 'form-control modo';
        selectModo.name = `items[${indice}][modo]`;
        selectModo.innerHTML =
            '<option value="unidad">Por unidad</option><option value="soles">Por soles</option>';
        celdaModo.appendChild(selectModo);

        const celdaValor = document.createElement('td');
        const etiqueta = document.createElement('small');
        etiqueta.className = 'd-block text-muted etiqueta-valor mb-1';
        etiqueta.textContent = 'Unidades';

        const entrada = document.createElement('input');
        entrada.type = 'number';
        entrada.className = 'form-control valor';
        entrada.name = `items[${indice}][cantidad]`;
        entrada.min = '0.0001';
        entrada.step = '0.0001';
        entrada.value = '1';
        entrada.required = true;

        celdaValor.append(etiqueta, entrada);

        const celdaPrecio = document.createElement('td');
        celdaPrecio.className = 'precio';
        celdaPrecio.textContent = '—';

        const celdaCalculado = document.createElement('td');
        celdaCalculado.className = 'calculado';
        celdaCalculado.textContent = '0';

        const celdaSubtotal = document.createElement('td');
        celdaSubtotal.className = 'linea';
        celdaSubtotal.textContent = '0.00';

        const celdaAccion = document.createElement('td');
        const quitar = document.createElement('button');
        quitar.type = 'button';
        quitar.className = 'btn btn-sm btn-outline-danger';
        quitar.innerHTML = '<i class="fas fa-trash"></i>';
        celdaAccion.appendChild(quitar);

        tr.append(
            celdaProducto,
            celdaStock,
            celdaModo,
            celdaValor,
            celdaPrecio,
            celdaCalculado,
            celdaSubtotal,
            celdaAccion
        );

        tbody.appendChild(tr);

        selectProducto.addEventListener('change', () => {
            const opcion = selectProducto.selectedOptions[0];
            celdaStock.textContent = opcion.dataset.stock ?? '—';
            celdaPrecio.textContent = opcion.dataset.precio
                ? 'S/ ' + Number(opcion.dataset.precio).toFixed(4)
                : '—';
            recalcular();
        });

        selectModo.addEventListener('change', () => actualizarModalidad(tr));
        entrada.addEventListener('input', recalcular);

        quitar.addEventListener('click', () => {
            tr.remove();
            recalcular();
        });
    }

    document.querySelector('#agregarFila').addEventListener('click', agregar);
    document.querySelector('#descuento').addEventListener('input', recalcular);

    document.querySelector('#formVenta').addEventListener('submit', event => {
        if (!tbody.querySelector('tr')) {
            event.preventDefault();
            alert('Agrega al menos un producto.');
        }
    });

    agregar();
})();
</script>
@stop
