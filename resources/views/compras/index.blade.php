@extends('adminlte::page')

@section('title', 'Compras')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">Compras</h1>
            <p class="marisol-subtitulo mb-0">Registro y control de compras de insumos.</p>
        </div>

        @can('compras.crear')
            <a href="{{ route('compras.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Nueva compra
            </a>
        @endcan
    </div>
@stop

@section('content')
    <div class="card marisol-card">
        <div class="card-body">

            {{-- Filtros en una sola fila --}}
            <form method="GET" action="{{ route('compras.index') }}" class="mb-4">
                <div class="form-row align-items-end">

                    <div class="form-group col-xl-3 col-lg-3 col-md-6 mb-2">
                        <label for="buscar">Buscar</label>
                        <input
                            type="text"
                            name="buscar"
                            id="buscar"
                            class="form-control form-control-sm marisol-buscador"
                            value="{{ request('buscar') }}"
                            placeholder="Código, documento o proveedor">
                    </div>

                    <div class="form-group col-xl-2 col-lg-2 col-md-6 mb-2">
                        <label for="estado">Estado</label>
                        <select name="estado" id="estado" class="form-control form-control-sm">
                            <option value="">Todos</option>
                            <option value="pendiente" @selected(request('estado') === 'pendiente')>Pendiente</option>
                            <option value="confirmada" @selected(request('estado') === 'confirmada')>Confirmada</option>
                            <option value="anulada" @selected(request('estado') === 'anulada')>Anulada</option>
                        </select>
                    </div>

                    <div class="form-group col-xl-2 col-lg-2 col-md-6 mb-2">
                        <label for="desde">Desde</label>
                        <input
                            type="date"
                            name="desde"
                            id="desde"
                            class="form-control form-control-sm"
                            value="{{ request('desde') }}">
                    </div>

                    <div class="form-group col-xl-2 col-lg-2 col-md-6 mb-2">
                        <label for="hasta">Hasta</label>
                        <input
                            type="date"
                            name="hasta"
                            id="hasta"
                            class="form-control form-control-sm"
                            value="{{ request('hasta') }}">
                    </div>

                    <div class="form-group col-xl-3 col-lg-3 col-md-12 mb-2">
                        <label class="d-block">&nbsp;</label>
                        <div class="d-flex align-items-center">
                            <button type="submit"
                                    class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-search mr-1"></i> Buscar
                            </button>

                            @if(request()->filled('buscar') ||
                                request()->filled('estado') ||
                                request()->filled('desde') ||
                                request()->filled('hasta'))
                                <a href="{{ route('compras.index') }}"
                                   class="btn btn-sm btn-outline-secondary ml-2"
                                   title="Limpiar búsqueda y filtros">
                                    <i class="fas fa-times mr-1"></i> Limpiar
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            </form>

            {{-- Tabla --}}
            <div class="table-responsive">
                <table class="table table-hover marisol-tabla">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Fecha</th>
                            <th>Proveedor</th>
                            <th>Documento</th>
                            <th class="text-right">Total</th>
                            <th>Estado</th>
                            <th>Registró</th>
                            <th class="text-center" style="width: 175px;">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($compras as $compra)
                            <tr>
                                <td class="font-weight-bold">{{ $compra->codigo }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($compra->fecha_compra)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ $compra->proveedor->razon_social ?? 'Proveedor no disponible' }}
                                </td>

                                <td>
                                    {{ $compra->tipo_documento ?: '—' }}
                                    {{ $compra->numero_documento ? 'N.° '.$compra->numero_documento : '' }}
                                </td>

                                <td class="text-right font-weight-bold">
                                    S/ {{ number_format((float) $compra->total, 2) }}
                                </td>

                                <td>
                                    @if($compra->estado === 'pendiente')
                                        <span class="badge badge-warning">Pendiente</span>
                                    @elseif($compra->estado === 'confirmada')
                                        <span class="badge badge-success">Confirmada</span>
                                    @else
                                        <span class="badge badge-secondary">Anulada</span>
                                    @endif
                                </td>

                                <td>{{ $compra->usuario->name ?? '—' }}</td>

                                {{-- Acciones compactas en una sola fila --}}
                                <td class="text-center">
                                    <div class="d-flex flex-nowrap justify-content-center align-items-center"
                                         style="gap: 3px;">

                                        <a href="{{ route('compras.show', $compra) }}"
                                           class="btn btn-sm btn-outline-primary btn-accion-compra"
                                           title="Ver detalle">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if($compra->estado === 'pendiente')
                                            @can('compras.editar')
                                                <a href="{{ route('compras.edit', $compra) }}"
                                                   class="btn btn-sm btn-outline-warning btn-accion-compra"
                                                   title="Editar compra">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                        @endif

                                        @if($compra->estado === 'pendiente')
                                            @can('compras.confirmar')
                                                <form method="POST"
                                                      action="{{ route('compras.confirmar', $compra) }}"
                                                      class="form-confirmar m-0">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-success btn-accion-compra"
                                                            title="Confirmar compra">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif

                                        @if(in_array($compra->estado, ['pendiente', 'confirmada'], true))
                                            @can('compras.anular')
                                                <form method="POST"
                                                      action="{{ route('compras.anular', $compra) }}"
                                                      class="form-anular m-0">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="motivo_anulacion" value="">

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger btn-accion-compra"
                                                            title="Anular compra">
                                                        <i class="fas fa-ban"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif

                                        @if(
                                            in_array($compra->estado, ['pendiente', 'anulada'], true) &&
                                            $compra->pagos_count === 0 &&
                                            $compra->movimientos_count === 0
                                        )
                                            @can('compras.eliminar')
                                                <form method="POST"
                                                      action="{{ route('compras.destroy', $compra) }}"
                                                      class="form-eliminar m-0">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-secondary btn-accion-compra"
                                                            title="Eliminar compra">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="marisol-vacio text-center py-4">
                                        <i class="fas fa-shopping-cart fa-2x mb-2 text-muted"></i>
                                        <p class="mb-0">
                                            No se encontraron compras con los filtros seleccionados.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                {{ $compras->links() }}
            </div>

        </div>
    </div>
