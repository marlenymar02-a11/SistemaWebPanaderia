@extends('adminlte::page')

@section('title', 'Nueva venta')

@section('content_header')
    <h1 class="marisol-titulo marisol-titulo-success"><i class="fas fa-cash-register mr-2"></i>Registrar venta</h1><p class="marisol-subtitulo">Registra los productos, elige cómo deseas venderlos y verifica el total.</p>
@stop

@section('content')

@if ($errors->has('caja'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'warning',
                title: '¡Caja no disponible!',
                text: 'No puedes registrar ventas porque no hay una caja abierta hoy.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#28a745',
                allowOutsideClick: false
            });
        });
    </script>
@endif

@if(!$productos->count())
    <div class="alert alert-warning">
        No hay productos activos con stock disponible. Registra producción o revisa el inventario.
    </div>
@endif

<form method="POST" action="{{ route('ventas.store') }}" id="formVenta" class="marisol-ventas">
    @csrf

    <div class="card marisol-card marisol-card-success">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-receipt mr-2"></i>Datos de la venta</h3>
        </div>

        <div class="card-body">
            <div class="form-row align-items-end marisol-datos-venta">
                <div class="form-group col-lg-4 col-md-6">
                    <label><i class="fas fa-user mr-1"></i>Cliente</label>
                    <select class="form-control" name="cliente_id">
                        <option value="">Cliente general</option>
                        @foreach($clientes as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->user?->name }} — {{ $c->celular }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-lg-3 col-md-6">
                    <label><i class="fas fa-wallet mr-1"></i>Medio de pago</label>
                    <select class="form-control" name="medio_pago_id" required>
                        @foreach($medios as $m)
                            <option value="{{ $m->id }}">{{ $m->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-lg-2 col-md-4">
                    <label><i class="fas fa-tag mr-1"></i>Descuento (S/)</label>
                    <input class="form-control" type="number" name="descuento"
                        id="descuento" min="0" step="0.01" value="0">
                </div>

                <div class="form-group col-lg-3 col-md-8">
                    <label><i class="fas fa-comment-alt mr-1"></i>Observaciones</label>
                    <input class="form-control" name="observaciones"
                        maxlength="2000" placeholder="Opcional">
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="font-weight-bold mb-0">Productos de la venta</h5>
                <button type="button" class="btn btn-sm btn-outline-primary" id="agregarFila">
                    <i class="fas fa-plus mr-1"></i> Agregar producto
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover marisol-tabla" id="tablaItems">
                    <thead>
                        <tr>
                            <th class="text-left" style="min-width:180px">Producto</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center" style="min-width:130px">Modalidad</th>
                            <th class="text-center" style="min-width:140px">Valor ingresado</th>
                            <th class="text-right">Precio unitario</th>
                            <th class="text-right">Unidades calculadas</th>
                            <th class="text-right">Subtotal</th>
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <div class="marisol-resumen-venta">
                <div class="marisol-resumen-linea">
                    <span>Subtotal de productos</span>
                    <strong>S/ <span id="subtotalVista">0.00</span></strong>
                </div>
                <div class="marisol-resumen-total">
                    <span>Total a cobrar</span>
                    <strong>S/ <span id="totalVista">0.00</span></strong>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" id="btnRegistrarVenta" class="btn btn-success"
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

@section('css')
<style>
    .marisol-datos-venta .form-group {
        margin-bottom: 1rem;
    }

    .marisol-datos-venta label {
        font-size: .88rem;
        font-weight: 700;
        color: #38291f;
        margin-bottom: .4rem;
    }

    .marisol-datos-venta label i {
        color: #a47a46;
    }

    .marisol-ventas .marisol-tabla {
        min-width: 1050px;
        margin-bottom: 0;
        font-size: .88rem;
    }

    .marisol-ventas .marisol-tabla th {
        vertical-align: middle;
        white-space: nowrap;
    }

    .marisol-ventas .marisol-tabla td {
        vertical-align: middle;
    }

    .marisol-ventas .marisol-tabla td:nth-child(1) {
        text-align: left;
    }

    .marisol-ventas .marisol-tabla td:nth-child(2),
    .marisol-ventas .marisol-tabla td:nth-child(3),
    .marisol-ventas .marisol-tabla td:nth-child(4),
    .marisol-ventas .marisol-tabla td:nth-child(8) {
        text-align: center;
    }

    .marisol-ventas .marisol-tabla td:nth-child(5),
    .marisol-ventas .marisol-tabla td:nth-child(6),
    .marisol-ventas .marisol-tabla td:nth-child(7) {
        text-align: right;
        white-space: nowrap;
    }

    .marisol-ventas .marisol-tabla .form-control {
        min-width: 95px;
        font-size: .85rem;
    }

    .marisol-resumen-venta {
        padding: .9rem 1.25rem;
        background: #faf8f6;
        border: 1px solid #e8dfd7;
        border-radius: 9px;
    }
    .marisol-total-venta {
        color: #38291f;
        font-weight: 800;
        margin: .5rem 0 0;
    }

    /* Datos principales de la venta */
    .marisol-datos-venta {
        display: grid !important;
        grid-template-columns: 1.25fr 1fr .75fr 1.5fr;
        gap: 18px;
        align-items: end;
        margin: 0;
    }

    .marisol-datos-venta > .form-group {
        width: auto;
        max-width: none;
        padding: 0;
        margin: 0;
        min-width: 0;
    }

    .marisol-datos-venta label {
        display: block;
        font-size: .86rem;
        font-weight: 700;
        color: #38291f;
        margin-bottom: 7px;
    }

    .marisol-datos-venta .form-control {
        min-height: 42px;
        border: 1px solid #e3d9cf;
        border-radius: 8px;
        background: #fff;
    }

    .marisol-datos-venta .form-control:focus {
        border-color: #c49a61;
        box-shadow: 0 0 0 .15rem rgba(196,154,97,.16);
    }

    @media (max-width: 991.98px) {
        .marisol-datos-venta {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .marisol-datos-venta {
            grid-template-columns: 1fr;
            gap: 13px;
        }
    }

    .marisol-ventas .card-header {
        padding: 16px 20px;
    }

    .marisol-ventas .card-body {
        padding: 22px;
    }

    .marisol-ventas .marisol-tabla thead th {
        background: #f8f5f1;
        color: #5b4434;
        padding: 13px 10px;
        border-bottom: 2px solid #e8dfd7;
    }

    .marisol-ventas .marisol-tabla tbody td {
        padding: 12px 10px;
    }

    .marisol-resumen-venta {
        margin-top: 18px;
        padding: 18px 22px;
        background: #faf8f6;
        border: 1px solid #e8dfd7;
        border-radius: 12px;
    }

    .marisol-total-venta {
        color: #38291f;
        font-size: 1.65rem;
        font-weight: 800;
        margin-top: 8px;
    }

    .marisol-ventas .card-footer {
        padding: 16px 22px;
        background: #fff;
    }

    .marisol-ventas .card-footer .btn {
        min-width: 145px;
        border-radius: 8px;
        padding: 9px 16px;
        font-weight: 600;
    }

    /* Tabla de productos: presentación elegante */
    .marisol-ventas #tablaItems {
        min-width: 1180px;
        border-collapse: separate;
        border-spacing: 0;
        border: 0;
        margin-bottom: 0;
        color: #49372b;
    }

    .marisol-ventas #tablaItems thead th {
        background: #f5f0ea;
        color: #604832;
        font-size: .78rem;
        font-weight: 800;
        letter-spacing: .035em;
        text-transform: uppercase;
        padding: 16px 12px;
        border: 0;
        border-bottom: 2px solid #e7dbce;
        vertical-align: middle;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        border-top: 1px solid #eee7df;
        background: #fff;
    }

    .marisol-ventas #tablaItems tbody tr:hover td {
        background: #fdfaf7;
    }

    /* Desplegables */
    .marisol-ventas #tablaItems select.form-control {
        height: 46px;
        min-width: 125px;
        padding: 8px 34px 8px 12px;
        border: 1px solid #dfd2c5;
        border-radius: 9px;
        background-color: #fff;
        color: #49372b;
        font-size: .88rem;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(56,41,31,.04);
        transition: border-color .2s, box-shadow .2s;
    }

    .marisol-ventas #tablaItems select.producto {
        min-width: 220px;
    }

    .marisol-ventas #tablaItems select.modo {
        min-width: 145px;
        background-color: #faf7f3;
    }

    .marisol-ventas #tablaItems select.form-control:focus,
    .marisol-ventas #tablaItems input.form-control:focus {
        border-color: #b88b58;
        box-shadow: 0 0 0 3px rgba(184,139,88,.15);
        outline: none;
    }

    /* Casilla donde se escribe cantidad o importe */
    .marisol-ventas #tablaItems input.valor {
        min-width: 135px;
        height: 46px;
        padding: 8px 12px;
        border: 1px solid #d9cabc;
        border-radius: 9px;
        background: #fffdfb;
        color: #38291f;
        font-size: 1rem;
        font-weight: 700;
        text-align: center;
    }

    .marisol-ventas #tablaItems .etiqueta-valor {
        color: #8a7665;
        font-size: .76rem;
        font-weight: 700;
        margin-bottom: 6px !important;
    }

    /* Información de inventario y precios */
    .marisol-ventas #tablaItems td.stock {
        color: #527448;
        font-size: .95rem;
        font-weight: 800;
        text-align: center;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems td.precio {
        color: #70583f;
        font-weight: 700;
        white-space: nowrap;
        text-align: right;
    }

    .marisol-ventas #tablaItems td.calculado {
        color: #70583f;
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems td.linea {
        color: #38291f;
        font-size: 1rem;
        font-weight: 800;
        text-align: right;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems .btn-outline-danger {
        border-radius: 8px;
        padding: 8px 11px;
    }

    /* Resumen de la venta */
    .marisol-ventas .marisol-resumen-venta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        max-width: 390px;
        margin: 22px 0 0 auto;
        padding: 18px 22px;
        background: #faf7f3;
        border: 1px solid #e8ded3;
        border-radius: 13px;
    }

    .marisol-resumen-linea,
    .marisol-resumen-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        gap: 25px;
    }

    .marisol-resumen-linea {
        color: #786656;
        font-size: .92rem;
    }

    .marisol-resumen-linea strong {
        color: #574332;
        font-weight: 700;
    }

    .marisol-resumen-total {
        padding-top: 12px;
        border-top: 1px solid #e5d9cd;
        color: #38291f;
        font-size: 1rem;
        font-weight: 800;
    }

    .marisol-resumen-total strong {
        color: #79532f;
        font-size: 1.55rem;
        font-weight: 900;
        white-space: nowrap;
    }

    @media (max-width: 767.98px) {
        .marisol-ventas .marisol-resumen-venta {
            width: 100%;
            max-width: none;
        }
    }

    /* Diseño compacto y elegante para productos */
    .marisol-ventas #tablaItems {
        min-width: 970px;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
        font-size: .82rem;
    }

    .marisol-ventas #tablaItems thead th {
        padding: 10px 8px;
        background: #f7f4f0;
        color: #70543c;
        border: 0;
        border-bottom: 1px solid #e9dfd5;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .02em;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems tbody td {
        padding: 8px;
        border-top: 1px solid #f0ebe6;
        vertical-align: middle;
    }

    .marisol-ventas #tablaItems select.form-control {
        height: 34px;
        min-width: 105px;
        padding: 4px 25px 4px 8px;
        border: 1px solid #ded4ca;
        border-radius: 6px;
        background-color: #fff;
        color: #49372b;
        font-size: .79rem;
        box-shadow: none;
    }

    .marisol-ventas #tablaItems select.producto {
        min-width: 165px;
    }

    .marisol-ventas #tablaItems select.modo {
        min-width: 112px;
        background-color: #faf8f5;
    }

    .marisol-ventas #tablaItems input.valor {
        height: 34px;
        min-width: 85px;
        max-width: 105px;
        padding: 4px 7px;
        border: 1px solid #ded4ca;
        border-radius: 6px;
        background: #fff;
        color: #38291f;
        font-size: .84rem;
        font-weight: 600;
        text-align: center;
        box-shadow: none;
    }

    .marisol-ventas #tablaItems select:focus,
    .marisol-ventas #tablaItems input:focus {
        border-color: #b9956c;
        box-shadow: 0 0 0 2px rgba(185,149,108,.12);
        outline: none;
    }

    .marisol-ventas #tablaItems .etiqueta-valor {
        margin-bottom: 3px !important;
        color: #8b7969;
        font-size: .69rem;
    }

    .marisol-ventas #tablaItems td.stock {
        color: #66805b;
        font-weight: 700;
        text-align: center;
    }

    .marisol-ventas #tablaItems td.precio,
    .marisol-ventas #tablaItems td.calculado {
        color: #665342;
        font-size: .8rem;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems td.linea {
        color: #49372b;
        font-weight: 800;
        white-space: nowrap;
    }

    .marisol-ventas #tablaItems .btn {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: .75rem;
    }

    .marisol-ventas .marisol-resumen-venta {
        max-width: 300px;
        margin: 14px 0 0 auto;
        padding: 8px 2px;
        gap: 6px;
        background: transparent;
        border: 0;
        border-radius: 0;
    }

    .marisol-ventas .marisol-resumen-linea {
        font-size: .82rem;
    }

    .marisol-ventas .marisol-resumen-total {
        padding-top: 8px;
        font-size: .9rem;
    }

    .marisol-ventas .marisol-resumen-total strong {
        font-size: 1.2rem;
        color: #8b663e;
    }

    /* Tabla limpia: sin bordes negros entre celdas */
    .marisol-ventas .table-responsive {
        border: 1px solid #eee7df !important;
        border-radius: 10px;
        overflow-x: auto;
        overflow-y: hidden;
        background: #fff;
    }

    .marisol-ventas #tablaItems {
        border: 0 !important;
        border-collapse: separate !important;
        border-spacing: 0 !important;
        background: #fff;
    }

    .marisol-ventas #tablaItems th,
    .marisol-ventas #tablaItems td {
        border: 0 !important;
        box-shadow: none !important;
    }

    .marisol-ventas #tablaItems thead th {
        background: #f8f5f1 !important;
        color: #765d47 !important;
        border-bottom: 1px solid #eae2d9 !important;
        padding: 11px 10px !important;
    }

    .marisol-ventas #tablaItems tbody td {
        background: #fff !important;
        border-bottom: 1px solid #f0ebe5 !important;
        padding: 10px !important;
    }

    .marisol-ventas #tablaItems tbody tr:last-child td {
        border-bottom: 0 !important;
    }

    .marisol-ventas #tablaItems tbody tr:hover td {
        background: #fdfbf8 !important;
    }

    .marisol-ventas #tablaItems select.form-control,
    .marisol-ventas #tablaItems input.valor {
        border: 1px solid #e3d9cf !important;
        border-radius: 7px !important;
        box-shadow: none !important;
    }

    .marisol-ventas #tablaItems select.form-control:focus,
    .marisol-ventas #tablaItems input.valor:focus {
        border-color: #bd9a72 !important;
        box-shadow: 0 0 0 2px rgba(189,154,114,.13) !important;
    }

    .marisol-ventas #tablaItems .linea {
        color: #705033;
    }

    .marisol-ventas .table-responsive::-webkit-scrollbar {
        height: 7px;
    }

    .marisol-ventas .table-responsive::-webkit-scrollbar-track {
        background: #f6f2ed;
        border-radius: 10px;
    }

    .marisol-ventas .table-responsive::-webkit-scrollbar-thumb {
        background: #d8cabb;
        border-radius: 10px;
    }

    /* Alineación final y uniforme de las filas */
    .marisol-ventas #tablaItems {
        min-width: 1040px;
        table-layout: auto;
    }

    .marisol-ventas #tablaItems thead th {
        height: 39px;
        padding: 10px 9px !important;
        vertical-align: middle !important;
        text-align: center;
    }

    .marisol-ventas #tablaItems tbody td {
        height: 76px;
        padding: 9px 10px !important;
        vertical-align: middle !important;
        text-align: center;
    }

    .marisol-ventas #tablaItems tbody td:first-child {
        text-align: left;
        min-width: 185px;
    }

    .marisol-ventas #tablaItems tbody td:nth-child(4) {
        min-width: 135px;
        text-align: center;
    }

    .marisol-ventas #tablaItems .etiqueta-valor {
        display: block;
        height: 15px;
        line-height: 15px;
        margin: 0 0 4px !important;
        color: #927e6c;
        font-size: .69rem;
        font-weight: 600;
        text-align: center;
    }

    .marisol-ventas #tablaItems input.valor {
        display: block;
        width: 100%;
        max-width: 100px;
        height: 34px;
        margin: 0 auto;
        text-align: center;
        line-height: 1.2;
    }

    .marisol-ventas #tablaItems select.form-control {
        display: block;
        height: 34px;
        margin: 0 auto;
        line-height: 1.3;
    }

    .marisol-ventas #tablaItems select.producto {
        width: 100%;
        min-width: 165px;
        margin: 0;
    }

    .marisol-ventas #tablaItems select.modo {
        width: 112px;
    }

    .marisol-ventas #tablaItems td.stock,
    .marisol-ventas #tablaItems td.precio,
    .marisol-ventas #tablaItems td.calculado,
    .marisol-ventas #tablaItems td.linea {
        vertical-align: middle !important;
        text-align: center;
    }

    .marisol-ventas #tablaItems td.linea {
        font-size: .9rem;
        font-weight: 800;
    }

    .marisol-ventas #tablaItems td:last-child {
        width: 65px;
    }
