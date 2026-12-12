@extends('adminlte::page')

@section('title', 'Proveedores')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-truck mr-2 proveedor-icono-index"></i>
                Proveedores
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra el directorio de proveedores de la panadería.
            </p>
        </div>

        <a href="{{ route('proveedores.create') }}"
           class="btn btn-success shadow-sm mt-2 mt-md-0">
            <i class="fas fa-plus mr-1"></i>
            Nuevo proveedor
        </a>
    </div>
@stop

@section('content')

    {{-- BUSCADOR --}}
    <div class="buscador-proveedores mb-3">
        <form action="{{ route('proveedores.index') }}" method="GET">
            <div class="row align-items-center">
                <div class="col-12 col-md">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>

                        <input
                            type="search"
                            name="buscar"
                            class="form-control"
                            placeholder="Buscar por razón social, nombre comercial, documento o contacto..."
                            value="{{ $buscar }}"
                            maxlength="150"
                            aria-label="Buscar proveedores"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-auto mt-2 mt-md-0">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-buscador">
                            <i class="fas fa-search mr-1"></i>
                            Buscar
                        </button>

                        @if(trim($buscar ?? '') !== '')
                            <a href="{{ route('proveedores.index') }}"
                               class="btn btn-secondary btn-buscador">
                                <i class="fas fa-eraser mr-1"></i>
                                Limpiar
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- DIRECTORIO --}}
    <div class="card card-outline shadow-sm card-proveedores">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-ul mr-2"></i>
                Directorio de proveedores
            </h3>

            <div class="card-tools">
                <span class="badge badge-proveedores">
                    {{ $proveedores->total() }} proveedores
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0 tabla-proveedores">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center columna-numero">N.º</th>
                            <th>Proveedor</th>
                            <th>Documento</th>
                            <th>Contacto</th>
                            <th>Celular</th>
                            <th>Correo electrónico</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center columna-acciones">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($proveedores as $proveedor)
                            <tr>
                                <td class="text-center font-weight-bold">
                                    {{ $proveedores->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="font-weight-bold">
                                        {{ $proveedor->razon_social }}
                                    </span>

                                    @if($proveedor->nombre_comercial)
                                        <br>
                                        <small class="text-muted">
                                            {{ $proveedor->nombre_comercial }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $proveedor->tipo_documento }}:
                                    </span>
                                    {{ $proveedor->numero_documento }}
                                </td>

                                <td>
                                    {{ $proveedor->contacto ?: '—' }}
                                </td>

                                <td>
                                    @if($proveedor->celular)
                                        <i class="fas fa-mobile-alt mr-1 text-muted"></i>
                                        {{ $proveedor->celular }}
                                    @else
                                        <span class="text-muted">Sin celular</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $proveedor->email ?: '—' }}
                                </td>

                                <td class="text-center">
                                    @if($proveedor->activo)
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
                                    <a href="{{ route('proveedores.show', $proveedor) }}"
                                       class="btn btn-info btn-sm"
                                       title="Ver detalle">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('proveedores.edit', $proveedor) }}"
                                       class="btn btn-warning btn-sm"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if($proveedor->activo)
                                        <form action="{{ route('proveedores.destroy', $proveedor) }}"
                                              method="POST"
                                              class="d-inline"
                                              data-confirmar
                                              data-titulo="¿Eliminar proveedor?"
                                              data-mensaje="Si no tiene registros relacionados, se eliminará definitivamente. Si existen relaciones, se desactivará para conservar la trazabilidad."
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
                                    @else
                                        <form action="{{ route('proveedores.activar', $proveedor) }}"
                                              method="POST"
                                              class="d-inline"
                                              data-confirmar
                                              data-titulo="¿Activar proveedor?"
                                              data-mensaje="El proveedor volverá a estar activo."
                                              data-icono="question"
                                              data-boton="Sí, activar">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-success btn-sm"
                                                    title="Activar">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="fas fa-truck fa-3x text-muted"></i>

                                    @if($buscar)
                                        <h5 class="mt-3 text-muted">
                                            No se encontraron proveedores
                                        </h5>
                                        <p class="text-muted mb-3">
                                            No hay proveedores que coincidan con
                                            "{{ $buscar }}".
                                        </p>
                                        <a href="{{ route('proveedores.index') }}"
                                           class="btn btn-secondary">
                                            <i class="fas fa-eraser mr-1"></i>
                                            Limpiar búsqueda
                                        </a>
                                    @else
                                        <h5 class="mt-3 text-muted">
                                            No hay proveedores registrados
                                        </h5>
                                        <p class="text-muted mb-3">
                                            Todavía no se han registrado proveedores en el sistema.
                                        </p>
                                        <a href="{{ route('proveedores.create') }}"
                                           class="btn btn-success">
                                            <i class="fas fa-plus mr-1"></i>
                                            Registrar primer proveedor
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($proveedores->hasPages())
            <div class="card-footer clearfix">
                <div class="float-left text-muted small">
                    Mostrando {{ $proveedores->firstItem() }} a
                    {{ $proveedores->lastItem() }} de
                    {{ $proveedores->total() }} proveedores
                </div>

                <div class="float-right">
                    {{ $proveedores->links() }}
                </div>
            </div>
        @endif
    </div>
@stop

@section('css')
<style>
    .buscador-proveedores {
        width: 100%;
    }

    .buscador-proveedores .input-group {
        min-height: 40px;
    }

    .buscador-proveedores .input-group-text {
        background-color: #F7F2EA;
        border-color: #ded6ce;
        color: #6C757D;
        padding-left: 14px;
        padding-right: 14px;
    }

    .buscador-proveedores .form-control {
        border-color: #ded6ce;
        min-height: 40px;
    }

    .buscador-proveedores .form-control:focus {
        border-color: #D99A45;
        box-shadow: 0 0 0 .2rem rgba(217, 154, 69, .15);
    }

    .btn-buscador {
        min-width: 105px;
        min-height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .card-proveedores {
        border-top: 3px solid #6B3E2E !important;
        border-radius: .5rem;
        overflow: hidden;
    }

    .card-proveedores .card-header {
        background-color: #FFFFFF;
    }

    .card-proveedores .card-title i {
        color: #6B3E2E;
    }

    .badge-proveedores {
        background-color: #6B3E2E;
        color: #FFFFFF;
        font-size: .78rem;
        padding: .45em .65em;
    }

    .tabla-proveedores {
        width: 100%;
    }

    .tabla-proveedores th {
        white-space: nowrap;
        font-size: .875rem;
        vertical-align: middle;
    }

    .tabla-proveedores td {
        font-size: .9rem;
        vertical-align: middle;
    }

    .tabla-proveedores .columna-numero {
        width: 65px;
    }

    .tabla-proveedores .columna-acciones {
        width: 145px;
    }

    .tabla-proveedores tbody tr {
        transition: background-color .15s ease-in-out;
    }

    .tabla-proveedores .btn-sm {
        margin: 1px;
    }

    @media (max-width: 575.98px) {
        .btn-buscador {
            flex: 1;
        }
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