@extends('adminlte::page')

@section('title', 'Producción')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo">
                <i class="fas fa-industry mr-2"></i>
                Producción
            </h1>
            <p class="marisol-subtitulo mb-0">
                Control de elaboraciones, consumo de insumos y productos terminados.
            </p>
        </div>

        @can('produccion.registrar')
            <a href="{{ route('producciones.create') }}" class="btn btn-success">
                <i class="fas fa-plus mr-1"></i>
                Registrar producción
            </a>
        @endcan
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-primary">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="card-title font-weight-bold mb-0">
                    <i class="fas fa-clipboard-list mr-2"></i>
                    Registro de producciones
                </h3>

                <span class="text-muted small">
                    {{ $producciones->total() }}
                    {{ $producciones->total() === 1 ? 'registro' : 'registros' }}
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 marisol-tabla">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Receta</th>
                            <th class="text-right">Cantidad programada</th>
                            <th>Estado</th>
                            <th>Responsable</th>
                            <th>Fecha de registro</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($producciones as $produccion)
                            <tr>
                                <td>
                                    <strong>{{ $produccion->codigo }}</strong>
                                </td>

                                <td>
                                    {{ $produccion->producto->nombre ?? 'Producto no disponible' }}
                                </td>

                                <td>
                                    {{ $produccion->receta->nombre ?? 'Receta no disponible' }}
                                </td>

                                <td class="text-right">
                                    {{ number_format((float) $produccion->cantidad_producir, 4) }}
                                </td>

                                <td>
                                    @if($produccion->estado === 'pendiente')
                                        <span class="marisol-estado badge-warning">
                                            <i class="fas fa-clock mr-1"></i>
                                            Pendiente
                                        </span>
                                    @elseif($produccion->estado === 'finalizada')
                                        <span class="marisol-estado badge-success">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Finalizada
                                        </span>
                                    @else
                                        <span class="marisol-estado badge-secondary">
                                            {{ ucfirst($produccion->estado) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $produccion->usuario->name ?? 'Usuario eliminado' }}
                                </td>

                                <td>
                                    {{ $produccion->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-center text-nowrap">
                                    <a href="{{ route('producciones.show', $produccion) }}"
                                       class="btn btn-sm btn-info"
                                       title="Consultar detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($produccion->estado === 'pendiente')
                                        @can('produccion.registrar')
                                            <a href="{{ route('producciones.edit', $produccion) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Editar producción">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                    @endif

                                    @if($produccion->estado === 'pendiente')
                                        @can('produccion.finalizar')
                                            <a href="{{ route('producciones.cerrar', $produccion) }}"
                                               class="btn btn-sm btn-success"
                                               title="Cerrar producción">
                                                <i class="fas fa-clipboard-check"></i>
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
                                                        class="btn btn-sm btn-danger"
                                                        title="Eliminar producción">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endrole
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="marisol-vacio text-center py-5">
                                        <i class="fas fa-industry fa-3x mb-3 d-block"></i>
                                        <h5 class="font-weight-bold">Todavía no hay producciones</h5>
                                        <p class="text-muted mb-0">
                                            Cuando registres una producción, aparecerá en este listado.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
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
        if (confirm('¿Deseas eliminar esta producción pendiente?')) {
            form.submit();
        }
        return;
    }

    Swal.fire({
        title: '¿Eliminar producción?',
        text: 'Solo se puede eliminar si está pendiente y no tiene movimientos de inventario.',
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
@stop