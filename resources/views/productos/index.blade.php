
@extends('adminlte::page')

@section('title', 'Productos')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h1 class="marisol-titulo">
            <i class="fas fa-box-open mr-2"></i>Productos
        </h1>
        <p class="marisol-subtitulo mb-0">
            Administra los productos, sus presentaciones y precios de venta.
        </p>
    </div>
    @can('productos.crear')
        <a href="{{ route('productos.create') }}" class="btn btn-marisol-dorado mt-2 mt-md-0">
            <i class="fas fa-plus mr-1"></i>Nuevo producto
        </a>
    @endcan
</div>
@stop

@section('content')

{{-- BUSCADOR --}}
<form method="GET"
      action="{{ route('productos.index') }}"
      class="marisol-buscador mb-4">

    <div class="d-flex flex-wrap align-items-center">
        <div class="flex-grow-1 mr-md-2 mb-2 mb-md-0" style="min-width:220px">
            <input
                type="search"
                name="buscar"
                value="{{ $buscarActual }}"
                class="form-control"
                placeholder="Buscar por nombre o descripción..."
            >
        </div>

        <input type="hidden" name="categoria_id" value="{{ $categoriaActual }}">
        <input type="hidden" name="estado" value="{{ $estadoActual }}">

        <button type="submit"
                class="btn btn-secondary btn-marisol-buscar mr-2 mb-2 mb-md-0">
            <i class="fas fa-search mr-1"></i>Buscar
        </button>

        @if($buscarActual !== '' || $categoriaActual !== '' || $estadoActual !== '')
            <a href="{{ route('productos.index') }}"
               class="btn btn-outline-secondary mb-2 mb-md-0">
                <i class="fas fa-eraser mr-1"></i>Limpiar
            </a>
        @endif
    </div>
</form>

