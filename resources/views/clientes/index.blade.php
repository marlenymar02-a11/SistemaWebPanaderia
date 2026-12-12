@extends('adminlte::page')

@section('title', 'Gestion de clientes')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-user-friends mr-2"></i> Gestion de clientes
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra las cuentas y los datos de contacto de tus clientes.
            </p>
        </div>
        <a href="{{ route('clientes.create') }}" class="btn btn-success mt-2">
            <i class="fas fa-user-plus mr-1"></i> Nuevo cliente
        </a>
    </div>
@stop

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="small-box bg-light">
                <div class="inner">
                    <h3>{{ $resumen['total'] }}</h3>
                    <p>Clientes registrados</p>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="small-box bg-light">
                <div class="inner">
                    <h3 class="text-success">{{ $resumen['activos'] }}</h3>
                    <p>Cuentas activas</p>
                </div>
                <div class="icon text-success"><i class="fas fa-user-check"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="small-box bg-light">
                <div class="inner">
                    <h3 class="text-danger">{{ $resumen['inactivos'] }}</h3>
                    <p>Cuentas desactivadas</p>
                </div>
                <div class="icon text-danger"><i class="fas fa-user-slash"></i></div>
            </div>
        </div>
    </div>

    <div class="marisol-buscador mb-3">
        <form method="GET" action="{{ route('clientes.index') }}">
            <div class="row align-items-end">
                <div class="col-md-6 mb-2">
                    <label for="buscar">Buscar cliente</label>
                    <input type="search" id="buscar" name="buscar"
                           class="form-control"
                           placeholder="Nombre, correo, celular o direccion"
                           value="{{ $buscar }}">
                </div>
                <div class="col-md-3 mb-2">
                    <label for="estado">Estado de cuenta</label>
                    <select name="estado" id="estado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="activo" @selected($estado === 'activo')>Activos</option>
                        <option value="inactivo" @selected($estado === 'inactivo')>Desactivados</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2 d-flex">
                    <button type="submit" class="btn btn-primary flex-grow-1 mr-1">
                        <i class="fas fa-search mr-1"></i> Buscar
                    </button>
                    <a href="{{ route('clientes.index') }}" class="btn btn-secondary" title="Limpiar filtros">
                        <i class="fas fa-eraser"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card marisol-card marisol-card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list-ul mr-2"></i> Registro de clientes
            </h3>
            <div class="card-tools">
                <span class="marisol-badge-principal">{{ $clientes->total() }} clientes</span>
            </div>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped mb-0 marisol-tabla">
                <thead>
                    <tr>
                        <th class="text-center">N.°</th>
                        <th>Cliente</th>
                        <th>Correo electronico</th>
                        <th>Celular</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clientes as $cliente)
                        <tr>
                            <td class="text-center">{{ $clientes->firstItem() + $loop->index }}</td>
                            <td>
                                <strong>{{ $cliente->user->name }}</strong>
                                <div class="small text-muted">
                                    Registrado: {{ $cliente->created_at?->format('d/m/Y') ?? 'No disponible' }}
                                </div>
                            </td>
                            <td>{{ $cliente->user->email }}</td>
                            <td>{{ $cliente->celular ?: 'No registrado' }}</td>
                            <td class="text-center">
                                @if($cliente->user->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Desactivado</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('clientes.show', $cliente) }}"
                                   class="btn btn-info btn-sm" title="Ver detalle">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('clientes.edit', $cliente) }}"
                                   class="btn btn-warning btn-sm" title="Editar datos">
                                    <i class="fas fa-edit"></i>
                                </a>

                                @if($cliente->user->activo)
                                    <form action="{{ route('clientes.desactivar', $cliente) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return solicitarMotivoCliente(this)">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="motivo_desactivacion">
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                title="Desactivar cuenta">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('clientes.activar', $cliente) }}"
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Deseas reactivar la cuenta de este cliente?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-success btn-sm"
                                                title="Reactivar cuenta">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-user-friends fa-3x text-muted"></i>
                                <h5 class="mt-3">No se encontraron clientes</h5>
                                <p class="text-muted mb-0">Prueba cambiando los filtros de busqueda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($clientes->hasPages())
            <div class="card-footer">
                {{ $clientes->links() }}
            </div>
        @endif
    </div>
@stop

@section('js')
<script>
    function solicitarMotivoCliente(formulario) {
        const motivo = window.prompt('Indica el motivo de la desactivacion (minimo 5 caracteres):');

        if (motivo === null) {
            return false;
        }

        if (motivo.trim().length < 5) {
            window.alert('El motivo debe tener al menos 5 caracteres.');
            return false;
        }

        if (!window.confirm('¿Confirmas la desactivacion de esta cuenta?')) {
            return false;
        }

        formulario.querySelector('[name="motivo_desactivacion"]').value = motivo.trim();
        return true;
    }
</script>
@stop