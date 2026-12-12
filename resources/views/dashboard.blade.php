@extends('adminlte::page')

@section('title', 'Panel principal')

@section('adminlte_css')
    @parent
    <link rel="stylesheet" href="{{ asset('css/panaderia-dashboard.css') }}">
@stop

@section('content_header')
    <div class="pan-dashboard-heading">
        <div>
            <span class="pan-eyebrow">
                <i class="fas fa-sun"></i> CENTRO DE OPERACIONES
            </span>
            <h1>Panel principal</h1>
            <p>Un vistazo claro a la gestión diaria de tu panadería.</p>
        </div>

        <div class="pan-date-pill">
            <i class="far fa-calendar-alt"></i>
            {{ now()->format('d/m/Y') }}
        </div>
    </div>
@stop

@section('content')

@php
    $tarjetas = [
        [
            'titulo' => 'Productos',
            'valor' => $resumen['productos'],
            'detalle' => $resumen['productos_activos'].' activos',
            'icono' => 'fa-bread-slice',
            'color' => 'cacao',
            'ruta' => 'productos.index'
        ],
        [
            'titulo' => 'Insumos',
            'valor' => $resumen['insumos'],
            'detalle' => $resumen['insumos_activos'].' activos',
            'icono' => 'fa-wheat-awn',
            'color' => 'oliva',
            'ruta' => 'insumos.index'
        ],
        [
            'titulo' => 'Proveedores',
            'valor' => $resumen['proveedores'],
            'detalle' => $resumen['proveedores_activos'].' activos',
            'icono' => 'fa-truck',
            'color' => 'terracota',
            'ruta' => 'proveedores.index'
        ],
        [
            'titulo' => 'Categorías',
            'valor' => $resumen['categorias'],
            'detalle' => 'Categorías habilitadas',
            'icono' => 'fa-layer-group',
            'color' => 'miel',
            'ruta' => 'categorias.index'
        ],
    ];
@endphp

