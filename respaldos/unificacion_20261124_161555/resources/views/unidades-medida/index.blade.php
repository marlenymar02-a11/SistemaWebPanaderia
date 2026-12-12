@extends('adminlte::page')

@section('title', 'Unidades de medida')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-balance-scale mr-2 unidad-icono-index"></i>
                Unidades de medida
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra las unidades utilizadas para medir los insumos y productos.
            </p>
        </div>

        <a href="{{ route('unidades-medida.create') }}"
           class="btn btn-success shadow-sm mt-2 mt-md-0">
            <i class="fas fa-plus mr-1"></i>
            Nueva unidad
        </a>
    </div>
@stop

@section('content')

    <div class="card card-outline shadow-sm card-unidades">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-ul mr-2"></i>
                Registro de unidades
            </h3>

            <div class="card-tools">
                <span class="badge badge-unidades">
                    {{ $unidades->total() }} unidades
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0 tabla-unidades">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center columna-numero">N.º</th>
                            <th>Unidad de medida</th>
                            <th>Abreviatura</th>
                            <th>Tipo</th>
                            <th>Unidad base</th>
                            <th class="text-center">Factor de conversión</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center columna-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($unidades as $unidad)
                            <tr>
                                <td class="text-center font-weight-bold">
                                    {{ $unidades->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="font-weight-bold">
                                        {{ $unidad->nombre }}
                                    </span>

                                    @if($unidad->derivadas()->exists())
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-link mr-1"></i>
                                            Unidad base de otras unidades
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge badge-light badge-abreviatura">
                                        {{ $unidad->abreviatura }}
                                    </span>
                                </td>

                                <td>
                                    @switch($unidad->tipo)
                                        @case('peso')
                                            <span class="badge badge-tipo badge-peso">
                                                <i class="fas fa-weight-hanging mr-1"></i>
                                                Peso
                                            </span>
                                            @break

                                        @case('volumen')
                                            <span class="badge badge-tipo badge-volumen">
                                                <i class="fas fa-tint mr-1"></i>
                                                Volumen
                                            </span>
                                            @break

                                        @case('longitud')
                                            <span class="badge badge-tipo badge-longitud">
                                                <i class="fas fa-ruler mr-1"></i>
                                                Longitud
                                            </span>
                                            @break

                                        @default
                                            <span class="badge badge-tipo badge-unidad">
                                                <i class="fas fa-cube mr-1"></i>
                                                Unidad
                                            </span>
                                    @endswitch
                                </td>

                                <td>
                                    @if($unidad->unidadBase)
                                        {{ $unidad->unidadBase->nombre }}
                                        <small class="text-muted">
                                            ({{ $unidad->unidadBase->abreviatura }})
                                        </small>
                                    @else
                                        <span class="text-muted">Unidad base</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="font-weight-bold">
                                        {{ rtrim(rtrim(number_format((float) $unidad->factor_conversion, 6, '.', ''), '0'), '.') }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($unidad->activo)
                                        <span class="marisol-estado marisol-estado-activo">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Activo
                                        </span>
                                    @else
                                        <span class="marisol-estado marisol-estado-inactivo">
                                            <i class="fas fa-ban mr-1"></i>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center text-nowrap">
                                    <a href="{{ route('unidades-medida.show', $unidad) }}"
                                       class="btn btn-info btn-sm"
                                       title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('unidades-medida.edit', $unidad) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('unidades-medida.destroy', $unidad) }}"
                                          method="POST"
                                          class="d-inline"
                                          data-confirmar
                                          data-titulo="¿Eliminar unidad de medida?"
                                          data-mensaje="Esta operación no se podrá deshacer. Si la unidad tiene unidades derivadas, el sistema impedirá su eliminación."
                                          data-icono="warning"
                                          data-boton="Sí, eliminar">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                title="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-balance-scale fa-3x text-muted"></i>

                                    <h5 class="mt-3 text-muted">
                                        No hay unidades registradas
                                    </h5>

                                    <p class="text-muted mb-3">
                                        Todavía no se han registrado unidades de medida.
                                    </p>

                                    <a href="{{ route('unidades-medida.create') }}"
                                       class="btn btn-success">
                                        <i class="fas fa-plus mr-1"></i>
                                        Registrar primera unidad
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($unidades->hasPages())
            <div class="card-footer clearfix">
                <div class="float-left text-muted small">
                    Mostrando {{ $unidades->firstItem() }} a
                    {{ $unidades->lastItem() }} de
                    {{ $unidades->total() }} unidades
                </div>

                <div class="float-right">
                    {{ $unidades->links() }}
                </div>
            </div>
        @endif
    </div>
@stop

@section('css')
<style>
    .card-unidades {
        border-top: 3px solid #6B3E2E !important;
        border-radius: .5rem;
        overflow: hidden;
    }

    .card-unidades .card-header {
        background-color: #FFFFFF;
    }

    .card-unidades .card-title i {
        color: #6B3E2E;
    }

    .unidad-icono-index {
        color: #6B3E2E;
    }

    .badge-unidades {
        background-color: #6B3E2E;
        color: #FFFFFF;
        font-size: .78rem;
        padding: .45em .65em;
    }

    .tabla-unidades {
        width: 100%;
    }

    .tabla-unidades th {
        white-space: nowrap;
        font-size: .875rem;
        vertical-align: middle;
    }

    .tabla-unidades td {
        font-size: .9rem;
        vertical-align: middle;
    }

    .tabla-unidades .columna-numero {
        width: 65px;
    }

    .tabla-unidades .columna-acciones {
        width: 125px;
    }

    .tabla-unidades tbody tr {
        transition: background-color .15s ease-in-out;
    }

    .tabla-unidades .btn-sm {
        margin: 1px;
    }

    .badge-abreviatura {
        color: #6B3E2E;
        border: 1px solid #E9E1D8;
        font-size: .85rem;
        padding: .4em .6em;
    }

    .badge-tipo {
        font-size: .78rem;
        padding: .45em .6em;
        font-weight: 600;
    }

    .badge-peso {
        background: #F7E8D8;
        color: #79502D;
    }

    .badge-volumen {
        background: #DDEEF5;
        color: #28627A;
    }

    .badge-longitud {
        background: #E8E2F3;
        color: #5D477D;
    }

    .badge-unidad {
        background: #E7EEE4;
        color: #47633F;
    }
</style>
@stop

@section('adminlte_js')
    @parent

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[data-confirmar]').forEach(function (formulario) {
                formulario.addEventListener('submit', function (evento) {
                    evento.preventDefault();

                    const titulo = formulario.dataset.titulo || '¿Estás seguro?';
                    const mensaje = formulario.dataset.mensaje || 'Confirma esta operación.';
                    const icono = formulario.dataset.icono || 'warning';
                    const boton = formulario.dataset.boton || 'Confirmar';

                    if (typeof Swal === 'undefined') {
                        if (window.confirm(titulo + '\n' + mensaje)) {
                            formulario.submit();
                        }
                        return;
                    }

                    Swal.fire({
                        customClass: { popup: 'marisol-swal-confirmacion' },
                        width: '380px',
                        padding: '1.15rem',
                        title: titulo,
                        text: mensaje,
                        icon: icono,
                        showCancelButton: true,
                        confirmButtonText: boton,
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