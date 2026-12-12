
@extends('adminlte::page')

@section('title', 'Categorías')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo">
                <i class="fas fa-tags mr-2"></i>
                Categorías
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra las categorías de productos e insumos.
            </p>
        </div>

        <a href="{{ route('categorias.create') }}"
           class="btn btn-success mt-2 mt-md-0">
            <i class="fas fa-plus mr-1"></i>
            Nueva categoría
        </a>
    </div>
@stop

@section('content')

    {{-- BUSCADOR --}}
    <form method="GET"
          action="{{ route('categorias.index') }}"
          class="marisol-buscador mb-4">

        <div class="d-flex flex-wrap align-items-center">
            <div class="flex-grow-1 mr-md-2 mb-2 mb-md-0"
                 style="min-width:220px">
                <input
                    type="search"
                    name="buscar"
                    value="{{ $buscar }}"
                    class="form-control"
                    placeholder="Buscar por nombre o descripción..."
                >
            </div>

            <input type="hidden" name="tipo" value="{{ $tipo }}">
            <input type="hidden" name="estado" value="{{ $estado }}">

            <button type="submit"
                    class="btn btn-secondary btn-marisol-buscar mr-2 mb-2 mb-md-0">
                <i class="fas fa-search mr-1"></i>
                Buscar
            </button>

            @if($buscar !== '' || $tipo !== '' || $estado !== '')
                <a href="{{ route('categorias.index') }}"
                   class="btn btn-outline-secondary mb-2 mb-md-0">
                    <i class="fas fa-eraser mr-1"></i>
                    Limpiar
                </a>
            @endif
        </div>
    </form>

    {{-- LISTADO --}}
    <div class="card marisol-card marisol-card-primary w-100">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Listado de categorías
            </h3>

            <span class="marisol-badge-principal mt-2 mt-md-0">
                {{ $categorias->total() }} registros
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 marisol-tabla">
                    <thead>
                        <tr>
                            <th class="text-center">N.º</th>
                            <th>Nombre</th>

                            {{-- FILTRO TIPO --}}
                            <th>
                                <div class="filtro-encabezado">
                                    <span>Tipo</span>

                                    <details class="filtro-columna">
                                        <summary title="Filtrar por tipo"
                                                 aria-label="Filtrar por tipo">
                                            <i class="fas fa-filter"></i>
                                        </summary>

                                        <div class="filtro-panel">
                                            <form method="GET"
                                                  action="{{ route('categorias.index') }}">
                                                <input type="hidden"
                                                       name="buscar"
                                                       value="{{ $buscar }}">
                                                <input type="hidden"
                                                       name="estado"
                                                       value="{{ $estado }}">

                                                <label for="filtro_tipo">
                                                    Tipo de categoría
                                                </label>

                                                <select name="tipo"
                                                        id="filtro_tipo"
                                                        class="form-control">
                                                    <option value="">Todos los tipos</option>
                                                    <option value="producto"
                                                        @selected($tipo === 'producto')>
                                                        Producto
                                                    </option>
                                                    <option value="insumo"
                                                        @selected($tipo === 'insumo')>
                                                        Insumo
                                                    </option>
                                                </select>

                                                <div class="filtro-acciones">
                                                    @if($tipo !== '')
                                                        <a href="{{ route('categorias.index', array_filter([
                                                            'buscar' => $buscar,
                                                            'estado' => $estado
                                                        ], fn($valor) => $valor !== '')) }}"
                                                           class="btn btn-light btn-sm">
                                                            Limpiar
                                                        </a>
                                                    @endif

                                                    <button type="submit"
                                                            class="btn btn-marisol-dorado btn-sm">
                                                        Aplicar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </details>
                                </div>
                            </th>

                            <th>Descripción</th>

                            {{-- FILTRO ESTADO --}}
                            <th>
                                <div class="filtro-encabezado">
                                    <span>Estado</span>

                                    <details class="filtro-columna">
                                        <summary title="Filtrar por estado"
                                                 aria-label="Filtrar por estado">
                                            <i class="fas fa-filter"></i>
                                        </summary>

                                        <div class="filtro-panel">
                                            <form method="GET"
                                                  action="{{ route('categorias.index') }}">
                                                <input type="hidden"
                                                       name="buscar"
                                                       value="{{ $buscar }}">
                                                <input type="hidden"
                                                       name="tipo"
                                                       value="{{ $tipo }}">

                                                <label for="filtro_estado">
                                                    Estado de categoría
                                                </label>

                                                <select name="estado"
                                                        id="filtro_estado"
                                                        class="form-control">
                                                    <option value="">Todos los estados</option>
                                                    <option value="activo"
                                                        @selected($estado === 'activo')>
                                                        Activos
                                                    </option>
                                                    <option value="inactivo"
                                                        @selected($estado === 'inactivo')>
                                                        Desactivados
                                                    </option>
                                                </select>

                                                <div class="filtro-acciones">
                                                    @if($estado !== '')
                                                        <a href="{{ route('categorias.index', array_filter([
                                                            'buscar' => $buscar,
                                                            'tipo' => $tipo
                                                        ], fn($valor) => $valor !== '')) }}"
                                                           class="btn btn-light btn-sm">
                                                            Limpiar
                                                        </a>
                                                    @endif

                                                    <button type="submit"
                                                            class="btn btn-marisol-dorado btn-sm">
                                                        Aplicar
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </details>
                                </div>
                            </th>

                            <th class="text-center columna-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categorias as $categoria)
                            <tr>
                                <td class="text-center text-muted">
                                    {{ $categorias->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $categoria->nombre }}</strong>
                                </td>

                                <td>
                                    <span class="marisol-badge-principal">
                                        {{ $categoria->tipo === 'producto' ? 'Producto' : 'Insumo' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $categoria->descripcion ?: 'Sin descripción' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="marisol-estado {{ $categoria->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                                        <i class="fas {{ $categoria->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                                        {{ $categoria->activo ? 'Activo' : 'Desactivado' }}
                                    </span>
                                </td>

                                <td class="text-center text-nowrap">
                                    <a href="{{ route('categorias.show', $categoria) }}"
                                       class="btn btn-sm btn-info"
                                       title="Ver categoría">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('categorias.edit', $categoria) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Editar categoría">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- ACTIVAR / DESACTIVAR --}}
                                    <form
                                        action="{{ route('categorias.estado', $categoria) }}"
                                        method="POST"
                                        class="d-inline js-confirmar-accion"
                                        data-swal-titulo="{{ $categoria->activo ? '¿Desactivar categoría?' : '¿Activar categoría?' }}"
                                        data-swal-texto="{{ $categoria->activo ? 'La categoría dejará de estar disponible, pero conservará sus registros.' : 'La categoría volverá a estar activa.' }}"
                                        data-swal-icon="question"
                                        data-swal-confirmar="{{ $categoria->activo ? 'Sí, desactivar' : 'Sí, activar' }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $categoria->activo ? 'btn-success' : 'btn-secondary' }}"
                                                title="{{ $categoria->activo ? 'Desactivar categoría' : 'Activar categoría' }}">
                                            <i class="fas {{ $categoria->activo ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>

                                    {{-- ELIMINAR: SIEMPRE PULSABLE --}}
                                    <form
                                        action="{{ route('categorias.destroy', $categoria) }}"
                                        method="POST"
                                        class="d-inline js-confirmar-accion"
                                        data-swal-titulo="¿Eliminar categoría?"
                                        data-swal-texto="Esta acción no se puede deshacer."
                                        data-swal-icon="warning"
                                        data-swal-confirmar="Sí, eliminar"
                                        data-swal-bloqueado="{{ ($categoria->productos_count > 0 || $categoria->insumos_count > 0) ? 'true' : 'false' }}"
                                        data-swal-motivo="No se puede eliminar esta categoría porque tiene productos o insumos relacionados. Puedes desactivarla para conservar su historial."
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Eliminar categoría">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="marisol-vacio">
                                        <i class="fas fa-tags fa-3x mb-3 d-block"></i>
                                        <h5>No se encontraron categorías</h5>
                                        <p class="mb-0">
                                            No hay categorías que coincidan
                                            con los criterios seleccionados.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">
            <small class="text-muted mb-2 mb-md-0">
                Mostrando {{ $categorias->firstItem() ?? 0 }}
                a {{ $categorias->lastItem() ?? 0 }}
                de {{ $categorias->total() }} categorías.
            </small>

            <div>{{ $categorias->links() }}</div>
        </div>
    </div>
@stop

@section('adminlte_css')
@parent

<style>
    .filtro-encabezado {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        position: relative;
    }

    .filtro-columna {
        position: relative;
        display: inline-block;
    }

    .filtro-columna summary {
        list-style: none;
        cursor: pointer;
        color: #9b8b80;
        font-size: .76rem;
        padding: 3px 5px;
        border-radius: 5px;
        transition: all .2s ease;
    }

    .filtro-columna summary::-webkit-details-marker {
        display: none;
    }

    .filtro-columna summary:hover,
    .filtro-columna[open] summary {
        color: #6B3E2E;
        background: #f3ebe7;
    }

    .filtro-panel {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        width: 230px;
        padding: 13px;
        background: #fff;
        border: 1px solid #e7e1dc;
        border-radius: 10px;
        box-shadow: 0 6px 18px rgba(43, 33, 28, .13);
        z-index: 1050;
        white-space: normal;
    }

    .filtro-panel label {
        display: block;
        margin-bottom: 6px;
        color: #2b211c;
        font-size: .8rem;
        font-weight: 600;
    }

    .filtro-panel .form-control {
        width: 100%;
        height: 36px;
        font-size: .85rem;
        padding: 5px 9px;
    }

    .filtro-acciones {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
        margin-top: 12px;
    }

    .filtro-acciones .btn {
        padding: 5px 10px;
        font-size: .78rem;
    }

    @media (max-width: 767.98px) {
        .filtro-panel {
            width: 220px;
        }
    }
</style>
@stop

@section('js')
<script>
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

    if (formulario.dataset.swalBloqueado === 'true') {
        const motivo = formulario.dataset.swalMotivo ||
            'No se puede realizar esta acción porque existen registros relacionados.';

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'No se puede eliminar',
                text: motivo,
                icon: 'info',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#6B3E2E'
            });
        } else {
            window.alert(motivo);
        }

        return;
    }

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
