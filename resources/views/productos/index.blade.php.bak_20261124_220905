@extends('adminlte::page')
@section('title','Productos')
@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap"><div><h1 class="marisol-titulo mb-1"><i class="fas fa-bread-slice mr-2"></i>Productos</h1><p class="marisol-subtitulo mb-0">Administra productos y presentaciones de venta.</p></div><a href="{{ route('productos.create') }}" class="btn btn-marisol-dorado mt-2"><i class="fas fa-plus mr-1"></i>Nuevo producto</a></div>
@stop
@section('content')
<div class="card card-outline" style="border-top:3px solid #6B3E2E"><div class="card-body">
<form method="GET" class="form-inline mb-3"><input name="buscar" value="{{ request('buscar') }}" class="form-control mr-2 mb-2" placeholder="Buscar producto"><select name="estado" class="form-control mr-2 mb-2"><option value="">Todos</option><option value="1" @selected(request('estado')==='1')>Activos</option><option value="0" @selected(request('estado')==='0')>Inactivos</option></select><button class="btn btn-secondary mb-2"><i class="fas fa-search"></i> Buscar</button></form>
<div class="table-responsive"><table class="table table-hover"><thead><tr><th>Producto</th><th>Categoría</th><th>Presentación</th><th>Precio</th><th>Precio / unidad</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($productos as $p)<tr><td class="font-weight-bold">{{ $p->nombre }}<div class="small text-muted">{{ $p->descripcion }}</div></td><td>{{ $p->categoria->nombre }}</td><td>{{ rtrim(rtrim(number_format((float)$p->cantidad_presentacion,3,'.',''),'0'),'.') }} {{ $p->unidadMedida->abreviatura }}</td><td>S/ {{ number_format($p->precio_presentacion,2) }}</td><td>S/ {{ number_format($p->precio_por_unidad,4) }}</td><td><span class="badge badge-{{ $p->activo?'success':'secondary' }}">{{ $p->activo?'Activo':'Inactivo' }}</span></td><td class="text-nowrap"><a href="{{ route('productos.edit',$p) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a><form method="POST" action="{{ route($p->activo?'productos.destroy':'productos.activar',$p) }}" class="d-inline" onsubmit="return confirm('¿Confirmas esta operación?')">@csrf @if($p->activo) @method('DELETE') @else @method('PATCH') @endif<button class="btn btn-sm btn-{{ $p->activo?'danger':'success' }}"><i class="fas fa-{{ $p->activo?'ban':'check' }}"></i></button></form></td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">No hay productos registrados.</td></tr>@endforelse
</tbody></table></div>{{ $productos->links() }}
</div></div>
@stop
