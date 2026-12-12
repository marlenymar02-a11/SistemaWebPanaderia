@extends('adminlte::page')
@section('title','Insumos')
@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap"><div><h1 class="marisol-titulo mb-1"><i class="fas fa-boxes mr-2"></i>Insumos</h1><p class="marisol-subtitulo mb-0">Administra materias primas e insumos de producción.</p></div><a href="{{ route('insumos.create') }}" class="btn btn-marisol-dorado mt-2"><i class="fas fa-plus mr-1"></i>Nuevo insumo</a></div>
@stop
@section('content')
<div class="card card-outline" style="border-top:3px solid #6B3E2E"><div class="card-body">
<form method="GET" class="form-inline mb-3"><input name="buscar" value="{{ request('buscar') }}" class="form-control mr-2 mb-2" placeholder="Buscar insumo"><select name="estado" class="form-control mr-2 mb-2"><option value="">Todos</option><option value="1" @selected(request('estado')==='1')>Activos</option><option value="0" @selected(request('estado')==='0')>Inactivos</option></select><button class="btn btn-secondary mb-2"><i class="fas fa-search"></i> Buscar</button></form>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Insumo</th><th>Categoría</th><th>Unidad</th><th>Costo / unidad</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($insumos as $i)<tr><td class="font-weight-bold">{{ $i->nombre }}<div class="small text-muted">{{ $i->descripcion }}</div></td><td>{{ $i->categoria->nombre }}</td><td>{{ $i->unidadMedida->nombre }} ({{ $i->unidadMedida->abreviatura }})</td><td>S/ {{ number_format($i->costo_unitario,4) }}</td><td><span class="badge badge-{{ $i->activo?'success':'secondary' }}">{{ $i->activo?'Activo':'Inactivo' }}</span></td><td class="text-nowrap"><a href="{{ route('insumos.edit',$i) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route($i->activo?'insumos.destroy':'insumos.activar',$i) }}" class="d-inline" onsubmit="return confirm('¿Confirmas esta operación?')">@csrf @if($i->activo) @method('DELETE') @else @method('PATCH') @endif<button class="btn btn-sm btn-{{ $i->activo?'danger':'success' }}"><i class="fas fa-{{ $i->activo?'ban':'check' }}"></i></button></form></td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No hay insumos registrados.</td></tr>@endforelse
</tbody></table></div>{{ $insumos->links() }}
</div></div>
@stop
