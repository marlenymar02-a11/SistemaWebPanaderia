@extends('adminlte::page')

@section('title', 'Inventario')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-warehouse mr-2"></i> Inventario
            </h1>
            <p class="marisol-subtitulo mb-0">
                Consulta y control de existencias de productos e insumos.
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center mt-2 mt-md-0">
            @can('inventario.ajustar')
                <a href="{{ route('inventario.inicial') }}"
                   class="btn btn-primary mr-2 mb-2 mb-md-0">
                    <i class="fas fa-boxes mr-1"></i> Inventario inicial
                </a>
                <a href="{{ route('inventario.costos') }}"
                   class="btn btn-outline-primary mr-2 mb-2 mb-md-0">
                    <i class="fas fa-coins mr-1"></i> Costos de insumos
                </a>
            @endcan

            <a href="{{ route('inventario.movimientos') }}"
               class="btn btn-outline-secondary">
                <i class="fas fa-history mr-1"></i>
                Historial de movimientos
            </a>
        </div>
    </div>
@stop

@section('content')

    {{-- RESUMEN --}}
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($resumen['insumos']) }}</h3>
                    <p>Insumos registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-boxes"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($resumen['productos']) }}</h3>
                    <p>Productos registrados</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bread-slice"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ number_format($resumen['sin_stock_insumos']) }}</h3>
                    <p>Insumos sin stock</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($resumen['sin_stock_productos']) }}</h3>
                    <p>Productos sin stock</p>
                </div>
                <div class="icon">
                    <i class="fas fa-ban"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card marisol-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-2"></i> Buscar existencias
            </h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('inventario.index') }}">
                <div class="form-row align-items-end">
                    <div class="form-group col-md-5">
                        <label for="buscar">Buscar artículo</label>
                        <input type="search"
                               name="buscar"
                               id="buscar"
                               class="form-control"
                               value="{{ $buscar }}"
                               placeholder="Nombre o descripción">
                    </div>

                    <div class="form-group col-md-3">
                        <label for="tipo">Tipo de artículo</label>
                        <select name="tipo" id="tipo" class="form-control">
                            <option value="todos" @selected($tipo === 'todos')>Todos</option>
                            <option value="insumo" @selected($tipo === 'insumo')>Insumos</option>
                            <option value="producto" @selected($tipo === 'producto')>Productos</option>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control">
                            <option value="todos" @selected($estado === 'todos')>Todos</option>
                            <option value="activo" @selected($estado === 'activo')>Activos</option>
                            <option value="inactivo" @selected($estado === 'inactivo')>Inactivos</option>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i> Filtrar
                        </button>
                        <a href="{{ route('inventario.index') }}"
                           class="btn btn-link btn-sm btn-block">
                            Limpiar filtros
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLA DE EXISTENCIAS --}}
    <div class="card marisol-card marisol-card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i> Existencias registradas
            </h3>

            <div class="card-tools">
                <span class="marisol-badge-principal">
                    {{ $articulosPaginados->total() }} artículos
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 marisol-tabla">
                    <thead>
                        <tr>
                            <th>Artículo</th>
                            <th>Tipo</th>
                            <th>Categoría</th>
                            <th>Unidad</th>
                            <th class="text-right">Stock actual</th>
                            <th class="text-center">Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($articulosPaginados as $articulo)
                            <tr>
                                <td>
                                    <span class="font-weight-bold">
                                        {{ $articulo->nombre }}
                                    </span>

                                    @if($articulo->descripcion)
                                        <small class="d-block text-muted">
                                            {{ $articulo->descripcion }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    @if($articulo->tipo_inventario === 'Insumo')
                                        <span class="badge badge-info">Insumo</span>
                                    @else
                                        <span class="badge badge-success">Producto</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $articulo->categoria->nombre ?? '—' }}
                                </td>

                                <td>
                                    {{ $articulo->unidadMedida->abreviatura
                                        ?? $articulo->unidadMedida->nombre
                                        ?? '—' }}
                                </td>

                                <td class="text-right font-weight-bold">
                                    @if((float) $articulo->stock_actual <= 0)
                                        <span class="text-danger">
                                            {{ number_format((float) $articulo->stock_actual, 4) }}
                                        </span>
                                    @else
                                        {{ number_format((float) $articulo->stock_actual, 4) }}
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($articulo->activo)
                                        <span class="badge badge-success">Activo</span>
                                    @else
                                        <span class="badge badge-secondary">Inactivo</span>
                                    @endif

                                    @if((float) $articulo->stock_actual <= 0)
                                        <span class="badge badge-danger">Sin stock</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-box-open fa-2x text-muted mb-2"></i>
                                    <p class="mb-0">
                                        No se encontraron artículos con los filtros seleccionados.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($articulosPaginados->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-end">
                    {{ $articulosPaginados->links() }}
                </div>
            </div>
        @endif
    </div>

    <div class="alert alert-light border">
        <i class="fas fa-info-circle text-info mr-1"></i>
        El stock se actualiza mediante las operaciones de compras y producción.
        Esta pantalla es de consulta y no modifica existencias.
    </div>

@stop
