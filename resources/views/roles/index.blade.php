@extends('adminlte::page')

@section('title', 'Gestión de roles')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-user-shield mr-2"></i> Gestión de roles
            </h1>
            <p class="marisol-subtitulo">Configura los roles y permisos del personal.</p>
        </div>
        <a href="{{ route('roles.create') }}" class="btn btn-success mt-2">
            <i class="fas fa-plus mr-1"></i> Nuevo rol
        </a>
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-primary shadow-sm">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list mr-2"></i> Roles registrados</h3>
        </div>

        <div class="card-body p-0 table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Rol</th>
                        <th class="text-center">Usuarios</th>
                        <th class="text-center">Permisos</th>
                        <th>Tipo</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $rol)
                        <tr>
                            <td>
                                <strong>{{ ucfirst(str_replace('_', ' ', $rol->name)) }}</strong>
                                <br><small class="text-muted">{{ $rol->name }}</small>
                            </td>
                            <td class="text-center">{{ $rol->users_count }}</td>
                            <td class="text-center">
                                @if($rol->name === 'administrador')
                                    <span class="badge badge-success">Acceso completo</span>
                                @else
                                    {{ $rol->permissions->count() }}
                                @endif
                            </td>
                            <td>
                                @if($rol->name === 'administrador')
                                    <span class="badge badge-primary">Protegido</span>
                                @else
                                    <span class="badge badge-secondary">Personalizable</span>
                                @endif
                            </td>
                            <td class="text-center text-nowrap">
                                @if($rol->name === 'administrador')
                                    <span class="text-muted small">No editable</span>
                                @else
                                    <a href="{{ route('roles.edit', $rol) }}"
                                       class="btn btn-warning btn-sm" title="Editar permisos">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    @if($rol->users_count === 0)
                                        <form action="{{ route('roles.destroy', $rol) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar este rol?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-danger btn-sm" disabled
                                                title="El rol está asignado a usuarios">
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">No hay roles registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-1"></i>
        El rol administrador conserva todos los permisos. El rol cliente se mantiene separado de esta gestión.
    </div>
@stop