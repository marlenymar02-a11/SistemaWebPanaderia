@extends('adminlte::page')

@section('title', 'Editar medio de pago')

@section('content_header')
    <h1 class="marisol-titulo">Configurar medio de pago</h1>
    <p class="text-muted">Administra cómo se utiliza este medio en los pedidos.</p>
@stop

@section('content')
<style>
    .marisol-panel {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 5px 22px rgba(56,41,31,.08);
        overflow: hidden;
    }
    .marisol-panel .card-header {
        background: #38291f;
        color: #fff;
        padding: 18px 22px;
        border: 0;
    }
    .marisol-panel .card-body { padding: 24px; }
    .marisol-panel .form-control {
        border-radius: 8px;
        min-height: 42px;
    }
    .marisol-panel label { color: #38291f; font-weight: 600; }
    .marisol-ayuda { color: #81766d; font-size: 13px; }
    .marisol-opcion {
        padding: 15px;
        border: 1px solid #eadfce;
        border-radius: 10px;
        margin-bottom: 12px;
        background: #fffdf9;
    }
    .marisol-opcion label { margin-bottom: 3px; }
    .marisol-opcion input { margin-right: 8px; }
    .marisol-boton {
        background: #38291f;
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 9px 18px;
    }
    .marisol-boton:hover { background: #594331; color: #fff; }
</style>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card marisol-panel">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-credit-card mr-2"></i>
            {{ $medioPago->nombre }}
        </h3>
    </div>

    <form action="{{ route('medios-pago.update', $medioPago) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">
            <div class="form-group">
                <label for="nombre">Nombre del medio de pago</label>
                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    class="form-control"
                    maxlength="20"
                    required
                    value="{{ old('nombre', $medioPago->nombre) }}"
                >
                <small class="marisol-ayuda">Máximo 20 caracteres. Debe ser único.</small>
            </div>

            <div class="form-group">
                <label for="instrucciones">Instrucciones para el cliente</label>
                <textarea
                    name="instrucciones"
                    id="instrucciones"
                    class="form-control"
                    rows="4"
                    maxlength="2000"
                    placeholder="Ejemplo: realiza la transferencia al número indicado y coloca el código de tu pedido."
                >{{ old('instrucciones', $medioPago->instrucciones) }}</textarea>
                <small class="marisol-ayuda">Se mostrarán al cliente cuando seleccione este medio.</small>
            </div>

            <div class="marisol-opcion">
                <label>
                    <input
                        type="checkbox"
                        name="requiere_comprobante"
                        value="1"
                        @checked(old('requiere_comprobante', $medioPago->requiere_comprobante))
                    >
                    Exigir comprobante
                </label>
                <div class="marisol-ayuda">El cliente deberá adjuntar el comprobante para registrar el pedido.</div>
            </div>

            <div class="marisol-opcion">
                <label>
                    <input
                        type="checkbox"
                        name="pago_al_recibir"
                        value="1"
                        @checked(old('pago_al_recibir', $medioPago->pago_al_recibir))
                    >
                    Pago al recibir o recoger
                </label>
                <div class="marisol-ayuda">El pago se registra cuando el personal recibe el dinero.</div>
            </div>

            <div class="mt-3">
                <strong>Estado:</strong>
                @if($medioPago->activo)
                    <span class="badge badge-success">Activo</span>
                @else
                    <span class="badge badge-secondary">Inactivo</span>
                @endif
            </div>
        </div>

        <div class="card-footer bg-white">
            <button type="submit" class="marisol-boton">
                <i class="fas fa-save mr-1"></i> Guardar configuración
            </button>
            <a href="{{ route('medios-pago.show', $medioPago) }}" class="btn btn-light ml-2">
                Cancelar
            </a>
        </div>
    </form>
</div>
@stop