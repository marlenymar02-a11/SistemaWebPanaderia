@extends('adminlte::page')

@section('title', 'Recetas')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo">
                <i class="fas fa-book-open mr-2"></i>
                Recetas
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra las fórmulas, rendimientos e ingredientes de producción.
            </p>
        </div>

        @can('produccion.registrar')
            <a href="{{ route('recetas.create') }}"
               class="btn btn-success mt-2 mt-md-0">
                <i class="fas fa-plus mr-1"></i>
                Nueva receta
            </a>
        @endcan
    </div>
@stop

@section('content')
    {{-- LISTADO --}}
    <div class="card marisol-card marisol-card-primary w-100">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Listado de recetas
            </h3>

            <span class="marisol-badge-principal mt-2 mt-md-0">
                {{ $recetas->total() }} registros
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 marisol-tabla">
                    <thead>
                        <tr>
                            <th class="text-center">N.º</th>
                            <th>Receta</th>
                            <th>Producto</th>
                            <th class="text-center">Rendimiento</th>
                            <th class="text-center">Ingredientes</th>
                            <th>Estado</th>
                            <th class="text-center columna-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recetas as $receta)
                            <tr>
                                <td class="text-center text-muted">
                                    {{ $recetas->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $receta->nombre }}</strong>
                                </td>

                                <td>
                                    {{ $receta->producto->nombre ?? 'Sin producto' }}
                                </td>

                                <td class="text-center text-nowrap">
                                    {{ rtrim(rtrim(number_format((float) $receta->rendimiento, 4, '.', ''), '0'), '.') }}
                                    {{ $receta->producto->unidadMedida->abreviatura ?? 'unid.' }}
                                </td>

                                <td class="text-center">
                                    <span class="marisol-badge-principal">
                                        {{ $receta->detalles->count() }}
                                    </span>
                                </td>

                                <td>
                                    <span class="marisol-estado {{ $receta->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                                        <i class="fas {{ $receta->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                                        {{ $receta->activo ? 'Activa' : 'Inactiva' }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">
                                    <a href="{{ route('recetas.show', $receta) }}"
                                       class="btn btn-sm btn-info"
                                       title="Ver receta"
                                       aria-label="Ver receta">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @can('produccion.registrar')
                                        <a href="{{ route('recetas.edit', $receta) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Editar receta"
                                           aria-label="Editar receta">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        {{-- ACTIVAR / DESACTIVAR --}}
                                        <form
                                            action="{{ route('recetas.estado', $receta) }}"
                                            method="POST"
                                            class="d-inline js-confirmar-accion"
                                            data-swal-titulo="{{ $receta->activo ? '¿Desactivar receta?' : '¿Activar receta?' }}"
                                            data-swal-texto="{{ $receta->activo ? 'La receta dejará de estar disponible para nuevas producciones, pero conservará sus ingredientes e historial.' : 'La receta volverá a estar activa.' }}"
                                            data-swal-icon="question"
                                            data-swal-confirmar="{{ $receta->activo ? 'Sí, desactivar' : 'Sí, activar' }}"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $receta->activo ? 'btn-success' : 'btn-secondary' }}"
                                                    title="{{ $receta->activo ? 'Desactivar receta' : 'Activar receta' }}"
                                                    aria-label="{{ $receta->activo ? 'Desactivar receta' : 'Activar receta' }}">
                                                <i class="fas {{ $receta->activo ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                            </button>
                                        </form>

                                        {{-- ELIMINAR --}}
                                        <form
                                            action="{{ route('recetas.destroy', $receta) }}"
                                            method="POST"
                                            class="d-inline js-confirmar-accion"
                                            data-swal-titulo="¿Eliminar receta?"
                                            data-swal-texto="Solo se podrá eliminar si no tiene producciones vinculadas. Sus ingredientes también serán eliminados."
                                            data-swal-icon="warning"
                                            data-swal-confirmar="Sí, eliminar"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Eliminar receta"
                                                    aria-label="Eliminar receta">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="marisol-vacio">
                                        <i class="fas fa-book-open fa-3x mb-3 d-block"></i>
                                        <h5>No se encontraron recetas</h5>
                                        <p class="mb-0">
                                            Todavía no hay recetas registradas.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINACIÓN --}}
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
            <small class="text-muted mb-2 mb-md-0">
                Mostrando {{ $recetas->firstItem() ?? 0 }}
                a {{ $recetas->lastItem() ?? 0 }}
                de {{ $recetas->total() }} recetas.
            </small>

            <div>
                {{ $recetas->links() }}
            </div>
        </div>
    </div>
@stop

@section('js')
<script id="marisol-confirmaciones-recetas">
document.addEventListener('submit', function (event) {
    const formulario = event.target.closest('form.js-confirmar-accion');

    if (!formulario) {
        return;
    }

    event.preventDefault();

    const titulo = formulario.dataset.swalTitulo || '¿Deseas continuar?';
    const texto = formulario.dataset.swalTexto || '';
    const confirmar = formulario.dataset.swalConfirmar || 'Confirmar';
    const icono = formulario.dataset.swalIcon || 'question';

    if (typeof Swal === 'undefined') {
        if (window.confirm(titulo + '\n\n' + texto)) {
            formulario.submit();
        }
        return;
    }

    Swal.fire({
        title: titulo,
        text: texto,
        icon: icono,
        showCancelButton: true,
        confirmButtonText: confirmar,
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#6B3E2E',
        cancelButtonColor: '#858585',
        reverseButtons: true,
        focusCancel: true
    }).then(function (resultado) {
        if (resultado.isConfirmed) {
            formulario.submit();
        }
    });
});
</script>
@stop