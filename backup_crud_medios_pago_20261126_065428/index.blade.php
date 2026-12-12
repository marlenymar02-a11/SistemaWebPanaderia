@extends('adminlte::page')

@section('title', 'Medios de pago')

@section('content_header')
    <h1>Medios de pago</h1>
    <p class="text-muted mb-0">
        Administra las opciones disponibles para registrar pagos en el sistema.
    </p>
@stop

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@can('medios_pago.administrar')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-plus-circle mr-1"></i>
            Registrar medio de pago
        </h3>
    </div>

    <form action="{{ route('medios-pago.store') }}" method="POST">
        @csrf

        <div class="card-body">
            <div class="form-group mb-0">
                <label for="nombre">Nombre del medio de pago</label>

                <div class="input-group">
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        class="form-control"
                        maxlength="20"
                        required
                        value="{{ old('nombre') }}"
                        placeholder="Ej. Plin, Transferencia, Tarjeta"
                    >

                    <div class="input-group-append">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Registrar
                        </button>
                    </div>
                </div>

                <small class="text-muted">
                    Máximo 20 caracteres. Los medios nuevos se activan automáticamente.
                </small>
            </div>
        </div>
    </form>
</div>
@endcan

<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-wallet mr-1"></i>
            Medios registrados
        </h3>

        <div class="card-tools">
            <span class="badge badge-secondary">
                {{ $mediosPago->count() }} registrados
            </span>
        </div>
    </div>

    <div class="card-body table-responsive p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 70px">N.º</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    @can('medios_pago.administrar')
                        <th style="width: 340px">Acciones</th>
                    @endcan
                </tr>
            </thead>

            <tbody>
                @forelse($mediosPago as $medio)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $medio->nombre }}</strong>
                        </td>

                        <td>
                            @if($medio->activo)
                                <span class="badge badge-success">Activo</span>
                            @else
                                <span class="badge badge-secondary">Inactivo</span>
                            @endif
                        </td>

                        @can('medios_pago.administrar')
                            <td>
                                <form
                                    action="{{ route('medios-pago.update', $medio) }}"
                                    method="POST"
                                    class="d-inline-flex align-items-center mb-1"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="text"
                                        name="nombre"
                                        class="form-control form-control-sm"
                                        maxlength="20"
                                        required
                                        value="{{ $medio->nombre }}"
                                        aria-label="Nombre de {{ $medio->nombre }}"
                                        style="width: 145px"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-primary ml-1"
                                        title="Guardar nombre"
                                    >
                                        <i class="fas fa-save"></i>
                                    </button>
                                </form>

                                <form
                                    action="{{ route('medios-pago.estado', $medio) }}"
                                    method="POST"
                                    class="d-inline"
                                    @if($medio->activo)
                                        data-confirm="¿Deseas desactivar el medio de pago {{ $medio->nombre }}?"
                                    @endif
                                >
                                    @csrf
                                    @method('PATCH')

                                    @if($medio->activo)
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                        >
                                            <i class="fas fa-ban mr-1"></i>
                                            Desactivar
                                        </button>
                                    @else
                                        <button
                                            type="submit"
                                            class="btn btn-sm btn-outline-success"
                                        >
                                            <i class="fas fa-check mr-1"></i>
                                            Activar
                                        </button>
                                    @endif
                                </form>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td
                            colspan="@can('medios_pago.administrar') 4 @else 3 @endcan"
                            class="text-center text-muted py-4"
                        >
                            No hay medios de pago registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer text-muted">
        <i class="fas fa-info-circle mr-1"></i>
        Los medios desactivados dejan de aparecer en nuevos registros.
        Los pagos históricos no se eliminan.
    </div>
</div>
@stop

@push('js')
<script>
(function () {
    document.addEventListener('submit', function (event) {
        const form = event.target;

        if (
            !form ||
            !form.matches ||
            !form.matches('form[data-confirm]')
        ) {
            return;
        }

        event.preventDefault();

        const mensaje = form.dataset.confirm;

        if (typeof Swal === 'undefined') {
            if (window.confirm(mensaje)) {
                form.submit();
            }

            return;
        }

        Swal.fire({
            title: '¿Estás seguro?',
            text: mensaje,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8b5e3c',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, desactivar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            focusCancel: true
        }).then(function (resultado) {
            if (resultado.isConfirmed) {
                form.submit();
            }
        });
    });
})();
</script>
@endpush