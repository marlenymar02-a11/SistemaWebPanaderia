@extends('adminlte::page')

@section('title', 'Movimientos de inventario')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-history mr-2"></i> Movimientos de inventario
            </h1>
            <p class="marisol-subtitulo mb-0">
                Historial de entradas y salidas de productos e insumos.
            </p>
        </div>

        <a href="{{ route('inventario.index') }}"
           class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-warehouse mr-1"></i> Ver existencias
        </a>
    </div>
@stop

@section('content')

    {{-- RESUMEN --}}
    <div class="row">
        <div class="col-lg-4 col-md-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($resumen['total']) }}</h3>
                    <p>Movimientos registrados</p>
                </div>
                <div class="icon"><i class="fas fa-exchange-alt"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ number_format($resumen['entradas']) }}</h3>
                    <p>Entradas registradas</p>
                </div>
                <div class="icon"><i class="fas fa-arrow-down"></i></div>
            </div>
        </div>

        <div class="col-lg-4 col-md-4">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ number_format($resumen['salidas']) }}</h3>
                    <p>Salidas registradas</p>
                </div>
                <div class="icon"><i class="fas fa-arrow-up"></i></div>
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="card marisol-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-2"></i> Filtros de movimientos
            </h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('inventario.movimientos') }}">
                <div class="form-row align-items-end">
                    <div class="form-group col-md-3">
                        <label for="buscar">Buscar</label>
                        <input type="search"
                               name="buscar"
                               id="buscar"
                               class="form-control"
                               value="{{ request('buscar') }}"
                               placeholder="Artículo, código u observación">
                    </div>

                    <div class="form-group col-md-2">
                        <label for="tipo">Movimiento</label>
                        <select name="tipo" id="tipo" class="form-control">
                            <option value="">Todos</option>
                            <option value="entrada" @selected(request('tipo') === 'entrada')>Entrada</option>
                            <option value="salida" @selected(request('tipo') === 'salida')>Salida</option>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label for="origen">Origen</label>
                        <select name="origen" id="origen" class="form-control">
                            <option value="">Todos</option>
                            <option value="compra" @selected(request('origen') === 'compra')>Compra</option>
                            <option value="produccion" @selected(request('origen') === 'produccion')>Producción</option>
                            <option value="anulacion_compra" @selected(request('origen') === 'anulacion_compra')>Anulación de compra</option>
                            <option value="inventario_inicial" @selected(request('origen') === 'inventario_inicial')>Inventario inicial</option>
                        </select>
                    </div>

                    <div class="form-group col-md-2">
                        <label for="desde">Desde</label>
                        <input type="date" name="desde" id="desde"
                               class="form-control" value="{{ request('desde') }}">
                    </div>

                    <div class="form-group col-md-2">
                        <label for="hasta">Hasta</label>
                        <input type="date" name="hasta" id="hasta"
                               class="form-control" value="{{ request('hasta') }}">
                    </div>

                    <div class="form-group col-md-1">
                        <button type="submit" class="btn btn-primary btn-block" title="Filtrar">
                            <i class="fas fa-search"></i>
                        </button>
                        <a href="{{ route('inventario.movimientos') }}"
                           class="btn btn-link btn-sm btn-block">Limpiar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- HISTORIAL --}}
    <div class="card marisol-card marisol-card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-alt mr-2"></i> Historial de movimientos
            </h3>

            <div class="card-tools">
                <span class="marisol-badge-principal">
                    {{ $movimientos->total() }} registros
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 marisol-tabla">
                    <thead>
                        <tr>
                            <th>Fecha y hora</th>
                            <th>Artículo</th>
                            <th>Movimiento</th>
                            <th>Origen</th>
                            <th class="text-right">Cantidad</th>
                            <th class="text-right">Stock anterior</th>
                            <th class="text-right">Stock nuevo</th>
                            <th>Registró</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($movimientos as $movimiento)
                            @php
                                $articulo = $movimiento->insumo ?? $movimiento->producto;

                                $origenes = [
                                    'compra' => 'Compra',
                                    'produccion' => 'Producción',
                                    'anulacion_compra' => 'Anulación de compra',
                                    'inventario_inicial' => 'Inventario inicial',
                                ];

                                $unidad = $articulo?->unidadMedida?->abreviatura
                                    ?? $articulo?->unidadMedida?->nombre
                                    ?? '';
                            @endphp

                            <tr>
                                <td>
                                    {{ $movimiento->created_at?->format('d/m/Y') }}
                                    <small class="d-block text-muted">
                                        {{ $movimiento->created_at?->format('H:i:s') }}
                                    </small>
                                </td>

                                <td>
                                    <span class="font-weight-bold">
                                        {{ $articulo->nombre ?? 'Artículo no disponible' }}
                                    </span>
                                    <small class="d-block text-muted">
                                        {{ $movimiento->insumo_id ? 'Insumo' : 'Producto' }}
                                    </small>
                                </td>

                                <td>
                                    @if($movimiento->tipo === 'entrada')
                                        <span class="badge badge-success">
                                            <i class="fas fa-arrow-down mr-1"></i> Entrada
                                        </span>
                                    @else
                                        <span class="badge badge-danger">
                                            <i class="fas fa-arrow-up mr-1"></i> Salida
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $origenes[$movimiento->origen] ?? ucfirst($movimiento->origen) }}
                                </td>

                                <td class="text-right font-weight-bold">
                                    {{ number_format((float) $movimiento->cantidad, 4) }}
                                    <small class="text-muted">{{ $unidad }}</small>
                                </td>

                                <td class="text-right">
                                    {{ number_format((float) $movimiento->stock_anterior, 4) }}
                                </td>

                                <td class="text-right font-weight-bold">
                                    {{ number_format((float) $movimiento->stock_nuevo, 4) }}
                                </td>

                                <td>
                                    {{ $movimiento->usuario->name ?? 'Sistema / usuario no disponible' }}

                                    @if($movimiento->compra)
                                        <small class="d-block text-muted">
                                            Compra: {{ $movimiento->compra->codigo }}
                                        </small>
                                    @elseif($movimiento->produccion)
                                        <small class="d-block text-muted">
                                            Producción: {{ $movimiento->produccion->codigo }}
                                        </small>
                                    @endif
                                </td>
                            </tr>

                            @if($movimiento->observacion)
                                <tr class="bg-light">
                                    <td colspan="8" class="small text-muted py-1">
                                        <i class="fas fa-comment-alt mr-1"></i>
                                        {{ $movimiento->observacion }}
                                    </td>
                                </tr>
                            @endif

                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-history fa-2x text-muted mb-2"></i>
                                    <p class="mb-0">
                                        No se encontraron movimientos con los filtros seleccionados.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($movimientos->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-end">
                    {{ $movimientos->links() }}
                </div>
            </div>
        @endif
    </div>

@stop
