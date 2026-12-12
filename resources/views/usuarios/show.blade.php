@extends('adminlte::page')

@section('title', 'Detalle de usuario')

@section('content_header')
    <h1 class="marisol-titulo mb-1">
        <i class="fas fa-user mr-2"></i> Detalle del usuario
    </h1>
    <p class="marisol-subtitulo">Información, roles y permisos efectivos de la cuenta.</p>
@stop

@section('content')
    <div class="card marisol-card marisol-card-info">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <h3 class="card-title"><i class="fas fa-id-card mr-2"></i> Información de la cuenta</h3>
            @unless($usuario->hasRole('cliente') || $usuario->cliente)
                <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit mr-1"></i> Editar usuario
                </a>
            @endunless
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Nombre completo</strong>
                    <div>{{ $usuario->name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Correo electrónico</strong>
                    <div>{{ $usuario->email }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Fecha de registro</strong>
                    <div>{{ $usuario->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Estado de la cuenta</strong>
                    <div>
                        @if($usuario->activo)
                            <span class="badge badge-success">Activo</span>
                        @else
                            <span class="badge badge-danger">Desactivado</span>
                        @endif
                    </div>
                </div>
            </div>

            <hr>

            <h5 class="font-weight-bold mb-3">
                <i class="fas fa-user-shield mr-2"></i> Roles asignados
            </h5>

            @forelse($usuario->roles as $item)
                <span class="badge badge-secondary p-2 mr-1 mb-1">
                    {{ ucfirst(str_replace('_', ' ', $item->name)) }}
                </span>
            @empty
                <span class="text-muted">Sin roles asignados.</span>
            @endforelse

            <hr>

            <h5 class="font-weight-bold mb-3">
                <i class="fas fa-key mr-2"></i> Permisos efectivos
            </h5>

            @if($usuario->hasRole('administrador'))
                <div class="alert alert-info">
                    El administrador tiene acceso completo al sistema.
                </div>
            @else
                @forelse($permisosEfectivos->groupBy(fn($p) => explode('.', $p->name)[0]) as $modulo => $permisos)
                    <div class="mb-3">
                        <strong class="text-capitalize">{{ str_replace('_', ' ', $modulo) }}</strong>
                        <div class="mt-1">
                            @foreach($permisos as $permiso)
                                <span class="badge badge-light border mb-1">
                                    {{ $permiso->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Los roles asignados no tienen permisos específicos.</p>
                @endforelse
            @endif

            @if(!$usuario->activo)
                <hr>
                <h5 class="font-weight-bold text-danger">Registro de desactivación</h5>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <strong>Fecha:</strong>
                        {{ $usuario->desactivado_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Responsable:</strong>
                        {{ $usuario->desactivadoPor?->name ?? 'No disponible' }}
                    </div>
                    <div class="col-12">
                        <strong>Motivo:</strong>
                        <p class="mb-0">{{ $usuario->motivo_desactivacion ?: 'No especificado' }}</p>
                    </div>
                </div>
            @endif

            @if($usuario->cliente)
                <hr>
                <h5 class="font-weight-bold mb-3">Información adicional del cliente</h5>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <strong>Celular:</strong>
                        {{ $usuario->cliente->celular ?: 'No registrado' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Dirección:</strong>
                        {{ $usuario->cliente->direccion ?: 'No registrada' }}
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer">
            <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Volver al listado
            </a>
        </div>
    </div>
@stop