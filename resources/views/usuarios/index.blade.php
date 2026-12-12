@extends('adminlte::page')

@section('title', 'Gestión de usuarios')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-users mr-2"></i> Gestión de usuarios
            </h1>
            <p class="marisol-subtitulo mb-0">
                Administra las cuentas, roles y estados de acceso.
            </p>
        </div>

        <a href="{{ route('usuarios.create') }}" class="btn btn-success mt-2">
            <i class="fas fa-plus mr-1"></i> Nuevo usuario
        </a>
    </div>
@stop

@section('content')
    <div class="marisol-buscador mb-3">
        <form method="GET" action="{{ route('usuarios.index') }}">
            <div class="row align-items-end">
                <div class="col-md-4 mb-2">
                    <label for="buscar">Buscar usuario</label>
                    <input type="search" id="buscar" name="buscar"
                           class="form-control"
                           placeholder="Nombre o correo electrónico"
                           value="{{ $buscar }}">
                </div>

                <div class="col-md-3 mb-2">
                    <label for="rol">Rol</label>
                    <select name="rol" id="rol" class="form-control">
                        <option value="">Todos los roles</option>
                        @foreach($roles as $item)
                            <option value="{{ $item->name }}" @selected($rol === $item->name)>
                                {{ ucfirst(str_replace('_', ' ', $item->name)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-2">
                    <label for="estado">Estado</label>
                    <select name="estado" id="estado" class="form-control">
                        <option value="">Todos</option>
                        <option value="activo" @selected($estado === 'activo')>Activos</option>
                        <option value="inactivo" @selected($estado === 'inactivo')>Desactivados</option>
                    </select>
                </div>

                <div class="col-md-2 mb-2 d-flex">
                    <button class="btn btn-primary flex-grow-1 mr-1" type="submit">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary" title="Limpiar">
                        <i class="fas fa-eraser"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card marisol-card marisol-card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list-ul mr-2"></i> Registro de usuarios</h3>
            <div class="card-tools">
                <span class="marisol-badge-principal">{{ $usuarios->total() }} usuarios</span>
            </div>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped mb-0 marisol-tabla">
                <thead>
                    <tr>
                        <th class="text-center">N.º</th>
                        <th>Usuario</th>
                        <th>Correo electrónico</th>
                        <th>Roles asignados</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td class="text-center">
                                {{ $usuarios->firstItem() + $loop->index }}
                            </td>
                            <td>
                                <strong>{{ $usuario->name }}</strong>
                                @if($usuario->id === auth()->id())
                                    <br><small class="text-muted">Tu cuenta</small>
                                @endif
                            </td>
                            <td>{{ $usuario->email }}</td>
                            <td>
                                @forelse($usuario->roles as $item)
                                    <span class="badge badge-secondary mb-1">
                                        {{ ucfirst(str_replace('_', ' ', $item->name)) }}
                                    </span>
                                @empty
                                    <span class="text-muted">Sin rol</span>
                                @endforelse
                            </td>
                            <td class="text-center">
                                @if($usuario->activo)
                                    <span class="badge badge-success">Activo</span>
                                @else
                                    <span class="badge badge-danger">Desactivado</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('usuarios.show', $usuario) }}"
                                   class="btn btn-info btn-sm" title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @unless($usuario->hasRole('cliente') || $usuario->cliente)
                                    <a href="{{ route('usuarios.edit', $usuario) }}"
                                       class="btn btn-warning btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if($usuario->activo && $usuario->id !== auth()->id() && $usuario->id !== 1)
                                        <button type="button"
                                                class="btn btn-danger btn-sm"
                                                title="Desactivar"
                                                data-toggle="modal"
                                                data-target="#modalDesactivar{{ $usuario->id }}">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    @elseif(!$usuario->activo)
                                        <form action="{{ route('usuarios.activar', $usuario) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Deseas reactivar esta cuenta?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-success btn-sm" title="Reactivar">
                                                <i class="fas fa-user-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endunless
                            </td>
                        </tr>

                        @if($usuario->activo && $usuario->id !== auth()->id() && $usuario->id !== 1 && !($usuario->hasRole('cliente') || $usuario->cliente))
                            <div class="modal fade" id="modalDesactivar{{ $usuario->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form action="{{ route('usuarios.desactivar', $usuario) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Desactivar cuenta</h5>
                                                <button type="button" class="close" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Se desactivará la cuenta de <strong>{{ $usuario->name }}</strong>.</p>
                                                <label for="motivo{{ $usuario->id }}">Motivo de desactivación</label>
                                                <textarea name="motivo_desactivacion"
                                                          id="motivo{{ $usuario->id }}"
                                                          class="form-control"
                                                          rows="3" minlength="5" maxlength="500"
                                                          required></textarea>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-user-slash mr-1"></i> Desactivar cuenta
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted"></i>
                                <h5 class="mt-3">No se encontraron usuarios</h5>
                                <p class="text-muted">Prueba cambiando los filtros de búsqueda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($usuarios->hasPages())
            <div class="card-footer">
                {{ $usuarios->withQueryString()->links() }}
            </div>
        @endif
    </div>
@stop