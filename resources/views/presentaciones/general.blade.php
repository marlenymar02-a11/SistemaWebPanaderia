
@extends('adminlte::page')

@section('title', 'Presentaciones de insumos')

@section('content_header')
    <h1 class="marisol-titulo mb-1">Presentaciones de insumos</h1>
    <p class="marisol-subtitulo">
        Consulta y administra las presentaciones comerciales registradas para tus insumos.
    </p>
@stop

@section('content')

    <div class="card marisol-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-box-open mr-2"></i>
                Listado de presentaciones
            </h3>

            <span class="text-muted">
                {{ $presentaciones->total() }} registros
            </span>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover marisol-tabla mb-0">
                <thead>
                    <tr>
                        <th>Insumo</th>
                        <th>Presentación</th>
                        <th>Tipo</th>
                        <th>Contenido</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($presentaciones as $presentacion)
                        <tr>
                            <td>
                                <strong>{{ $presentacion->insumo->nombre }}</strong>
                                <br>
                                <small class="text-muted">
                                    Unidad base:
                                    {{ $presentacion->insumo->unidadMedida?->abreviatura
                                        ?? $presentacion->insumo->unidadMedida?->nombre
                                        ?? 'No definida' }}
                                </small>
                            </td>

                            <td class="font-weight-bold">
                                {{ $presentacion->nombre }}
                            </td>

                            <td>
                                @if($presentacion->tipo_contenido === 'medida')
                                    <span class="badge badge-info">Medida</span>
                                @elseif($presentacion->tipo_contenido === 'unidades')
                                    <span class="badge badge-primary">Unidades</span>
                                @else
                                    <span class="badge badge-warning">Compuesta</span>
                                @endif
                            </td>

                            <td>
                                @if($presentacion->tipo_contenido === 'medida')
                                    {{ rtrim(rtrim(number_format((float) $presentacion->cantidad_contenido, 4, '.', ''), '0'), '.') }}
                                    {{ $presentacion->unidadMedida?->abreviatura
                                        ?? $presentacion->unidadMedida?->nombre }}

                                @elseif($presentacion->tipo_contenido === 'unidades')
                                    {{ rtrim(rtrim(number_format((float) $presentacion->unidades_por_presentacion, 4, '.', ''), '0'), '.') }}
                                    unidades

                                @else
                                    {{ rtrim(rtrim(number_format((float) $presentacion->unidades_por_presentacion, 4, '.', ''), '0'), '.') }}
                                    ×
                                    {{ rtrim(rtrim(number_format((float) ($presentacion->cantidad_contenido ?? $presentacion->gramos_por_unidad), 4, '.', ''), '0'), '.') }}
                                    {{ $presentacion->unidadMedida?->abreviatura
                                        ?? ($presentacion->gramos_por_unidad ? 'g' : '') }}
                                @endif
                            </td>

                            <td>
                                @if($presentacion->activo)
                                    <span class="badge badge-success">Activa</span>
                                @else
                                    <span class="badge badge-secondary">Inactiva</span>
                                @endif
                            </td>

                            <td class="text-center text-nowrap">

                                @can('compras.crear')
                                    <a href="{{ route('presentaciones.create', $presentacion->insumo) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Agregar presentación a este insumo">
                                        <i class="fas fa-plus"></i>
                                    </a>
                                @endcan

                                @can('compras.editar')
                                    <a href="{{ route('presentaciones.edit', [
                                            $presentacion->insumo,
                                            $presentacion
                                        ]) }}"
                                       class="btn btn-sm btn-outline-warning"
                                       title="Editar presentación">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('presentaciones.estado', [
                                              $presentacion->insumo,
                                              $presentacion
                                          ]) }}"
                                          class="d-inline form-estado">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $presentacion->activo
                                                    ? 'btn-outline-danger'
                                                    : 'btn-outline-success' }}"
                                                title="{{ $presentacion->activo
                                                    ? 'Desactivar'
                                                    : 'Activar' }}">
                                            <i class="fas {{ $presentacion->activo
                                                ? 'fa-toggle-off'
                                                : 'fa-toggle-on' }}"></i>
                                        </button>
                                    </form>
                                @endcan

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="marisol-vacio text-center py-4">
                                    <i class="fas fa-box-open fa-2x mb-2 text-muted"></i>
                                    <p class="mb-0">
                                        Todavía no hay presentaciones registradas.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($presentaciones->hasPages())
            <div class="card-footer">
                {{ $presentaciones->links() }}
            </div>
        @endif
    </div>

@stop

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.form-estado').forEach(function (form) {

        form.addEventListener('submit', function (event) {

            event.preventDefault();

            const boton = form.querySelector('button');
            const activar = boton.classList.contains('btn-outline-success');

            const mensaje = activar
                ? '¿Deseas activar esta presentación?'
                : '¿Deseas desactivar esta presentación?';

            if (window.Swal) {
                Swal.fire({
                    title: mensaje,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Continuar',
                    cancelButtonText: 'Cancelar'
                }).then(function (resultado) {
                    if (resultado.isConfirmed) {
                        form.submit();
                    }
                });
            } else if (confirm(mensaje)) {
                form.submit();
            }
        });

    });

});
</script>
@endpush
