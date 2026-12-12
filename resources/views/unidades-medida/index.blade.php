@extends('adminlte::page')

@section('title', 'Unidades de medida')

@section('content_header')
    <div class="marisol-encabezado d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-balance-scale mr-2"></i>
                Unidades de medida
            </h1>

            <p class="marisol-subtitulo mb-0">
                Administra las unidades utilizadas para medir los insumos y productos.
            </p>
        </div>

        <a
            href="{{ route('unidades-medida.create') }}"
            class="btn btn-primary mt-2 mt-md-0"
        >
            <i class="fas fa-plus mr-1"></i>
            Nueva unidad
        </a>
    </div>
@stop
@section('content')
    {{-- BUSCADOR --}}
    <div class="marisol-buscador mb-3">
        <form action="{{ route('unidades-medida.index') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-12 col-md">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>

                        <input type="search"
                               name="buscar"
                               class="form-control"
                               placeholder="Buscar por nombre de unidad de medida, abreviatura, tipo..."
                               value="{{ $buscar ?? request('buscar', '') }}"
                               maxlength="150"
                               aria-label="Buscar unidades de medida">
                    </div>
                </div>

                <div class="col-12 col-md-auto mt-2 mt-md-0">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary btn-marisol-buscar">
                            <i class="fas fa-search mr-1"></i>
                            Buscar
                        </button>

                        @if(trim($buscar ?? request('buscar', '')) !== '')
                            <a href="{{ route('unidades-medida.index') }}"
                               class="btn btn-secondary btn-marisol-buscar">
                                <i class="fas fa-eraser mr-1"></i>
                                Limpiar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
    <div class="card marisol-card marisol-card-primary">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title">
                <i class="fas fa-list-ul mr-2"></i>
                Registro de unidades
            </h3>

            <span class="marisol-badge-principal">
                {{ $unidades->total() }} unidades
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table marisol-tabla table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="text-center">N.º</th>
                            <th>Unidad de medida</th>
                            <th>Abreviatura</th>
                            <th>Tipo</th>
                            <th>Unidad base</th>
                            <th class="text-center">Factor de conversión</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($unidades as $unidad)
                            <tr>
                                <td class="text-center">
                                    {{ $unidades->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <strong>{{ $unidad->nombre }}</strong>

                                    @if($unidad->derivadas()->exists())
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-link mr-1"></i>
                                            Unidad base de otras unidades
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge badge-light border text-dark">
                                        {{ $unidad->abreviatura }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge badge-light border text-dark">
                                        @switch($unidad->tipo)
                                            @case('peso')
                                                <i class="fas fa-weight-hanging mr-1"></i>
                                                Peso
                                                @break

                                            @case('volumen')
                                                <i class="fas fa-tint mr-1"></i>
                                                Volumen
                                                @break

                                            @case('longitud')
                                                <i class="fas fa-ruler mr-1"></i>
                                                Longitud
                                                @break

                                            @default
                                                <i class="fas fa-cube mr-1"></i>
                                                Unidad
                                        @endswitch
                                    </span>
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
                                    <strong>
                                        {{ rtrim(rtrim(number_format((float) $unidad->factor_conversion, 6, '.', ''), '0'), '.') }}
                                    </strong>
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
                                    title="Ver detalle"
                                    aria-label="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('unidades-medida.edit', $unidad) }}"
                                    class="btn btn-warning btn-sm"
                                    title="Editar"
                                    aria-label="Editar">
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
                                                title="Eliminar"
                                                aria-label="Eliminar">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="marisol-vacio text-center py-5">
                                        <i class="fas fa-balance-scale fa-3x"></i>

                                        <h5 class="mt-3">
                                            No hay unidades registradas
                                        </h5>

                                        <p class="mb-3">
                                            Todavía no se han registrado unidades de medida.
                                        </p>

                                        <a
                                            href="{{ route('unidades-medida.create') }}"
                                            class="btn btn-primary"
                                        >
                                            <i class="fas fa-plus mr-1"></i>
                                            Registrar primera unidad
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($unidades->hasPages())
            <div class="card-body border-top">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <small class="text-muted mb-2 mb-md-0">
                        Mostrando {{ $unidades->firstItem() }} a
                        {{ $unidades->lastItem() }} de
                        {{ $unidades->total() }} unidades
                    </small>

                    <div>
                        {{ $unidades->links() }}
                    </div>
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
                        customClass: {
                            popup: 'marisol-swal-confirmacion'
                        },
                        width: '350px',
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