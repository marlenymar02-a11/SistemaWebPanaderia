@php($actual = $producto ?? null)
<div class="card card-outline" style="border-top:3px solid #6B3E2E"><div class="card-body">
<div class="row">
    <div class="col-md-6 form-group"><label>Nombre del producto *</label><input name="nombre" class="form-control" maxlength="150" value="{{ old('nombre', $actual?->nombre) }}" required placeholder="Ej. Pan normal">@error('nombre')<small class="text-danger">{{ $message }}</small>@enderror</div>
    <div class="col-md-6 form-group"><label>Categoría *</label><div class="input-group"><select name="categoria_id" id="categoria_id" class="form-control" required><option value="">Seleccionar categoría</option>@foreach($categorias as $c)<option value="{{ $c->id }}" @selected(old('categoria_id', $actual?->categoria_id)==$c->id)>{{ $c->nombre }}</option>@endforeach</select><div class="input-group-append"><button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#modalCategoria"><i class="fas fa-plus"></i></button></div></div>@error('categoria_id')<small class="text-danger">{{ $message }}</small>@enderror</div>
    <div class="col-md-6 form-group"><label>Unidad de medida *</label><select name="unidad_medida_id" class="form-control" required><option value="">Seleccionar unidad</option>@foreach($unidades as $u)<option value="{{ $u->id }}" @selected(old('unidad_medida_id', $actual?->unidad_medida_id)==$u->id)>{{ $u->nombre }} ({{ $u->abreviatura }})</option>@endforeach</select>@error('unidad_medida_id')<small class="text-danger">{{ $message }}</small>@enderror</div>
    <div class="col-md-3 form-group"><label>Cantidad por presentación *</label><input type="number" name="cantidad_presentacion" class="form-control" min="0.001" step="0.001" value="{{ old('cantidad_presentacion', $actual?->cantidad_presentacion ?? 4) }}" required><small class="text-muted">Ejemplo: 4 panes</small>@error('cantidad_presentacion')<small class="text-danger">{{ $message }}</small>@enderror</div>
    <div class="col-md-3 form-group"><label>Precio de presentación (S/) *</label><input type="number" name="precio_presentacion" id="precio_presentacion" class="form-control" min="0" step="0.01" value="{{ old('precio_presentacion', $actual?->precio_presentacion ?? '1.00') }}" required>@error('precio_presentacion')<small class="text-danger">{{ $message }}</small>@enderror</div>
    <div class="col-12 form-group"><label>Descripción</label><textarea name="descripcion" class="form-control" rows="2" maxlength="500">{{ old('descripcion', $actual?->descripcion) }}</textarea></div>
    <div class="col-md-4 form-group"><label>Estado</label><select name="activo" class="form-control"><option value="1" @selected(old('activo', $actual?->activo ?? true))>Activo</option><option value="0" @selected((string)old('activo', $actual?->activo ?? true)==='0')>Inactivo</option></select></div>
</div>
<div class="alert alert-light border mb-0"><i class="fas fa-calculator mr-1"></i> Precio equivalente por unidad: <strong id="precioUnitario">S/ 0.25</strong></div>
</div><div class="card-footer d-flex justify-content-end"><a href="{{ route('productos.index') }}" class="btn btn-secondary mr-2">Cancelar</a><button class="btn btn-marisol-dorado"><i class="fas fa-save mr-1"></i>Guardar producto</button></div></div>
<div class="modal fade" id="modalCategoria" tabindex="-1"><div class="modal-dialog"><form id="formCategoriaRapida" class="modal-content">@csrf
<div class="modal-header"><h5 class="modal-title">Crear categoría de producto</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
<div class="modal-body"><input type="hidden" name="tipo" value="producto"><div class="form-group"><label>Nombre *</label><input name="nombre" class="form-control" required maxlength="100"></div><div class="form-group"><label>Descripción</label><input name="descripcion" class="form-control" maxlength="255"></div><div id="errorCategoria" class="text-danger small"></div></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button class="btn btn-marisol-dorado">Crear y seleccionar</button></div></form></div></div>
@stop
@section('adminlte_js')
@parent
<script>
(function(){
const cantidad=document.querySelector('[name="cantidad_presentacion"]'), precio=document.querySelector('[name="precio_presentacion"]'), salida=document.getElementById('precioUnitario');
function calcular(){const c=parseFloat(cantidad.value)||0,p=parseFloat(precio.value)||0;salida.textContent='S/ '+(c>0?p/c:0).toFixed(4);}
cantidad.addEventListener('input',calcular);precio.addEventListener('input',calcular);calcular();
document.getElementById('formCategoriaRapida').addEventListener('submit',async function(e){
e.preventDefault();const form=e.currentTarget,btn=form.querySelector('button[type="submit"],button:not([type])');btn.disabled=true;
try{const r=await fetch('{{ route('categorias.store') }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:new FormData(form)});const d=await r.json();if(!r.ok)throw new Error(d.message||Object.values(d.errors||{}).flat().join(' '));const op=new Option(d.nombre,d.id,true,true);document.getElementById('categoria_id').add(op);$('#modalCategoria').modal('hide');form.reset();document.getElementById('errorCategoria').textContent='';}
catch(err){document.getElementById('errorCategoria').textContent=err.message;}finally{btn.disabled=false;}
});
})();
</script>
@stop
