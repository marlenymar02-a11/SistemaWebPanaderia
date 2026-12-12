@extends('adminlte::page')

@section('title', 'Ventas')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h1 class="marisol-titulo">
            <i class="fas fa-cash-register mr-2"></i>Ventas
        </h1>
        <p class="marisol-subtitulo mb-0">
            Consulta, revisa y administra las ventas registradas.
        </p>
    </div>

    <a href="{{ route('ventas.create') }}"
       class="btn btn-success btn-nueva-venta mt-2 mt-md-0">
        <i class="fas fa-plus-circle mr-1"></i>
        Nueva venta
    </a>
</div>
@stop

@section('content')

<form method="GET" action="{{ route('ventas.index') }}" class="marisol-buscador mb-4">
    <div class="d-flex flex-wrap align-items-center">
        <div class="flex-grow-1 mr-md-2 mb-2 mb-md-0" style="min-width:220px">
            <input type="search" name="buscar" value="{{ $buscarActual }}"
                   class="form-control"
                   placeholder="Buscar por código, cliente, pago o comprobante...">
        </div>

        <button type="submit" class="btn btn-secondary btn-marisol-buscar mr-2 mb-2 mb-md-0">
            <i class="fas fa-search mr-1"></i>Buscar
        </button>

        @if($buscarActual !== '')
            <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary mb-2 mb-md-0">
                <i class="fas fa-eraser mr-1"></i>Limpiar
            </a>
        @endif
    </div>
</form>

<div class="card marisol-card marisol-card-primary">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h3 class="card-title">
            <i class="fas fa-list mr-2"></i>Historial de ventas
        </h3>

        <span class="marisol-badge-principal mt-2 mt-md-0">
            {{ $ventas->total() }} registros
        </span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0 marisol-tabla tabla-ventas">
                <colgroup>
                    <col style="width:11%">
                    <col style="width:15%">
                    <col style="width:18%">
                    <col style="width:11%">
                    <col style="width:11%">
                    <col style="width:11%">
                    <col style="width:11%">
                    <col style="width:11%">
                </colgroup>

                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Medio de pago</th>
                        <th class="text-right">Total</th>
                        <th class="text-center columna-estado">Estado</th>
                        <th class="columna-comprobante">Comprobante</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($ventas as $v)
                        <tr>
                            <td><strong class="venta-codigo">{{ $v->codigo }}</strong></td>

                            <td class="text-nowrap">
                                {{ $v->created_at->format('d/m/Y') }}
                                <small class="d-block text-muted">{{ $v->created_at->format('h:i A') }}</small>
                            </td>

                            <td><span class="venta-cliente">{{ $v->cliente?->user?->name ?? 'Cliente general' }}</span></td>

                            <td>{{ $v->medioPago?->nombre ?? '—' }}</td>

                            <td class="text-right text-nowrap">
                                <strong class="venta-total">S/ {{ number_format($v->total, 2) }}</strong>
                            </td>

                            <td class="text-center">
                                @if($v->estado === 'completada')
                                    <span class="marisol-estado marisol-estado-activo">
                                        <i class="fas fa-check-circle mr-1"></i>Completada
                                    </span>
                                @else
                                    <span class="marisol-estado marisol-estado-inactivo">
                                        <i class="fas fa-ban mr-1"></i>Anulada
                                    </span>
                                @endif
                            </td>

                            <td class="columna-comprobante"><span class="numero-comprobante">{{ $v->comprobante?->numero ?? '—' }}</span></td>

                            <td class="text-center text-nowrap">
                                <div class="acciones-venta">
                                    <a href="{{ route('ventas.show', $v) }}"
                                       class="btn btn-sm btn-info btn-accion-venta"
                                       title="Ver detalle"
                                       aria-label="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if($v->estado === 'completada')
                                        @can('ventas.anular')
                                            <button type="button"
                                                    class="btn btn-sm btn-danger btn-accion-venta js-abrir-anulacion"
                                                    data-action="{{ route('ventas.anular', $v) }}"
                                                    data-codigo="{{ $v->codigo }}"
                                                    title="Anular venta"
                                                    aria-label="Anular venta">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="marisol-vacio">
                                    <i class="fas fa-receipt fa-3x mb-3 d-block"></i>
                                    <h5>{{ $buscarActual !== '' ? 'No se encontraron ventas' : 'No hay ventas registradas' }}</h5>
                                    <p class="mb-0">
                                        {{ $buscarActual !== '' ? 'Prueba con otro término de búsqueda.' : 'Cuando registres una venta aparecerá en este listado.' }}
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
            Mostrando {{ $ventas->firstItem() ?? 0 }}
            a {{ $ventas->lastItem() ?? 0 }}
            de {{ $ventas->total() }} ventas.
        </small>

        <div>{{ $ventas->links() }}</div>
    </div>
