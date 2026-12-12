
@extends('adminlte::page')

@section('title', 'Detalle del proveedor')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo marisol-titulo-info mb-1">
                <i class="fas fa-eye mr-2"></i>
                Detalle del proveedor
            </h1>
            <p class="marisol-subtitulo mb-0">
                Información general de {{ $proveedor->razon_social }}.
            </p>
        </div>

        <a href="{{ route('proveedores.index') }}"
           class="btn btn-secondary shadow-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i>
            Volver
        </a>
    </div>
@stop

@section('content')
    <div class="card marisol-card marisol-card-info shadow-sm">
        <div class="card-header py-2">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-building mr-2"></i>
                {{ $proveedor->razon_social }}
            </h3>

            <div class="card-tools">
                @if($proveedor->activo)
                    <span class="badge badge-success">Activo</span>
                @else
                    <span class="badge badge-secondary">Inactivo</span>
                @endif
            </div>
        </div>

        <div class="card-body py-3">
            <div class="row">

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-id-card marisol-detalle-icono"></i>
                        <div>
                            <small>Tipo de documento</small>
                            <strong>{{ $proveedor->tipo_documento ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-hashtag marisol-detalle-icono"></i>
                        <div>
                            <small>Número de documento</small>
                            <strong>{{ $proveedor->numero_documento ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-store marisol-detalle-icono"></i>
                        <div>
                            <small>Nombre comercial</small>
                            <strong>{{ $proveedor->nombre_comercial ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-user marisol-detalle-icono"></i>
                        <div>
                            <small>Persona de contacto</small>
                            <strong>{{ $proveedor->contacto ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-mobile-alt marisol-detalle-icono"></i>
                        <div>
                            <small>Celular</small>
                            <strong>{{ $proveedor->celular ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-phone marisol-detalle-icono"></i>
                        <div>
                            <small>Teléfono</small>
                            <strong>{{ $proveedor->telefono ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-envelope marisol-detalle-icono"></i>
                        <div>
                            <small>Correo electrónico</small>
                            <strong>{{ $proveedor->email ?: 'No registrado' }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="marisol-detalle-item">
                        <i class="fas fa-map-marker-alt marisol-detalle-icono"></i>
                        <div>
                            <small>Dirección</small>
                            <strong>{{ $proveedor->direccion ?: 'No registrada' }}</strong>
                        </div>
                    </div>
                </div>

            </div>

            @if($proveedor->observaciones)
                <div class="marisol-observaciones">
                    <i class="fas fa-sticky-note marisol-detalle-icono"></i>
                    <div>
                        <small>Observaciones</small>
                        <p class="mb-0">{{ $proveedor->observaciones }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer bg-white py-2">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <small class="text-muted">
                    <i class="far fa-calendar-alt mr-1"></i>
                    Registrado:
                    {{ $proveedor->created_at?->format('d/m/Y H:i') ?? 'No disponible' }}

                    <span class="mx-2">|</span>

                    Actualizado:
                    {{ $proveedor->updated_at?->format('d/m/Y H:i') ?? 'No disponible' }}
                </small>

                <a href="{{ route('proveedores.edit', $proveedor) }}"
                   class="btn btn-warning btn-sm mt-2 mt-md-0">
                    <i class="fas fa-edit mr-1"></i>
                    Editar proveedor
                </a>
            </div>
        </div>
    </div>
@stop
