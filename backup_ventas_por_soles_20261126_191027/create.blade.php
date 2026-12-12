@extends('adminlte::page')
@section('title','Nueva venta')
@section('content_header')<h1>Registrar venta</h1>@stop
@section('content')
@if(!$productos->count())<div class="alert alert-warning">No hay productos activos con stock disponible. Registra producción o revisa el inventario.</div>@endif
<form method="POST" action="{{ route('ventas.store') }}" id="formVenta">@csrf
<div class="card card-outline card-primary"><div class="card-header"><h3 class="card-title">Datos de la venta</h3></div><div class="card-body">
<div class="form-row"><div class="form-group col-md-4"><label>Cliente</label><select class="form-control" name="cliente_id"><option value="">Cliente general</option>@foreach($clientes as $c)<option value="{{ $c->id }}">{{ $c->user?->name }} — {{ $c->celular }}</option>@endforeach</select></div><div class="form-group col-md-4"><label>Medio de pago</label><select class="form-control" name="medio_pago_id" required>@foreach($medios as $m)<option value="{{ $m->id }}">{{ $m->nombre }}</option>@endforeach</select></div><div class="form-group col-md-4"><label>Descuento (S/)</label><input class="form-control" type="number" name="descuento" id="descuento" min="0" step="0.01" value="0"></div></div>
<div class="form-group"><label>Observaciones</label><input class="form-control" name="observaciones" maxlength="2000"></div>
<hr><div class="d-flex justify-content-between align-items-center mb-2"><h5>Productos</h5><button type="button" class="btn btn-sm btn-outline-primary" id="agregarFila"><i class="fas fa-plus mr-1"></i> Agregar producto</button></div>
<div class="table-responsive"><table class="table table-bordered" id="tablaItems"><thead><tr><th style="width:48%">Producto</th><th>Stock</th><th style="width:16%">Cantidad</th><th>Precio unitario</th><th>Subtotal</th><th></th></tr></thead><tbody></tbody></table></div>
<div class="text-right"><h5>Subtotal: S/ <span id="subtotalVista">0.00</span></h5><h4>Total: S/ <span id="totalVista">0.00</span></h4></div>
</div><div class="card-footer"><button class="btn btn-primary" {{ !$productos->count() || !$medios->count()?'disabled':'' }}><i class="fas fa-check mr-1"></i> Registrar venta</button> <a href="{{ route('ventas.index') }}" class="btn btn-secondary">Cancelar</a></div></div>
</form>
@stop
@section('js')
<script>
(function(){
const productos = {{ \Illuminate\Support\Js::from($productos->map(function ($p) {
    return [
        'id' => $p->id,
        'nombre' => $p->nombre,
        'stock' => (float) $p->stock_actual,
        'precio' => (float) $p->precio_por_unidad,
        'unidad' => $p->unidadMedida?->abreviatura,
    ];
})->values()) }};
const tbody=document.querySelector('#tablaItems tbody');let n=0;
function recalcular(){let sub=0;tbody.querySelectorAll('tr').forEach(tr=>{const s=Number(tr.querySelector('.cantidad').value||0)*Number(tr.querySelector('.producto').selectedOptions[0]?.dataset.precio||0);tr.querySelector('.linea').textContent=s.toFixed(2);sub+=s;});const desc=Number(document.querySelector('#descuento').value||0);document.querySelector('#subtotalVista').textContent=sub.toFixed(2);document.querySelector('#totalVista').textContent=Math.max(0,sub-desc).toFixed(2);}
function agregar(){const i=n++;const tr=document.createElement('tr');let opts='<option value="">Seleccionar...</option>'+productos.map(p=>`<option value="${p.id}" data-stock="${p.stock}" data-precio="${p.precio}">${p.nombre}</option>`).join('');tr.innerHTML=`<td><select class="form-control producto" name="items[${i}][producto_id]" required>${opts}</select></td><td class="stock">—</td><td><input class="form-control cantidad" type="number" name="items[${i}][cantidad]" min="0.0001" step="0.0001" value="1" required></td><td class="precio">—</td><td class="linea">0.00</td><td><button type="button" class="btn btn-sm btn-outline-danger quitar"><i class="fas fa-trash"></i></button></td>`;tbody.appendChild(tr);tr.querySelector('.producto').addEventListener('change',()=>{const o=tr.querySelector('.producto').selectedOptions[0];tr.querySelector('.stock').textContent=o.dataset.stock??'—';tr.querySelector('.precio').textContent=o.dataset.precio?'S/ '+Number(o.dataset.precio).toFixed(4):'—';recalcular();});tr.querySelector('.cantidad').addEventListener('input',recalcular);tr.querySelector('.quitar').addEventListener('click',()=>{tr.remove();recalcular();});}
document.querySelector('#agregarFila').addEventListener('click',agregar);document.querySelector('#descuento').addEventListener('input',recalcular);
document.querySelector('#formVenta').addEventListener('submit',e=>{if(!tbody.querySelector('tr')){e.preventDefault();alert('Agrega al menos un producto.');}});
agregar();
})();
</script>
@stop