@extends('adminlte::page')

@section('title', 'Producción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="font-weight-bold">Producción</h1>
            <p class="text-muted mb-0">Control de elaboraciones y productos terminados.</p>
        </div>

        @can('produccion.registrar')
            <a href="{{ route('producciones.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Registrar producción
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
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Receta</th>
                        <th class="text-right">Cantidad</th>
                        <th>Estado</th>
                        <th>Responsable</th>
                        <th>Fecha</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($producciones as $produccion)
                        <tr>
                            <td><strong>{{ $produccion->codigo }}</strong></td>
                            <td>{{ $produccion->producto->nombre }}</td>
                            <td>{{ $produccion->receta->nombre }}</td>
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
                            <td class="text-right">
                                <a href="{{ route('producciones.show', $produccion) }}"
                                   class="btn btn-sm btn-outline-info"
                                   title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @role('administrador')
                                    <form method="POST"
                                          action="{{ route('producciones.destroy', $produccion) }}"
                                          class="d-inline form-eliminar-produccion">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar producción">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endrole
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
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

@push('js')
<script>
document.addEventListener('submit', function (event) {
    const form = event.target.closest('.form-eliminar-produccion');

    if (!form) {
        return;
    }

    event.preventDefault();

    if (typeof Swal === 'undefined') {
        console.error('SweetAlert2 no está disponible.');
        return;
    }

    Swal.fire({
        title: '¿Eliminar producción?',
        text: 'Solo se eliminará si está pendiente y no tiene movimientos de inventario vinculados.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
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
@endpush
@stop