<div class="pan-dashboard">

    {{-- BIENVENIDA --}}
    <section class="pan-welcome">
        <div class="pan-welcome-copy">
            <span class="pan-welcome-kicker">GESTIÓN DE PANADERÍA</span>

            <h2>
                ¡Hola, {{ Str::before(auth()->user()->name, ' ') }}!
                <span>☀</span>
            </h2>

            <p>
                Todo listo para organizar tus productos, insumos y proveedores.
            </p>

            @if(auth()->user()->hasRole('administrador'))
                <div class="pan-welcome-actions">
                    <a href="{{ route('productos.index') }}" class="btn pan-btn-primary">
                        <i class="fas fa-bread-slice"></i>
                        Ver productos
                    </a>

                    <a href="{{ route('insumos.index') }}" class="btn pan-btn-soft">
                        <i class="fas fa-box-open"></i>
                        Gestionar insumos
                    </a>
                </div>
            @endif
        </div>

        <div class="pan-welcome-art" aria-hidden="true">
            <div class="pan-sun"></div>
            <i class="fas fa-bread-slice pan-bread-icon"></i>
            <span class="pan-art-spark spark-one">✦</span>
            <span class="pan-art-spark spark-two">✧</span>
        </div>
    </section>

    {{-- RESUMEN GENERAL --}}
    <div class="pan-section-heading">
        <div>
            <span class="pan-eyebrow">RESUMEN GENERAL</span>
            <h3>Tu negocio en números</h3>
        </div>

        <span class="pan-updated">
            <i class="fas fa-circle"></i>
            Datos actualizados al momento
        </span>
    </div>

    <section class="pan-stat-grid">

        @foreach($tarjetas as $tarjeta)

            @if(auth()->user()->hasRole('administrador'))
                <a href="{{ route($tarjeta['ruta']) }}"
                   class="pan-stat-card pan-stat-{{ $tarjeta['color'] }}">
            @else
                <div class="pan-stat-card pan-stat-{{ $tarjeta['color'] }}">
            @endif

                <div class="pan-stat-top">
                    <span>{{ $tarjeta['titulo'] }}</span>

                    <span class="pan-stat-icon">
                        <i class="fas {{ $tarjeta['icono'] }}"></i>
                    </span>
                </div>

                <div class="pan-stat-value">
                    {{ number_format($tarjeta['valor']) }}
                </div>

                <div class="pan-stat-bottom">
                    <span>{{ $tarjeta['detalle'] }}</span>

                    @if(auth()->user()->hasRole('administrador'))
                        <i class="fas fa-arrow-right"></i>
                    @endif
                </div>

            @if(auth()->user()->hasRole('administrador'))
                </a>
            @else
                </div>
            @endif

        @endforeach

    </section>

    {{-- ANÁLISIS DEL CATÁLOGO --}}
    <div class="pan-section-heading pan-section-spaced">
        <div>
            <span class="pan-eyebrow">ANÁLISIS DEL CATÁLOGO</span>
            <h3>Cómo está organizado tu catálogo</h3>
        </div>

        <span class="pan-chart-note">
            Distribución de registros activos
        </span>
    </div>

    <section class="pan-chart-grid">

        {{-- GRÁFICO DE PRODUCTOS --}}
        <article class="pan-panel">

            <div class="pan-panel-heading">
                <div>
                    <span class="pan-panel-icon icon-cacao">
                        <i class="fas fa-bread-slice"></i>
                    </span>

                    <div>
                        <h4>Productos por categoría</h4>
                        <p>Productos activos agrupados por categoría</p>
                    </div>
                </div>

                @if(auth()->user()->hasRole('administrador'))
                    <a href="{{ route('productos.index') }}">
                        Ver lista <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="pan-chart-wrap">
                <canvas
                    id="productosCategoriaChart"
                    aria-label="Productos por categoría">
                </canvas>
            </div>

            <div class="pan-chart-empty" id="productosChartEmpty" hidden>
                No hay productos activos para mostrar todavía.
            </div>

        </article>

        {{-- GRÁFICO DE INSUMOS --}}
        <article class="pan-panel">

            <div class="pan-panel-heading">
                <div>
                    <span class="pan-panel-icon icon-oliva">
                        <i class="fas fa-wheat-awn"></i>
                    </span>

                    <div>
                        <h4>Insumos por categoría</h4>
                        <p>Insumos activos agrupados por categoría</p>
                    </div>
                </div>

                @if(auth()->user()->hasRole('administrador'))
                    <a href="{{ route('insumos.index') }}">
                        Ver lista <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
            </div>

            <div class="pan-chart-wrap">
                <canvas
                    id="insumosCategoriaChart"
                    aria-label="Insumos por categoría">
                </canvas>
            </div>

            <div class="pan-chart-empty" id="insumosChartEmpty" hidden>
                No hay insumos activos para mostrar todavía.
            </div>

        </article>

    </section>

    {{-- MOVIMIENTO RECIENTE --}}
    <div class="pan-section-heading pan-section-spaced">
        <div>
            <span class="pan-eyebrow">MOVIMIENTO RECIENTE</span>
            <h3>Últimos registros</h3>
        </div>
    </div>

    <section class="pan-recent-grid">

        {{-- PRODUCTOS RECIENTES --}}
        <article class="pan-panel pan-recent-panel">

            <div class="pan-panel-heading">
                <div>
                    <span class="pan-panel-icon icon-cacao">
                        <i class="fas fa-bread-slice"></i>
                    </span>

                    <div>
                        <h4>Productos recientes</h4>
                        <p>Últimos productos incorporados</p>
                    </div>
                </div>

                @if(auth()->user()->hasRole('administrador'))
                    <a href="{{ route('productos.index') }}">
                        Todos <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
            </div>

            @forelse($productosRecientes as $producto)

                <div class="pan-recent-row">

                    <span class="pan-recent-avatar avatar-cacao">
                        <i class="fas fa-cookie-bite"></i>
                    </span>

                    <div class="pan-recent-info">
                        <strong>{{ $producto->nombre }}</strong>

                        <small>
                            {{ $producto->categoria?->nombre ?? 'Sin categoría' }}
                            ·
                            {{ $producto->unidadMedida?->abreviatura ?? '—' }}
                        </small>
                    </div>

                    <span class="pan-status {{ $producto->activo ? 'status-active' : 'status-inactive' }}">
                        {{ $producto->activo ? 'Activo' : 'Inactivo' }}
                    </span>

                </div>

            @empty

                <div class="pan-empty-state">
                    <i class="fas fa-bread-slice"></i>
                    <span>Aún no hay productos registrados.</span>
                </div>

            @endforelse

        </article>

        {{-- INSUMOS RECIENTES --}}
        <article class="pan-panel pan-recent-panel">

            <div class="pan-panel-heading">
                <div>
                    <span class="pan-panel-icon icon-oliva">
                        <i class="fas fa-wheat-awn"></i>
                    </span>

                    <div>
                        <h4>Insumos recientes</h4>
                        <p>Últimos insumos incorporados</p>
                    </div>
                </div>

                @if(auth()->user()->hasRole('administrador'))
                    <a href="{{ route('insumos.index') }}">
                        Todos <i class="fas fa-arrow-right"></i>
                    </a>
                @endif
            </div>

            @forelse($insumosRecientes as $insumo)

                <div class="pan-recent-row">

                    <span class="pan-recent-avatar avatar-oliva">
                        <i class="fas fa-box-open"></i>
                    </span>

                    <div class="pan-recent-info">
                        <strong>{{ $insumo->nombre }}</strong>

                        <small>
                            {{ $insumo->categoria?->nombre ?? 'Sin categoría' }}
                            ·
                            {{ $insumo->unidadMedida?->abreviatura ?? '—' }}
                        </small>
                    </div>

                    <span class="pan-status {{ $insumo->activo ? 'status-active' : 'status-inactive' }}">
                        {{ $insumo->activo ? 'Activo' : 'Inactivo' }}
                    </span>

                </div>

            @empty

                <div class="pan-empty-state">
                    <i class="fas fa-wheat-awn"></i>
                    <span>Aún no hay insumos registrados.</span>
                </div>

            @endforelse

        </article>

    </section>

    {{-- DATOS PARA LOS GRÁFICOS --}}
    <div
        id="dashboard-chart-data"
        hidden
        data-productos-nombres="{{ $categoriasProductos->pluck('nombre')->values()->toJson() }}"
        data-productos-cantidades="{{ $categoriasProductos->pluck('productos_count')->values()->toJson() }}"
        data-insumos-nombres="{{ $categoriasInsumos->pluck('nombre')->values()->toJson() }}"
        data-insumos-cantidades="{{ $categoriasInsumos->pluck('insumos_count')->values()->toJson() }}">
    </div>

    {{-- PIE DEL DASHBOARD --}}
    <footer class="pan-dashboard-footer">
        <span>
            <i class="fas fa-heart"></i>
            Hecho para acompañar el trabajo de tu panadería
        </span>

        <span>
            {{ $resumen['unidades'] }} unidades de medida activas
        </span>
    </footer>

