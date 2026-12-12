@extends('adminlte::page')

@section('title', 'Presentaciones de insumo')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">Presentaciones del insumo</h1>
            <p class="marisol-subtitulo mb-0">{{ $insumo->nombre }} · Unidad base: {{ $insumo->unidadMedida?->nombre ?? 'No definida' }}</p>
        </div>
        <div>
            @can('compras.crear')
                <a href="{{ route('presentaciones.create', $insumo) }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-1"></i> Nueva presentación
                </a>
            @endcan
            <a href="{{ route('compras.create') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Compras
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card marisol-card">
        <div class="card-body table-responsive">
            <table class="table table-hover marisol-tabla">
                <thead>
                    <tr><th>Nombre</th><th>Tipo</th><th>Contenido</th><th>Estado</th><th class="text-center">Acciones</th></tr>
                </thead>

                <tbody>
                    @forelse($presentaciones as $presentacion)
                        <tr>
                            {{-- Nombre --}}
                            <td class="font-weight-bold">
                                {{ $presentacion->nombre }}
                            </td>

                            {{-- Tipo --}}
                            <td>
                                @if($presentacion->tipo_contenido === 'medida')
                                    <span class="badge badge-info">Medida</span>
                                @elseif($presentacion->tipo_contenido === 'unidades')
                                    <span class="badge badge-primary">Unidades</span>
                                @else
                                    <span class="badge badge-warning">Compuesta</span>
                                @endif
                            </td>

                            {{-- Contenido --}}
                            <td>
                                @if($presentacion->tipo_contenido === 'medida')
                                    {{ rtrim(rtrim(number_format((float) $presentacion->cantidad_contenido, 4, '.', ''), '0'), '.') }}
                                    {{ $presentacion->unidadMedida?->abreviatura ?? $presentacion->unidadMedida?->nombre }}

                                @elseif($presentacion->tipo_contenido === 'unidades')
                                    {{ $presentacion->unidades_por_presentacion }} unidades

                                @else
                                    {{ rtrim(rtrim(number_format((float) $presentacion->unidades_por_presentacion, 4, '.', ''), '0'), '.') }}
                                    ×
                                    {{ rtrim(rtrim(number_format((float) ($presentacion->cantidad_contenido ?? $presentacion->gramos_por_unidad), 4, '.', ''), '0'), '.') }}                                
                                    {{ $presentacion->unidadMedida?->abreviatura ?? ($presentacion->gramos_por_unidad ? 'g' : '') }}
                                @endif
                            </td>

                            {{-- Estado --}}
                            <td>
                                @if($presentacion->activo)
                                    <span class="badge badge-success">Activa</span>
                                @else
                                    <span class="badge badge-secondary">Inactiva</span>
                                @endif
                            </td>

                            {{-- Acciones --}}
                            <td class="text-center">
                                @can('compras.editar')
                                    <a href="{{ route('presentaciones.edit', [$insumo, $presentacion]) }}"
                                    class="btn btn-sm btn-outline-warning"
                                    title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form method="POST"
                                        action="{{ route('presentaciones.estado', [$insumo, $presentacion]) }}"
                                        class="d-inline form-estado">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $presentacion->activo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $presentacion->activo ? 'Desactivar' : 'Activar' }}">
                                            <i class="fas {{ $presentacion->activo ? 'fa-toggle-off' : 'fa-toggle-on' }}"></i>
                                        </button>
                                    </form>
                                @endcan

                                @can('compras.eliminar')
                                    <form method="POST"
                                          action="{{ route('presentaciones.destroy', [$insumo, $presentacion]) }}"
                                          class="d-inline form-eliminar">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="marisol-vacio text-center py-4">
                                    Este insumo todavía no tiene presentaciones registradas.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
            {{ $presentaciones->links() }}
        </div>
    </div>
@stop


@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Confirmación para activar o desactivar presentaciones.
    document.querySelectorAll('.form-estado').forEach(function (form) {

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const boton = form.querySelector('button');
            const activar = boton.classList.contains('btn-outline-success');

            const mensaje = activar
                ? '¿Activar esta presentación?'
                : '¿Desactivar esta presentación?';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: mensaje,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Continuar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#8b5e3c'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm(mensaje)) {
                    form.submit();
                }
            }
        });

    });

    // Confirmación para eliminar presentaciones.
    document.querySelectorAll('.form-eliminar').forEach(function (form) {

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¿Eliminar presentación?',
                    text: 'Esta acción no se puede deshacer. Si tiene compras asociadas, el sistema impedirá eliminarla.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('¿Eliminar esta presentación?')) {
                    form.submit();
                }
            }
        });

    });

});
</script>
@endpush
