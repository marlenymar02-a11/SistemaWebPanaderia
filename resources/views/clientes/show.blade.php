@extends('adminlte::page')

@section('title', 'Detalle del cliente')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-user mr-2"></i> Detalle del cliente
            </h1>
            <p class="marisol-subtitulo mb-0">Informacion de contacto y estado de la cuenta.</p>
        </div>
        <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning mt-2">
            <i class="fas fa-edit mr-1"></i> Editar cliente
        </a>
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-id-card mr-2"></i> Informacion personal</h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Nombre completo</strong>
                    <div>{{ $cliente->user->name }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Correo electronico</strong>
                    <div>{{ $cliente->user->email }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Celular</strong>
                    <div>{{ $cliente->celular ?: 'No registrado' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Direccion</strong>
                    <div>{{ $cliente->direccion ?: 'No registrada' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Fecha de registro</strong>
                    <div>{{ $cliente->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}</div>
                </div>
                <div class="col-md-6 mb-3">
                    <strong>Estado de la cuenta</strong>
                    <div>
                        @if($cliente->user->activo)
                            <span class="badge badge-success">Activa</span>
                        @else
                            <span class="badge badge-danger">Desactivada</span>
                        @endif
                    </div>
                </div>
            </div>

            @if(!$cliente->user->activo)
                <hr>
                <h5 class="font-weight-bold text-danger">Registro de desactivacion</h5>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <strong>Fecha:</strong>
                        {{ $cliente->user->desactivado_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <strong>Responsable:</strong>
                        {{ $cliente->user->desactivadoPor?->name ?? 'No disponible' }}
                    </div>
                    <div class="col-12">
                        <strong>Motivo:</strong>
                        <p class="mb-0">{{ $cliente->user->motivo_desactivacion ?: 'No especificado' }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer d-flex justify-content-between flex-wrap">
            <a href="{{ route('clientes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i> Volver al listado
            </a>

            @if($cliente->user->activo)
                <form action="{{ route('clientes.desactivar', $cliente) }}" method="POST"
                      onsubmit="return solicitarMotivoCliente(this)">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="motivo_desactivacion">
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-user-slash mr-1"></i> Desactivar cuenta
                    </button>
                </form>
            @else
                <form action="{{ route('clientes.activar', $cliente) }}" method="POST"
                      onsubmit="return confirm('¿Deseas reactivar la cuenta de este cliente?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-user-check mr-1"></i> Reactivar cuenta
                    </button>
                </form>
            @endif
        </div>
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