</div>

@stop

@section('adminlte_js')
    @parent

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            if (typeof Chart === 'undefined') {
                return;
            }

            const palette = [
                '#B8794B',
                '#D9A441',
                '#87966A',
                '#C77D62',
                '#8C7567',
                '#D6B98C',
                '#6D8A83',
                '#A88BBA'
            ];

            const isDark =
                document.documentElement.getAttribute('data-bs-theme') === 'dark';

            const textColor = isDark ? '#D9D0C8' : '#75685F';

            const gridColor = isDark
                ? 'rgba(255,255,255,.09)'
                : 'rgba(91,66,49,.08)';

            const chartInstances = [];

            const createCategoryChart = function (
                canvasId,
                emptyId,
                labels,
                values
            ) {

                const canvas = document.getElementById(canvasId);

                if (!canvas) {
                    return;
                }

                if (
                    !labels.length ||
                    values.every(function (value) {
                        return Number(value) === 0;
                    })
                ) {
                    canvas.hidden = true;

                    const emptyElement = document.getElementById(emptyId);

                    if (emptyElement) {
                        emptyElement.hidden = false;
                    }

                    return;
                }

                const chart = new Chart(canvas, {

                    type: 'bar',

                    data: {
                        labels: labels,

                        datasets: [{
                            data: values,

                            backgroundColor: labels.map(function (_, index) {
                                return palette[index % palette.length];
                            }),

                            borderRadius: 7,
                            maxBarThickness: 34
                        }]
                    },

                    options: {

                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {

                            legend: {
                                display: false
                            },

                            tooltip: {
                                backgroundColor: isDark
                                    ? '#29231F'
                                    : '#49372D',

                                padding: 11,
                                displayColors: false
                            }
                        },

                        scales: {

                            x: {
                                grid: {
                                    display: false
                                },

                                ticks: {
                                    color: textColor,
                                    maxRotation: 0,
                                    autoSkip: true
                                }
                            },

                            y: {
                                beginAtZero: true,

                                ticks: {
                                    precision: 0,
                                    color: textColor
                                },

                                grid: {
                                    color: gridColor
                                },

                                border: {
                                    display: false
                                }
                            }
                        }
                    }
                });

                chartInstances.push(chart);
            };

            // Obtener datos desde los atributos HTML.
            const chartDataElement = document.getElementById(
                'dashboard-chart-data'
            );

            if (chartDataElement) {

                const chartData = chartDataElement.dataset;

                try {

                    const productosNombres = JSON.parse(
                        chartData.productosNombres || '[]'
                    );

                    const productosCantidades = JSON.parse(
                        chartData.productosCantidades || '[]'
                    );

                    const insumosNombres = JSON.parse(
                        chartData.insumosNombres || '[]'
                    );

                    const insumosCantidades = JSON.parse(
                        chartData.insumosCantidades || '[]'
                    );

                    // Gráfico de productos.
                    createCategoryChart(
                        'productosCategoriaChart',
                        'productosChartEmpty',
                        productosNombres,
                        productosCantidades
                    );

                    // Gráfico de insumos.
                    createCategoryChart(
                        'insumosCategoriaChart',
                        'insumosChartEmpty',
                        insumosNombres,
                        insumosCantidades
                    );

                } catch (error) {

                    console.error(
                        'No se pudieron cargar los datos de los gráficos:',
                        error
                    );

                }
            }

            // Actualizar colores cuando cambia el tema.
            const themeObserver = new MutationObserver(function () {

                const dark =
                    document.documentElement.getAttribute('data-bs-theme') === 'dark';

                chartInstances.forEach(function (chart) {

                    chart.options.scales.x.ticks.color = dark
                        ? '#D9D0C8'
                        : '#75685F';

                    chart.options.scales.y.ticks.color = dark
                        ? '#D9D0C8'
                        : '#75685F';

                    chart.options.scales.y.grid.color = dark
                        ? 'rgba(255,255,255,.09)'
                        : 'rgba(91,66,49,.08)';

                    chart.update('none');

                });

            });

            themeObserver.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-bs-theme']
            });

        });
    </script>
@stop