</style>
@stop

@section('js')
@php
    $productosData = $productos->map(function ($p) {
        return [
            'id' => $p->id,
            'nombre' => $p->nombre,
            'stock' => (float) $p->stock_actual,
            'precio' => (float) $p->precio_por_unidad,
            'unidad' => $p->unidadMedida?->abreviatura,
        ];
    })->values();
@endphp

<script type="application/json" id="productos-data">{!! json_encode($productosData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>
<script>
(function () {
    const productos = JSON.parse(
    document.getElementById('productos-data').textContent
);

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

    document.querySelector('#formVenta').addEventListener('submit', async event => {
        event.preventDefault();

        if (!tbody.querySelector('tr')) {
            Swal.fire({
                icon: 'warning',
                title: 'Agrega productos',
                text: 'Debes agregar al menos un producto a la venta.',
                confirmButtonText: 'Entendido'
            });
            return;
        }

        try {
            const respuesta = await fetch(
                "{{ route('ventas.verificar-caja') }}",
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (!respuesta.ok) {
                throw new Error('No se pudo verificar la caja.');
            }

            const datos = await respuesta.json();

            if (!datos.abierta) {
                Swal.fire({
                    icon: 'warning',
                    title: '¡Debes abrir la caja!',
                    text: 'No hay una caja abierta hoy. Abre la caja antes de registrar una venta.',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#28a745'
                });
                return;
            }

            document.querySelector('#formVenta').submit();

        } catch (error) {
            Swal.fire({
                icon: 'error',
                title: 'Error de verificación',
                text: 'No se pudo comprobar el estado de la caja. Intenta nuevamente.'
            });
        }
    });

    agregar();
})();
</script>
@stop
