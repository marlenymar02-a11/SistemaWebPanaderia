@extends('adminlte::page')

@section('title', 'Costos de insumos')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="marisol-titulo mb-1">
                <i class="fas fa-coins mr-2"></i> Costos de insumos
            </h1>
            <p class="marisol-subtitulo mb-0">
                Consulta y actualiza los costos unitarios con un historial de cambios.
            </p>
        </div>

        <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Volver al inventario
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>No se pudo actualizar el costo.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="alert alert-info">
        <i class="fas fa-info-circle mr-1"></i>
        Los cambios de costo se aplicarán a las futuras producciones.
        Los costos guardados en producciones anteriores se conservarán.
        Toda modificación requiere una observación.
    </div>

    @foreach($insumos as $insumo)
        <div class="card marisol-card marisol-card-primary">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-box mr-2"></i>{{ $insumo->nombre }}
                </h3>
                <span class="badge badge-light">
                    {{ $insumo->unidadMedida->abreviatura
                        ?? $insumo->unidadMedida->nombre
                        ?? 'Sin unidad' }}
                </span>
            </div>

            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-lg-4 mb-3">
                        <label> Costo unitario actual </label>
                        <div class="h4 text-primary font-weight-bold mb-0">
                            S/ {{ number_format((float) $insumo->costo_unitario, 4) }}
                        </div>
                        <small class="text-muted">
                            Por {{ $insumo->unidadMedida->abreviatura
                                ?? $insumo->unidadMedida->nombre
                                ?? 'unidad' }}
                        </small>
                    </div>

                    <div class="col-lg-8">
                        <form method="POST"
                              action="{{ route('inventario.costos.actualizar', $insumo) }}"
                              onsubmit="return confirm('¿Confirmas la actualización del costo de este insumo?');">
                            @csrf
                            @method('PUT')

                            <div class="form-row align-items-end">
                                <div class="form-group col-md-4">
                                    <label for="costo_{{ $insumo->id }}">Nuevo costo unitario (S/)</label>
                                    <input type="number"
                                           name="costo_unitario"
                                           id="costo_{{ $insumo->id }}"
                                           class="form-control"
                                           min="0"
                                           max="999999999"
                                           step="0.0001"
                                           required
                                           value="{{ number_format((float) $insumo->costo_unitario, 4, '.', '') }}">
                                </div>

                                <div class="form-group col-md-5">
                                    <label for="observacion_{{ $insumo->id }}">Motivo del cambio</label>
                                    <input type="text"
                                           name="observacion"
                                           id="observacion_{{ $insumo->id }}"
                                           class="form-control"
                                           maxlength="500"
                                           required
                                           placeholder="Ej. Nuevo precio del proveedor">
                                </div>

                                <div class="form-group col-md-3">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-save mr-1"></i> Actualizar costo
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <hr>

                <h6 class="font-weight-bold mb-3">
                    <i class="fas fa-history mr-1"></i> Historial de costos
                </h6>

                @php
                    $historial = $insumo->costos->sortByDesc('created_at');
                @endphp

                @if($historial->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-sm table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Fecha</th>
                                    <th>Usuario</th>
                                    <th class="text-right">Costo anterior</th>
                                    <th class="text-right">Costo nuevo</th>
                                    <th>Motivo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($historial as $registro)
                                    <tr>
                                        <td>{{ $registro->created_at?->format('d/m/Y H:i') }}</td>
                                        <td>{{ $registro->usuario->name ?? 'Usuario no disponible' }}</td>
                                        <td class="text-right">
                                            S/ {{ number_format((float) $registro->costo_anterior, 4) }}
                                        </td>
                                        <td class="text-right font-weight-bold text-primary">
                                            S/ {{ number_format((float) $registro->costo_nuevo, 4) }}
                                        </td>
                                        <td>{{ $registro->observacion ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Todavía no existen modificaciones registradas para este insumo.
                    </p>
                @endif
            </div>
        </div>
    @endforeach

@stop