</div>

{{-- FORMULARIO DE ANULACIÓN --}}
@can('ventas.anular')
<form id="form-anular-venta" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="motivo_anulacion" id="motivo-anulacion">
</form>
@endcan

@stop

@section('adminlte_css')
@parent
<style>
    .btn-nueva-venta {
        border-radius: 8px;
        padding: 9px 17px;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(40,120,70,.15);
    }

    .tabla-ventas {
        width: 100%;
        table-layout: fixed;
    }

    .tabla-ventas th {
        padding: 14px 10px;
        vertical-align: middle;
        white-space: nowrap;
        font-size: .84rem;
    }

    .tabla-ventas td {
        padding: 13px 10px;
        vertical-align: middle;
        font-size: .88rem;
        overflow-wrap: break-word;
    }

    .tabla-ventas th:nth-child(5),
    .tabla-ventas td:nth-child(5) {
        text-align: right;
        white-space: nowrap;
    }

    .tabla-ventas th:nth-child(6),
    .tabla-ventas td:nth-child(6),
    .tabla-ventas th:nth-child(8),
    .tabla-ventas td:nth-child(8) {
        text-align: center;
    }

    .venta-codigo { color: #6b3e2e; white-space: normal; overflow-wrap: anywhere; display: inline-block; max-width: 100%; }
    .venta-cliente { font-weight: 600; color: #38291f; }
    .venta-total { color: #38291f; font-size: .92rem; }
.columna-estado { padding-left: 16px !important; padding-right: 16px !important; }
.columna-comprobante { padding-left: 14px !important; }
.numero-comprobante { display: inline-block; white-space: normal; overflow-wrap: anywhere; font-size: .84rem; }

    .acciones-venta {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
    }

    .btn-accion-venta {
        width: 34px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
    }

    @media (max-width: 991.98px) {
        .tabla-ventas { min-width: 950px; table-layout: auto; }
    }
</style>
@stop

@section('js')
@can('ventas.anular')
<script>
document.addEventListener('click', function (event) {
    const boton = event.target.closest('.js-abrir-anulacion');

    if (!boton) return;

    const formulario = document.getElementById('form-anular-venta');
    const motivo = document.getElementById('motivo-anulacion');
    const codigo = boton.dataset.codigo;

    if (typeof Swal === 'undefined') {
        const texto = window.prompt(
            'Escribe el motivo de anulación de la venta ' + codigo + ' (mínimo 5 caracteres):'
        );

        if (texto === null) return;

        if (texto.trim().length < 5) {
            window.alert('El motivo debe tener al menos 5 caracteres.');
            return;
        }

        formulario.action = boton.dataset.action;
        motivo.value = texto.trim();
        formulario.submit();
        return;
    }

    Swal.fire({
        title: '¿Anular esta venta?',
        html: '<p>Venta: <strong>' + codigo + '</strong></p><p class="text-muted small">Se devolverá el stock y se registrará el movimiento compensatorio en caja.</p>',
        input: 'textarea',
        inputLabel: 'Motivo de anulación',
        inputPlaceholder: 'Explica por qué se anula esta venta...',
        inputAttributes: {
            maxlength: 1000,
            minlength: 5,
            'aria-label': 'Motivo de anulación'
        },
        inputValidator: function (valor) {
            if (!valor || valor.trim().length < 5) {
                return 'Escribe un motivo de al menos 5 caracteres.';
            }
        },
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, anular venta',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#858585',
        reverseButtons: true,
        focusCancel: true
    }).then(function (resultado) {
        if (resultado.isConfirmed) {
            formulario.action = boton.dataset.action;
            motivo.value = resultado.value.trim();
            formulario.submit();
        }
    });
});
</script>
@endcan
@stop