{{-- LISTADO --}}
<div class="card marisol-card marisol-card-primary">

    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title">
            <i class="fas fa-list mr-2"></i>Listado de productos
        </h3>

        <span class="marisol-badge-principal mt-2 mt-md-0">
            {{ $productos->total() }} registros
        </span>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 marisol-tabla">
                <thead>
                    <tr>
                        <th class="text-center">Imagen</th>
                        <th>Producto</th>

                        {{-- FILTRO CATEGORÍA --}}
                        <th>
                            <div class="filtro-encabezado">
                                <span>Categoría</span>

                                <details class="filtro-columna">
                                    <summary title="Filtrar por categoría"
                                             aria-label="Filtrar por categoría">
                                        <i class="fas fa-filter"></i>
                                    </summary>

                                    <div class="filtro-panel">
                                        <form method="GET" action="{{ route('productos.index') }}">
                                            <input type="hidden" name="buscar" value="{{ $buscarActual }}">
                                            <input type="hidden" name="estado" value="{{ $estadoActual }}">

                                            <label for="filtro_categoria">
                                                Seleccionar categoría
                                            </label>

                                            <select name="categoria_id"
                                                    id="filtro_categoria"
                                                    class="form-control">
                                                <option value="">Todas las categorías</option>

                                                @foreach($categorias as $categoria)
                                                    <option
                                                        value="{{ $categoria->id }}"
                                                        @selected((string)$categoriaActual === (string)$categoria->id)
                                                    >
                                                        {{ $categoria->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <div class="filtro-acciones">
                                                <a href="{{ route('productos.index', array_filter([
                                                    'buscar' => $buscarActual,
                                                    'estado' => $estadoActual
                                                ], fn($valor) => $valor !== '')) }}"
                                                   class="btn btn-light btn-sm">
                                                    Limpiar
                                                </a>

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

                        <th>Presentación</th>
                        <th>Precio</th>
                        <th>Precio / unidad</th>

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
                                        <form method="GET" action="{{ route('productos.index') }}">
                                            <input type="hidden" name="buscar" value="{{ $buscarActual }}">
                                            <input type="hidden" name="categoria_id" value="{{ $categoriaActual }}">

                                            <label for="filtro_estado">
                                                Seleccionar estado
                                            </label>

                                            <select name="estado"
                                                    id="filtro_estado"
                                                    class="form-control">
                                                <option value="">Todos los estados</option>
                                                <option value="1" @selected((string)$estadoActual === '1')>
                                                    Activos
                                                </option>
                                                <option value="0" @selected((string)$estadoActual === '0')>
                                                    Inactivos
                                                </option>
                                            </select>

                                            <div class="filtro-acciones">
                                                <a href="{{ route('productos.index', array_filter([
                                                    'buscar' => $buscarActual,
                                                    'categoria_id' => $categoriaActual
                                                ], fn($valor) => $valor !== '')) }}"
                                                   class="btn btn-light btn-sm">
                                                    Limpiar
                                                </a>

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
                    @forelse($productos as $p)
                        <tr>
                            {{-- IMAGEN --}}
                            <td class="text-center">
                                @if($p->imagen && file_exists(public_path($p->imagen)))
                                    <img
                                        src="{{ asset($p->imagen) }}"
                                        alt="Imagen de {{ $p->nombre }}"
                                        class="img-thumbnail"
                                        style="width:60px;height:60px;object-fit:cover;border-radius:8px;"
                                    >
                                @else
                                    <div class="d-inline-flex align-items-center justify-content-center"
                                         style="width:60px;height:60px;background:#f3ebe7;border-radius:8px;color:#9b8b80;">
                                        <i class="fas fa-box-open fa-lg"></i>
                                    </div>
                                @endif
                            </td>

                            {{-- PRODUCTO --}}
                            <td>
                                <strong>{{ $p->nombre }}</strong>

                                @if($p->descripcion)
                                    <small class="d-block text-muted">
                                        {{ $p->descripcion }}
                                    </small>
                                @else
                                    <small class="d-block text-muted">
                                        Sin descripción
                                    </small>
                                @endif
                            </td>

                            {{-- CATEGORÍA --}}
                            <td>
                                {{ $p->categoria->nombre ?? 'Sin categoría' }}
                            </td>

                            {{-- PRESENTACIÓN --}}
                            <td>
                                {{ rtrim(rtrim(number_format((float)$p->cantidad_presentacion, 3, '.', ''), '0'), '.') }}
                                {{ $p->unidadMedida->abreviatura ?? '' }}
                            </td>

                            {{-- PRECIO --}}
                            <td class="text-nowrap">
                                S/ {{ number_format((float)$p->precio_presentacion, 2) }}
                            </td>

                            {{-- PRECIO UNITARIO --}}
                            <td class="text-nowrap">
                                S/ {{ number_format($p->precio_por_unidad, 4) }}
                            </td>

                            {{-- ESTADO --}}
                            <td>
                                <span class="marisol-estado {{ $p->activo ? 'marisol-estado-activo' : 'marisol-estado-inactivo' }}">
                                    <i class="fas {{ $p->activo ? 'fa-check-circle' : 'fa-minus-circle' }} mr-1"></i>
                                    {{ $p->activo ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>

                            {{-- ACCIONES --}}
                            <td class="text-nowrap text-center">
                                @can('productos.ver')
                                <a href="{{ route('productos.show', $p) }}"
                                   class="btn btn-sm btn-info"
                                   title="Ver producto"
                                   aria-label="Ver producto">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @endcan

                                @can('productos.editar')
                                <a href="{{ route('productos.edit', $p) }}"
                                   class="btn btn-sm btn-warning"
                                   title="Editar producto"
                                   aria-label="Editar producto">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan

                                @can($p->activo ? 'productos.desactivar' : 'productos.activar')
                                <form method="POST"
                                      action="{{ route($p->activo ? 'productos.desactivar' : 'productos.activar', $p) }}"
                                      class="d-inline js-confirmar-accion"
                                      data-swal-titulo="{{ $p->activo ? '¿Desactivar producto?' : '¿Activar producto?' }}"
                                      data-swal-texto="{{ $p->activo ? 'El producto dejará de estar disponible, pero conservará su registro.' : 'El producto volverá a estar activo.' }}"
                                      data-swal-icon="question"
                                      data-swal-confirmar="{{ $p->activo ? 'Sí, desactivar' : 'Sí, activar' }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm {{ $p->activo ? 'btn-success' : 'btn-secondary' }}"
                                            title="{{ $p->activo ? 'Desactivar producto' : 'Activar producto' }}"
                                            aria-label="{{ $p->activo ? 'Desactivar producto' : 'Activar producto' }}">
                                        <i class="fas {{ $p->activo ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                    </button>
                                </form>
                                @endcan   

                                @can('administrar-usuarios')
                                <form method="POST"
                                      action="{{ route('productos.destroy', $p) }}"
                                      class="d-inline js-confirmar-accion"
                                      data-swal-titulo="¿Eliminar definitivamente?"
                                      data-swal-texto="Se eliminará el producto y no podrás recuperar su registro."
                                      data-swal-icon="warning"
                                      data-swal-confirmar="Sí, eliminar">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Eliminar definitivamente"
                                            aria-label="Eliminar producto">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @endcan

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="marisol-vacio">
                                    <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                    <h5>No se encontraron productos</h5>
                                    <p class="mb-0">
                                        No hay productos que coincidan con los criterios seleccionados.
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
            Mostrando {{ $productos->firstItem() ?? 0 }}
            a {{ $productos->lastItem() ?? 0 }}
            de {{ $productos->total() }} productos.
        </small>

        <div>
            {{ $productos->links() }}
        </div>
    </div>
</div>
@stop

@section('adminlte_css')
@parent

<style>
    .filtro-encabezado {
        display: inline-flex;
        align-items: center;
        gap: 8px;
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
        top: calc(100% + 10px);
        left: 0;
        width: 300px;
        padding: 20px;
        background: #fff;
        border: 1px solid #e7e1dc;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(43, 33, 28, .15);
        z-index: 1050;
        white-space: normal;
    }

    .filtro-panel label {
        display: block;
        margin-bottom: 9px;
        color: #2b211c;
        font-size: .85rem;
        font-weight: 600;
    }

    .filtro-panel .form-control {
        width: 100%;
        height: 42px;
    }

    .filtro-acciones {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        margin-top: 16px;
    }

    @media (max-width: 767.98px) {
        .filtro-panel {
            width: 270px;
        }
    }
</style>
@stop

@section('js')
<script id="marisol-confirmaciones-productos">
document.addEventListener('submit', function (event) {
    const formulario = event.target.closest('form.js-confirmar-accion');

    if (!formulario) {
        return;
    }

    event.preventDefault();

    const titulo = formulario.dataset.swalTitulo;
    const texto = formulario.dataset.swalTexto;
    const confirmar = formulario.dataset.swalConfirmar;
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