@stop

@push('css')
<style>
    .btn-accion-compra {
        width: 27px;
        height: 27px;
        padding: 2px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        flex-shrink: 0;
    }

    .form-confirmar,
    .form-anular,
    .form-eliminar {
        display: inline-flex;
        margin: 0;
        flex-shrink: 0;
    }

    .table td {
        vertical-align: middle;
    }

    @media (max-width: 1199.98px) {
        .form-group label {
            font-size: .9rem;
        }
    }
</style>
@endpush

@push('js')
<script>
document.addEventListener('submit', function (event) {
    const form = event.target;

    if (form.matches('.form-confirmar')) {
        event.preventDefault();

        const ejecutar = function () {
            form.submit();
        };

        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                title: '¿Confirmar esta compra?',
                text: 'Se actualizará el inventario con los insumos registrados.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, confirmar',
                cancelButtonText: 'Volver',
                reverseButtons: true,
                confirmButtonColor: '#28a745'
            }).then(function (result) {
                if (result.isConfirmed) ejecutar();
            });
        } else if (window.confirm('¿Deseas confirmar esta compra y actualizar el inventario?')) {
            ejecutar();
        }

        return;
    }

    if (form.matches('.form-anular')) {
        event.preventDefault();

        const motivo = form.querySelector('[name="motivo_anulacion"]');

        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                title: '¿Anular esta compra?',
                text: 'Indica el motivo de la anulación.',
                icon: 'warning',
                input: 'textarea',
                inputPlaceholder: 'Escribe el motivo de la anulación...',
                inputAttributes: {
                    'aria-label': 'Motivo de anulación'
                },
                showCancelButton: true,
                confirmButtonText: 'Sí, anular compra',
                cancelButtonText: 'Volver',
                reverseButtons: true,
                confirmButtonColor: '#dc3545',
                inputValidator: function (value) {
                    if (!value || value.trim().length < 5) {
                        return 'El motivo debe tener al menos 5 caracteres.';
                    }

                    if (value.trim().length > 1000) {
                        return 'El motivo no puede superar los 1000 caracteres.';
                    }
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    motivo.value = result.value.trim();
                    form.submit();
                }
            });
        } else {
            const respuesta = window.prompt('Indica el motivo de la anulación (mínimo 5 caracteres):');

            if (respuesta && respuesta.trim().length >= 5 && respuesta.trim().length <= 1000) {
                motivo.value = respuesta.trim();

                if (window.confirm('¿Confirmas la anulación de esta compra?')) {
                    form.submit();
                }
            } else if (respuesta !== null) {
                window.alert('El motivo debe tener entre 5 y 1000 caracteres.');
            }
        }

        return;
    }

    if (form.matches('.form-eliminar')) {
        event.preventDefault();

        const ejecutar = function () {
            form.submit();
        };

        if (window.Swal && typeof window.Swal.fire === 'function') {
            window.Swal.fire({
                title: '¿Eliminar esta compra?',
                text: 'La compra y sus detalles se eliminarán permanentemente. Esta acción no se puede deshacer.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Volver',
                reverseButtons: true,
                confirmButtonColor: '#dc3545'
            }).then(function (result) {
                if (result.isConfirmed) ejecutar();
            });
        } else if (window.confirm('¿Estás seguro de eliminar esta compra?')) {
            ejecutar();
        }
    }
}, true);
</script>
@endpush