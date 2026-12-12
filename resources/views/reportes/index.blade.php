@extends('adminlte::page')

@section('title', 'Reportes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-chart-pie text-primary mr-2"></i>
                Reportes
            </h1>
            <p class="text-muted mb-0">
                Resumen de ventas, compras, producción y caja.
            </p>
        </div>

        <div class="mt-2">
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="fas fa-print mr-1"></i> Imprimir / PDF
            </button>

            @can('reportes.exportar')
                <a href="{{ route('reportes.exportar', request()->query()) }}"
                   class="btn btn-success">
                    <i class="fas fa-file-excel mr-1"></i> Exportar Excel
                </a>
            @endcan
        </div>
    </div>
@stop

@section('content')

    {{-- FILTROS --}}
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('reportes.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="desde">Fecha inicial</label>
                        <input type="date"
                               id="desde"
                               name="desde"
                               class="form-control"
                               value="{{ $desde }}"
                               required>
                    </div>

                    <div class="col-md-4">
                        <label for="hasta">Fecha final</label>
                        <input type="date"
                               id="hasta"
                               name="hasta"
                               class="form-control"
                               value="{{ $hasta }}"
                               min="{{ $desde }}"
                               required>
                    </div>

                    <div class="col-md-4 mt-3 mt-md-0">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter mr-1"></i> Aplicar filtros
                        </button>

                        <a href="{{ route('reportes.index') }}"
                           class="btn btn-outline-secondary">
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="alert alert-light border">
        <i class="fas fa-calendar-alt text-primary mr-2"></i>
        Periodo consultado:
        <strong>{{ \Carbon\Carbon::parse($desde)->format('d/m/Y') }}</strong>
        al
        <strong>{{ \Carbon\Carbon::parse($hasta)->format('d/m/Y') }}</strong>
    </div>

    {{-- INDICADORES --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>S/ {{ number_format($totalVentas, 2) }}</h3>
                    <p>Ventas completadas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-cash-register"></i>
                </div>
                <a href="{{ route('ventas.index') }}" class="small-box-footer">
                    Consultar ventas <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ number_format($cantidadVentas) }}</h3>
                    <p>Operaciones de venta</p>
                </div>
                <div class="icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <a href="{{ route('ventas.index') }}" class="small-box-footer">
                    Ver registros <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>S/ {{ number_format($totalCompras, 2) }}</h3>
                    <p>Compras confirmadas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <a href="{{ route('compras.index') }}" class="small-box-footer">
                    Consultar compras <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ number_format($cantidadProducida, 2) }}</h3>
                    <p>Unidades producidas</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bread-slice"></i>
                </div>
                <a href="{{ route('producciones.index') }}" class="small-box-footer">
                    Consultar producción <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- RESUMEN FINANCIERO --}}
    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-chart-line mr-2"></i>
                Resumen financiero
            </h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block border-right">
                        <span class="description-percentage text-success">
                            <i class="fas fa-arrow-up"></i>
                        </span>
                        <h5 class="description-header">
                            S/ {{ number_format($totalVentas, 2) }}
                        </h5>
                        <span class="description-text">VENTAS</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block border-right">
                        <span class="description-percentage text-danger">
                            <i class="fas fa-shopping-basket"></i>
                        </span>
                        <h5 class="description-header">
                            S/ {{ number_format($totalCompras, 2) }}
                        </h5>
                        <span class="description-text">COMPRAS</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block border-right">
                        <span class="description-percentage text-warning">
                            <i class="fas fa-percentage"></i>
                        </span>
                        <h5 class="description-header">
                            S/ {{ number_format($descuentos, 2) }}
                        </h5>
                        <span class="description-text">DESCUENTOS</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block">
                        <span class="description-percentage text-info">
                            <i class="fas fa-industry"></i>
                        </span>
                        <h5 class="description-header">
                            S/ {{ number_format($costoProduccion, 2) }}
                        </h5>
                        <span class="description-text">COSTO DE INSUMOS PRODUCIDOS</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFICAS --}}
    <div class="row">
        <div class="col-lg-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-area mr-2"></i>
                        Evolución de ventas
                    </h3>
                </div>
                <div class="card-body">
                    <div style="height:300px">
                        <canvas id="graficaVentas"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-pie mr-2"></i>
                        Medios de pago
                    </h3>
                </div>
                <div class="card-body">
                    <div style="height:300px">
                        <canvas id="graficaMedios"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLAS DE VENTAS --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Productos más vendidos</h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-right">Cantidad</th>
                                <th class="text-right">Importe</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($productosVendidos as $fila)
                                <tr>
                                    <td>{{ $fila->producto }}</td>
                                    <td class="text-right">
                                        {{ number_format($fila->cantidad, 2) }}
                                    </td>
                                    <td class="text-right">
                                        S/ {{ number_format($fila->importe, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No hay ventas en el periodo.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Ventas por medio de pago</h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Medio</th>
                                <th class="text-right">Operaciones</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventasPorMedio as $fila)
                                <tr>
                                    <td>{{ $fila->medio }}</td>
                                    <td class="text-right">{{ $fila->operaciones }}</td>
                                    <td class="text-right">
                                        S/ {{ number_format($fila->total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No hay operaciones registradas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- COMPRAS Y PRODUCCION --}}
    <div class="row">
        <div class="col-lg-6">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Compras por proveedor</h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Proveedor</th>
                                <th class="text-right">Compras</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($comprasPorProveedor as $fila)
                                <tr>
                                    <td>{{ $fila->proveedor }}</td>
                                    <td class="text-right">{{ $fila->operaciones }}</td>
                                    <td class="text-right">
                                        S/ {{ number_format($fila->total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No hay compras confirmadas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Producción por producto</h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th class="text-right">Cantidad producida</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produccionPorProducto as $fila)
                                <tr>
                                    <td>{{ $fila->producto }}</td>
                                    <td class="text-right">
                                        {{ number_format($fila->cantidad, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center text-muted py-3">
                                        No hay producciones finalizadas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- CONSUMO DE INSUMOS --}}
    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-boxes mr-2"></i>
                Insumos consumidos en producción
            </h3>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Insumo</th>
                        <th>Unidad</th>
                        <th class="text-right">Cantidad consumida</th>
                        <th class="text-right">Costo registrado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($insumosConsumidos as $fila)
                        <tr>
                            <td>{{ $fila->insumo }}</td>
                            <td>{{ $fila->unidad }}</td>
                            <td class="text-right">
                                {{ number_format($fila->cantidad, 4) }}
                            </td>
                            <td class="text-right">
                                S/ {{ number_format($fila->costo, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                No hay consumo de insumos en el periodo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>


    {{-- ANALISIS DE RECETAS --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-book-open mr-2"></i>
                Análisis de recetas
            </h3>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Indicadores calculados a partir de producciones finalizadas
                durante el periodo seleccionado.
            </p>

            <div class="row">
                <div class="col-md-6">
                    <div class="description-block border-right">
                        <h5 class="description-header">
                            {{ $cantidadRecetasUtilizadas }}
                        </h5>
                        <span class="description-text">
                            RECETAS UTILIZADAS
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="description-block">
                        <h5 class="description-header">
                            S/ {{ number_format($costoTotalRecetas, 2) }}
                        </h5>
                        <span class="description-text">
                            COSTO TOTAL DE INSUMOS
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">
                        Producción por receta
                    </h3>
                </div>
                <div class="card-body">
                    <div style="height:320px">
                        <canvas id="graficaRecetas"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">
                        Costo de insumos por receta
                    </h3>
                </div>
                <div class="card-body">
                    <div style="height:320px">
                        <canvas id="graficaCostoRecetas"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">
                Comparación de recetas
            </h3>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Receta</th>
                        <th>Producto</th>
                        <th class="text-right">Producciones</th>
                        <th class="text-right">Cantidad producida</th>
                        <th class="text-right">Costo total</th>
                        <th class="text-right">Costo por unidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produccionesPorReceta as $fila)
                        <tr>
                            <td>{{ $fila->receta }}</td>
                            <td>{{ $fila->producto }}</td>
                            <td class="text-right">
                                {{ $fila->operaciones }}
                            </td>
                            <td class="text-right">
                                {{ number_format($fila->cantidad_producida, 2) }}
                            </td>
                            <td class="text-right">
                                S/ {{ number_format($fila->costo_total, 2) }}
                            </td>
                            <td class="text-right">
                                S/ {{ number_format($fila->costo_unitario, 4) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                No hay producciones finalizadas de recetas en este periodo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                Consumo de insumos por receta
            </h3>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Receta</th>
                        <th>Insumo</th>
                        <th>Unidad</th>
                        <th class="text-right">Cantidad consumida</th>
                        <th class="text-right">Costo registrado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($insumosPorReceta as $fila)
                        <tr>
                            <td>{{ $fila->receta }}</td>
                            <td>{{ $fila->insumo }}</td>
                            <td>{{ $fila->unidad }}</td>
                            <td class="text-right">
                                {{ number_format($fila->cantidad_consumida, 4) }}
                            </td>
                            <td class="text-right">
                                S/ {{ number_format($fila->costo_total, 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                No hay consumos registrados en el periodo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- CAJA --}}
    <div class="card card-outline card-dark">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-wallet mr-2"></i>
                Resumen de caja
            </h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block border-right">
                        <h5 class="description-header text-success">
                            S/ {{ number_format($ingresosCaja, 2) }}
                        </h5>
                        <span class="description-text">INGRESOS</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block border-right">
                        <h5 class="description-header text-danger">
                            S/ {{ number_format($egresosCaja, 2) }}
                        </h5>
                        <span class="description-text">EGRESOS</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block border-right">
                        <h5 class="description-header">
                            {{ $cantidadCajas }}
                        </h5>
                        <span class="description-text">CAJAS REGISTRADAS</span>
                    </div>
                </div>

                <div class="col-md-3 col-6 mb-3">
                    <div class="description-block">
                        <h5 class="description-header {{ $diferenciasCaja < 0 ? 'text-danger' : 'text-success' }}">
                            S/ {{ number_format($diferenciasCaja, 2) }}
                        </h5>
                        <span class="description-text">DIFERENCIAS ACUMULADAS</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Apertura</th>
                        <th>Cierre</th>
                        <th>Estado</th>
                        <th class="text-right">Diferencia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cajas as $caja)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($caja->fecha)->format('d/m/Y') }}</td>
                            <td>S/ {{ number_format($caja->monto_apertura, 2) }}</td>
                            <td>
                                {{ $caja->monto_cierre !== null
                                    ? 'S/ ' . number_format($caja->monto_cierre, 2)
                                    : 'Pendiente' }}
                            </td>
                            <td>
                                @if($caja->estado === 'cerrada')
                                    <span class="badge badge-success">Cerrada</span>
                                @else
                                    <span class="badge badge-warning">Abierta</span>
                                @endif
                            </td>
                            <td class="text-right">
                                {{ $caja->diferencia !== null
                                    ? 'S/ ' . number_format($caja->diferencia, 2)
                                    : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                No hay cajas registradas en el periodo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- ESTADISTICAS COMPLEMENTARIAS --}}
    <div class="card">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <h4 class="text-danger">{{ $ventasAnuladas }}</h4>
                    <span class="text-muted">Ventas anuladas</span>
                </div>

                <div class="col-md-4 mb-3">
                    <h4 class="text-primary">{{ $cantidadCompras }}</h4>
                    <span class="text-muted">Compras confirmadas</span>
                </div>

                <div class="col-md-4 mb-3">
                    <h4 class="text-success">{{ $cantidadProducciones }}</h4>
                    <span class="text-muted">Producciones finalizadas</span>
                </div>
            </div>
        </div>
    </div>

@stop

@section('css')
    <style>
        @media print {
            .main-header,
            .main-sidebar,
            .main-footer,
            .content-header .btn,
            .card form,
            .no-print {
                display: none !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
                background: white !important;
            }

            .card {
                box-shadow: none !important;
                break-inside: avoid;
            }

            .content {
                padding: 0 !important;
            }

            body {
                background: white !important;
            }
        }
    </style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ventas = @json($ventasPorDia);
            const medios = @json($ventasPorMedio);

            const canvasVentas = document.getElementById('graficaVentas');

            if (canvasVentas) {
                new Chart(canvasVentas, {
                    type: 'line',
                    data: {
                        labels: ventas.map(item => item.fecha),
                        datasets: [{
                            label: 'Ventas (S/)',
                            data: ventas.map(item => Number(item.total)),
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.12)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            const canvasMedios = document.getElementById('graficaMedios');

            if (canvasMedios) {
                new Chart(canvasMedios, {
                    type: 'doughnut',
                    data: {
                        labels: medios.map(item => item.medio),
                        datasets: [{
                            data: medios.map(item => Number(item.total)),
                            backgroundColor: [
                                '#007bff',
                                '#28a745',
                                '#ffc107',
                                '#dc3545',
                                '#6610f2',
                                '#17a2b8'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false
                    }
                });
            }

            // Analisis de recetas
            const recetas = @json($produccionesPorReceta);

            const canvasRecetas = document.getElementById('graficaRecetas');

            if (canvasRecetas) {
                new Chart(canvasRecetas, {
                    type: 'bar',
                    data: {
                        labels: recetas.map(item => item.receta),
                        datasets: [{
                            label: 'Cantidad producida',
                            data: recetas.map(item => Number(item.cantidad_producida)),
                            backgroundColor: 'rgba(40, 167, 69, 0.75)',
                            borderColor: '#28a745',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            const canvasCostoRecetas = document.getElementById('graficaCostoRecetas');

            if (canvasCostoRecetas) {
                new Chart(canvasCostoRecetas, {
                    type: 'bar',
                    data: {
                        labels: recetas.map(item => item.receta),
                        datasets: [{
                            label: 'Costo de insumos (S/)',
                            data: recetas.map(item => Number(item.costo_total)),
                            backgroundColor: 'rgba(255, 193, 7, 0.75)',
                            borderColor: '#e0a800',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            }
        });
    </script>
@stop