@extends('adminlte::page')

@section('title', 'Produccion')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold">Produccion</h1>
            <p class="text-muted mb-0">Control de elaboraciones y productos terminados.</p>
        </div>

        @can('produccion.registrar')
            <a href="{{ route('producciones.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Registrar produccion
            </a>
        @endcan
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Codigo</th>
                        <th>Producto</th>
                        <th>Receta</th>
                        <th class="text-right">Cantidad programada</th>
                        <th>Estado</th>
                        <th>Responsable</th>
                        <th>Fecha</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($producciones as $produccion)
                        <tr>
                            <td>
                                <strong>{{ $produccion->codigo }}</strong>
                            </td>

                            <td>{{ $produccion->producto->nombre ?? 'Producto no disponible' }}</td>
                            <td>{{ $produccion->receta->nombre ?? 'Receta no disponible' }}</td>

                            <td class="text-right">
                                {{ number_format((float) $produccion->cantidad_producir, 4) }}
                            </td>

                            <td>
                                @if($produccion->estado === 'pendiente')
                                    <span class="badge badge-warning">Pendiente</span>
                                @elseif($produccion->estado === 'finalizada')
                                    <span class="badge badge-success">Finalizada</span>
                                @else
                                    <span class="badge badge-secondary">
                                        {{ ucfirst($produccion->estado) }}
                                    </span>
                                @endif
                            </td>

                            <td>{{ $produccion->usuario->name ?? 'Usuario eliminado' }}</td>
                            <td>{{ $produccion->created_at->format('d/m/Y H:i') }}</td>

                            <td class="text-right text-nowrap">
                                <a href="{{ route('producciones.show', $produccion) }}"
                                   class="btn btn-sm btn-outline-info"
                                   title="Consultar detalle">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($produccion->estado === 'pendiente')
                                    @can('produccion.finalizar')
                                        <a href="{{ route('producciones.cerrar', $produccion) }}"
                                           class="btn btn-sm btn-success"
                                           title="Cerrar produccion">
                                            <i class="fas fa-clipboard-check mr-1"></i>
                                            Cerrar
                                        </a>
                                    @endcan
                                @endif

                                @role('administrador')
                                    @if($produccion->estado === 'pendiente')
                                        <form method="POST"
                                              action="{{ route('producciones.destroy', $produccion) }}"
                                              class="d-inline form-eliminar-produccion">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar produccion">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endrole
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-industry fa-2x mb-2 d-block"></i>
                                No hay producciones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($producciones->hasPages())
            <div class="card-footer">
                {{ $producciones->links() }}
            </div>
        @endif
    </div>
@stop

@section('js')
<script>
document.addEventListener('submit', function (event) {
    const form = event.target.closest('.form-eliminar-produccion');

    if (!form) {
        return;
    }

    event.preventDefault();

    if (typeof Swal === 'undefined') {
        if (confirm('¿Deseas eliminar esta produccion pendiente?')) {
            form.submit();
        }
        return;
    }

    Swal.fire({
        title: '¿Eliminar produccion?',
        text: 'Solo se puede eliminar si esta pendiente y no tiene movimientos de inventario.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Si, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        focusCancel: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then(function (result) {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
</script>
@stop