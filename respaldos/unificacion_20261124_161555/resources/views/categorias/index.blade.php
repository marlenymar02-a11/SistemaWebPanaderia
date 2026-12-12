@extends('adminlte::page')
@section('title', 'Categorías')
@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div><h1 class="marisol-titulo mb-1"><i class="fas fa-tags mr-2"></i>Categorías</h1><p class="marisol-subtitulo mb-0">Clasificación de productos e insumos.</p></div>
    <button class="btn btn-marisol-dorado mt-2" data-toggle="modal" data-target="#modalCategoria"><i class="fas fa-plus mr-1"></i>Nueva categoría</button>
</div>
@stop
@section('content')
<div class="card card-outline" style="border-top:3px solid #6B3E2E">
    <div class="card-body">
        <form class="form-inline mb-3" method="GET">
            <input class="form-control mr-2 mb-2" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar categoría">
            <select class="form-control mr-2 mb-2" name="tipo"><option value="">Todos los tipos</option><option value="producto" @selected(request('tipo')==='producto')>Productos</option><option value="insumo" @selected(request('tipo')==='insumo')>Insumos</option></select>
            <button class="btn btn-secondary mb-2"><i class="fas fa-search"></i> Buscar</button>
        </form>
        <div class="table-responsive"><table class="table table-hover">
            <thead><tr><th>Categoría</th><th>Tipo</th><th>Registros asociados</th><th>Estado</th><th></th></tr></thead>
            <tbody>
            @forelse($categorias as $categoria)
            <tr>
                <td class="font-weight-bold">{{ $categoria->nombre }}<div class="small text-muted">{{ $categoria->descripcion }}</div></td>
                <td>{{ $categoria->tipo === 'producto' ? 'Producto' : 'Insumo' }}</td>
                <td>{{ $categoria->productos_count + $categoria->insumos_count }}</td>
                <td><span class="badge badge-{{ $categoria->activo ? 'success' : 'secondary' }}">{{ $categoria->activo ? 'Activa' : 'Inactiva' }}</span></td>
                <td class="text-right">
                    <form method="POST" action="{{ route('categorias.update', $categoria) }}" class="d-inline">@csrf @method('PUT')
                        <input type="hidden" name="nombre" value="{{ $categoria->nombre }}"><input type="hidden" name="descripcion" value="{{ $categoria->descripcion }}"><input type="hidden" name="activo" value="{{ $categoria->activo ? 0 : 1 }}">
                        <button class="btn btn-sm btn-outline-secondary" title="{{ $categoria->activo ? 'Desactivar' : 'Activar' }}"><i class="fas fa-power-off"></i></button>
                    </form>
                    @if(($categoria->productos_count + $categoria->insumos_count) === 0)
                    <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button></form>
                    @endif
                </td>
            </tr>
            @empty<tr><td colspan="5" class="text-center text-muted py-4">No hay categorías registradas.</td></tr>@endforelse
            </tbody>
        </table></div>
        {{ $categorias->links() }}
    </div>
</div>
<div class="modal fade" id="modalCategoria" tabindex="-1"><div class="modal-dialog"><form method="POST" action="{{ route('categorias.store') }}" class="modal-content">@csrf
    <div class="modal-header"><h5 class="modal-title">Nueva categoría</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
    <div class="modal-body">
        <div class="form-group"><label>Nombre</label><input name="nombre" class="form-control" maxlength="100" required></div>
        <div class="form-group"><label>Tipo</label><select name="tipo" class="form-control" required><option value="producto">Producto</option><option value="insumo">Insumo</option></select></div>
        <div class="form-group"><label>Descripción (opcional)</label><input name="descripcion" class="form-control" maxlength="255"></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button class="btn btn-marisol-dorado">Guardar categoría</button></div>
</form></div></div>
@stop
