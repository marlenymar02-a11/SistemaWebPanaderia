
@extends('adminlte::page')


@section('adminlte_css')
    @parent

    <style>
        /* ESTILOS DESPLEGABLES DE FILTROS */

        .tabla-insumos .dropdown-menu {
            min-width: 300px;
            padding: 20px !important;
            border: 1px solid #eadfd5;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(60, 40, 25, .14) !important;
        }

        .tabla-insumos .dropdown-menu label {
            display: block;
            margin-bottom: 10px;
            color: #6B3E2E;
            font-size: 14px;
            font-weight: 600;
        }

        .tabla-insumos .dropdown-menu .form-control {
            width: 100%;
            height: 42px;
            margin-bottom: 14px !important;
            border: 1px solid #ded3c9;
            border-radius: 7px;
            font-size: 14px;
        }

        .tabla-insumos .dropdown-menu .btn {
            min-height: 40px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .tabla-insumos .dropdown-menu .btn-marisol-dorado {
            background-color: #9b713c;
            border-color: #9b713c;
            color: #fff;
        }

        .tabla-insumos .dropdown-menu .btn-marisol-dorado:hover {
            background-color: #805b30;
            border-color: #805b30;
        }

        .tabla-insumos th .dropdown > button {
            color: #9b713c;
            text-decoration: none;
        }

        .tabla-insumos th .dropdown > button:hover {
            color: #6B3E2E;
        }

        @media (max-width: 576px) {
            .tabla-insumos .dropdown-menu {
                min-width: 260px;
            }
        }
    </style>
@stop
@section('title', 'Insumos')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-boxes mr-2"></i>
                Insumos
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra las materias primas e insumos de producción.
            </p>
        </div>

        @can('insumos.crear')
        <a href="{{ route('insumos.create') }}" class="btn btn-success shadow-sm mt-2 mt-md-0">
            <i class="fas fa-plus mr-1"></i>
            Nuevo insumo
        </a>
        @endcan
    </div>
@stop

@section('content')

    @php
        $buscarActual = request('buscar', '');
        $estadoActual = request('estado') ?? '';
        $categoriaActual = request('categoria_id') ?? '';
    @endphp


    {{-- BUSCADOR GENERAL --}}
    <div class="marisol-buscador">
        <form method="GET" action="{{ route('insumos.index') }}">

            <input type="hidden" name="estado" value="{{ $estadoActual }}">
            <input type="hidden" name="categoria_id" value="{{ $categoriaActual }}">

            <div class="d-flex align-items-center w-100">

                <div class="input-group flex-grow-1">
                    <div class="input-group-prepend">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>

                    <input
                        type="search"
                        name="buscar"
                        class="form-control"
                        value="{{ $buscarActual }}"
                        placeholder="Buscar insumo por nombre o descripción..."
                    >

                    <div class="input-group-append">
                        <button type="submit" class="btn btn-marisol-buscar">
                            <i class="fas fa-search mr-1"></i>
                            Buscar
                        </button>
                    </div>
                </div>

                @if(
                    request()->filled('buscar') ||
                    request()->filled('estado') ||
                    request()->filled('categoria_id')
                )
                    <a href="{{ route('insumos.index') }}"
                    class="btn btn-outline-secondary btn-limpiar">
                        <i class="fas fa-eraser mr-1"></i>
                        Limpiar
                    </a>
                @endif

            </div>
        </form>
    </div>


    {{-- LISTADO --}}
    <div class="card marisol-card marisol-card-primary">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-ul mr-2"></i>
                Registro de insumos
            </h3>

            <div class="card-tools">
                <span class="marisol-badge-principal">
                    {{ $insumos->total() }} insumos
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 marisol-tabla tabla-insumos">

                    <thead>
                        <tr>
                            <th>Insumo</th>

                            <th>
                                <div class="d-inline-flex align-items-center">
                                    <div class="dropdown mr-1">
                                        <button type="button"
                                            class="btn btn-link btn-sm p-0 text-muted"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            title="Filtrar por categoría">
                                            <i class="fas fa-filter fa-xs"></i>
                                        </button>

                                        <div class="dropdown-menu p-3 shadow" style="min-width: 230px;">
                                            <form method="GET" action="{{ route('insumos.index') }}">
                                                <input type="hidden" name="buscar" value="{{ $buscarActual }}">
                                                <input type="hidden" name="estado" value="{{ $estadoActual }}">

                                                <label for="filtro_categoria" class="small font-weight-bold">
                                                    Categoría
                                                </label>

                                                <select name="categoria_id" id="filtro_categoria"
                                                    class="form-control form-control-sm mb-2">
                                                    <option value="">Todas las categorías</option>

                                                    @foreach($categorias as $categoria)
                                                        <option value="{{ $categoria->id }}"
                                                            @selected((string) $categoriaActual === (string) $categoria->id)>
                                                            {{ $categoria->nombre }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="submit" class="btn btn-marisol-dorado btn-sm btn-block">
                                                    <i class="fas fa-filter mr-1"></i> Aplicar
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <span>Categoría</span>
                                </div>
                            </th>

                            <th>Unidad de medida</th>
                            <th class="text-right">Costo / unidad</th>

                            <th class="text-center">
                                <div class="d-inline-flex align-items-center justify-content-center">
                                    <div class="dropdown mr-1">
                                        <button type="button"
                                            class="btn btn-link btn-sm p-0 text-muted"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                            title="Filtrar por estado">
                                            <i class="fas fa-filter fa-xs"></i>
                                        </button>

                                        <div class="dropdown-menu dropdown-menu-end p-3 shadow text-left"
                                            style="min-width: 190px;">
                                            <form method="GET" action="{{ route('insumos.index') }}">
                                                <input type="hidden" name="buscar" value="{{ $buscarActual }}">
                                                <input type="hidden" name="categoria_id" value="{{ $categoriaActual }}">

                                                <label for="filtro_estado" class="small font-weight-bold">
                                                    Estado
                                                </label>

                                                <select name="estado" id="filtro_estado"
                                                    class="form-control form-control-sm mb-2">
                                                    <option value="">Todos los estados</option>
                                                    <option value="1" @selected($estadoActual === '1')>
                                                        Activos
                                                    </option>
                                                    <option value="0" @selected($estadoActual === '0')>
                                                        Inactivos
                                                    </option>
                                                </select>

                                                <button type="submit" class="btn btn-marisol-dorado btn-sm btn-block">
                                                    <i class="fas fa-filter mr-1"></i> Aplicar
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <span>Estado</span>
                                </div>
                            </th>

                            <th class="text-center columna-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($insumos as $i)
                            <tr>
                                <td>
                                    <span class="font-weight-bold">{{ $i->nombre }}</span>

                                    @if($i->descripcion)
                                        <div class="small text-muted">
                                            {{ $i->descripcion }}
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    {{ $i->categoria?->nombre ?? 'Sin categoría' }}
                                </td>

                                <td>
                                    @if($i->unidadMedida)
                                        {{ $i->unidadMedida->nombre }}
                                        <span class="text-muted">
                                            ({{ $i->unidadMedida->abreviatura }})
                                        </span>
                                    @else
                                        <span class="text-muted">Sin unidad</span>
                                    @endif
                                </td>

                                <td class="text-right font-weight-bold text-nowrap">
                                    S/ {{ number_format((float) $i->costo_unitario, 4) }}
                                </td>

                                {{-- SOLO ESTADO --}}
                                <td class="text-center align-middle">
                                    @if($i->activo)
                                        <span class="marisol-estado marisol-estado-activo">
                                            Activo
                                        </span>
                                    @else
                                        <span class="marisol-estado marisol-estado-inactivo">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                {{-- SOLO CUATRO ACCIONES CRUD --}}
                                <td class="text-center text-nowrap">


                                    {{-- PRESENTACIONES --}}
                                    @can('compras.ver')
                                    <a
                                        href="{{ route('presentaciones.index', $i) }}"
                                        class="btn btn-sm btn-outline-primary"
                                        title="Administrar presentaciones"
                                        aria-label="Administrar presentaciones"
                                    >
                                        <i class="fas fa-box-open"></i>
                                    </a>
                                    @endcan                                
                                    {{-- VER --}}
                                    @can('insumos.ver')
                                    <a
                                        href="{{ route('insumos.show', $i) }}"
                                        class="btn btn-info btn-sm"
                                        title="Ver insumo"
                                        aria-label="Ver insumo"
                                    >
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @endcan

                                    {{-- EDITAR --}}
                                    @can('insumos.editar')
                                    <a
                                        href="{{ route('insumos.edit', $i) }}"
                                        class="btn btn-warning btn-sm"
                                        title="Editar insumo"
                                        aria-label="Editar insumo"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @endcan

                                    {{-- ACTIVAR / DESACTIVAR --}}
                                    @can($i->activo ? 'insumos.desactivar' : 'insumos.activar')
                                    <form
                                        method="POST"
                                        action="{{ route($i->activo ? 'insumos.desactivar' : 'insumos.activar', $i) }}"
                                        class="d-inline"
                                        data-confirmar
                                        data-titulo="{{ $i->activo ? '¿Desactivar insumo?' : '¿Activar insumo?' }}"
                                        data-mensaje="{{ $i->activo ? 'El insumo dejará de estar disponible como activo.' : 'El insumo volverá a estar activo.' }}"
                                        data-boton="{{ $i->activo ? 'Sí, desactivar' : 'Sí, activar' }}"
                                        data-icono="warning"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn btn-sm {{ $i->activo ? 'btn-success' : 'btn-secondary' }}"
                                            title="{{ $i->activo ? 'Desactivar insumo' : 'Activar insumo' }}"
                                            aria-label="{{ $i->activo ? 'Desactivar insumo' : 'Activar insumo' }}"
                                        >
                                            <i class="fas {{ $i->activo ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
                                        </button>
                                    </form>    
                                    @endcan


                                    {{-- ELIMINAR --}}
                                    @can('administrar-usuarios')
                                    <form
                                        method="POST"
                                        action="{{ route('insumos.destroy', $i) }}"
                                        class="d-inline"
                                        data-confirmar
                                        data-titulo="¿Eliminar insumo?"
                                        data-mensaje="Se eliminará el registro de {{ $i->nombre }}. Esta operación no se puede deshacer."
                                        data-boton="Sí, eliminar"
                                        data-icono="warning"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-danger btn-sm"
                                            title="Eliminar insumo"
                                            aria-label="Eliminar insumo"
                                        >
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                    @endcan

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="marisol-vacio">
                                        <i class="fas fa-box-open fa-3x"></i>

                                        @if(
                                            request()->filled('buscar') ||
                                            request()->filled('estado') ||
                                            request()->filled('categoria_id')
                                        )
                                            <h5 class="mt-3">No se encontraron insumos</h5>
                                            <p class="mb-3">
                                                No hay insumos que coincidan con los filtros seleccionados.
                                            </p>

                                            <a href="{{ route('insumos.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-eraser mr-1"></i>
                                                Limpiar filtros
                                            </a>
                                        @else
                                            <h5 class="mt-3">No hay insumos registrados</h5>
                                            <p class="mb-3">
                                                Todavía no se han registrado insumos en el sistema.
                                            </p>

                                            @can('insumos.crear')
                                                <a href="{{ route('insumos.create') }}" class="btn btn-success">
                                                    <i class="fas fa-plus mr-1"></i>
                                                    Registrar primer insumo
                                                </a>
                                            @endcan
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        @if($insumos->hasPages())
            <div class="card-footer clearfix">
                <div class="float-left text-muted small">
                    Mostrando {{ $insumos->firstItem() ?? 0 }}
                    a {{ $insumos->lastItem() ?? 0 }}
                    de {{ $insumos->total() }} insumos
                </div>

                <div class="float-right">
                    {{ $insumos->withQueryString()->links() }}
                </div>
            </div>
        @endif

    </div>
@stop

@section('adminlte_js')
    @parent

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('form[data-confirmar]').forEach(function (formulario) {

                formulario.addEventListener('submit', function (evento) {
                    evento.preventDefault();

                    if (typeof Swal === 'undefined') {
                        formulario.submit();
                        return;
                    }

                    Swal.fire({
                        customClass: {
                            popup: 'marisol-swal-confirmacion'
                        },
                        width: '380px',
                        title: formulario.dataset.titulo || '¿Estás seguro?',
                        text: formulario.dataset.mensaje || 'Confirma esta operación.',
                        icon: formulario.dataset.icono || 'warning',
                        showCancelButton: true,
                        confirmButtonText: formulario.dataset.boton || 'Confirmar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#6B3E2E',
                        cancelButtonColor: '#82766E',
                        reverseButtons: true,
                        focusCancel: true
                    }).then(function (resultado) {
                        if (resultado.isConfirmed) {
                            formulario.submit();
                        }
                    });
                });

            });

        });
    </script>
@stop
