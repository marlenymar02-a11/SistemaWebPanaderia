@extends('adminlte::page')

@section('title', 'Configuración de Yape')

@section('content_header')
    <h1>
        <i class="fas fa-qrcode text-primary mr-2"></i>
        Configuración de Yape
    </h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title">Datos de pago de la panadería</h3>
    </div>

    <form method="POST"
          action="{{ route('admin.configuracion-yape.update') }}"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="alert alert-info">
                Los datos que registres aquí aparecerán en el checkout
                de tus clientes cuando Yape esté activado.
            </div>

            <div class="form-group">
                <label for="numero_yape">Número de Yape</label>
                <input
                    type="text"
                    name="numero_yape"
                    id="numero_yape"
                    class="form-control @error('numero_yape') is-invalid @enderror"
                    value="{{ old('numero_yape', $configuracion->numero_yape) }}"
                    maxlength="30"
                    placeholder="Ingresa el número oficial de Yape">

                @error('numero_yape')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr>

            <div class="form-group">
                <label>Código QR de Yape</label>

                @if($configuracion->qr_path)
                    <div class="mb-3">
                        <img
                            src="{{ asset($configuracion->qr_path) }}"
                            alt="Código QR de Yape"
                            style="max-width: 240px; max-height: 240px; object-fit: contain;"
                            class="img-thumbnail d-block">

                        <div class="custom-control custom-checkbox mt-2">
                            <input
                                type="checkbox"
                                class="custom-control-input"
                                id="quitar_qr"
                                name="quitar_qr"
                                value="1">

                            <label class="custom-control-label" for="quitar_qr">
                                Quitar el código QR actual
                            </label>
                        </div>
                    </div>
                @else
                    <p class="text-muted">Todavía no hay un código QR registrado.</p>
                @endif

                <input
                    type="file"
                    name="qr"
                    id="qr"
                    class="form-control-file @error('qr') is-invalid @enderror"
                    accept=".jpg,.jpeg,.png,.webp">

                <small class="form-text text-muted">
                    Formatos JPG, PNG o WEBP. Tamaño máximo: 5 MB.
                    Si subes otro QR, reemplazará al anterior.
                </small>

                @error('qr')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <hr>

            <div class="custom-control custom-switch">
                <input
                    type="checkbox"
                    class="custom-control-input"
                    id="activo"
                    name="activo"
                    value="1"
                    {{ old('activo', $configuracion->activo) ? 'checked' : '' }}>

                <label class="custom-control-label font-weight-bold" for="activo">
                    Activar pagos mediante Yape
                </label>
            </div>

            @error('activo')
                <div class="text-danger mt-2">{{ $message }}</div>
            @enderror

            <p class="text-muted mt-2 mb-0">
                Si está desactivado, los clientes no podrán seleccionar Yape.
            </p>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i>
                Guardar configuración
            </button>
        </div>
    </form>
</div>

@stop