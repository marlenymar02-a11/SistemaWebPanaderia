
@php
    $proveedorActual = $proveedor ?? null;

    $estadoActual = old(
        'activo',
        $proveedorActual ? ($proveedorActual->activo ? '1' : '0') : '1'
    );
@endphp

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.5.2/build/css/intlTelInput.min.css">
<link rel="stylesheet" href="{{ asset('css/telefono-internacional.css') }}">

<div class="marisol-formulario">

    <div class="row">
        <div class="col-md-3 mb-3">
            <label for="tipo_documento" class="form-label">
                Tipo de documento <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-id-card"></i>
                </span>

                <select name="tipo_documento"
                        id="tipo_documento"
                        class="form-select @error('tipo_documento') is-invalid @enderror"
                        required>
                    @foreach(['RUC', 'DNI', 'OTRO'] as $tipo)
                        <option value="{{ $tipo }}"
                            @selected(old('tipo_documento', $proveedorActual?->tipo_documento ?? 'RUC') === $tipo)>
                            {{ $tipo }}
                        </option>
                    @endforeach
                </select>
            </div>

            @error('tipo_documento')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-5 mb-3">
            <label for="numero_documento" class="form-label">
                Número de documento <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-hashtag"></i>
                </span>

                <input type="text"
                       name="numero_documento"
                       id="numero_documento"
                       maxlength="20"
                       class="form-control @error('numero_documento') is-invalid @enderror"
                       value="{{ old('numero_documento', $proveedorActual?->numero_documento ?? '') }}"
                       placeholder="Ingresa el número de documento"
                       required>
            </div>

            @error('numero_documento')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="activo" class="form-label">
                Estado <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-toggle-on"></i>
                </span>

                <select name="activo" id="activo" class="form-select">
                    <option value="1" @selected((string) $estadoActual === '1')>
                        Activo
                    </option>
                    <option value="0" @selected((string) $estadoActual === '0')>
                        Inactivo
                    </option>
                </select>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="razon_social" class="form-label">
            Razón social <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-building"></i>
            </span>

            <input type="text"
                   name="razon_social"
                   id="razon_social"
                   maxlength="150"
                   class="form-control @error('razon_social') is-invalid @enderror"
                   value="{{ old('razon_social', $proveedorActual?->razon_social ?? '') }}"
                   placeholder="Nombre o razón social del proveedor"
                   required>
        </div>

        @error('razon_social')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nombre_comercial" class="form-label">
            Nombre comercial
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-store"></i>
            </span>

            <input type="text"
                   name="nombre_comercial"
                   id="nombre_comercial"
                   maxlength="150"
                   class="form-control @error('nombre_comercial') is-invalid @enderror"
                   value="{{ old('nombre_comercial', $proveedorActual?->nombre_comercial ?? '') }}"
                   placeholder="Nombre comercial (opcional)">
        </div>

        @error('nombre_comercial')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="contacto" class="form-label">
                Persona de contacto
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-user"></i>
                </span>

                <input type="text"
                       name="contacto"
                       id="contacto"
                       maxlength="120"
                       class="form-control @error('contacto') is-invalid @enderror"
                       value="{{ old('contacto', $proveedorActual?->contacto ?? '') }}"
                       placeholder="Nombre de la persona de contacto">
            </div>

            @error('contacto')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3 mb-3">
            <label for="celular" class="form-label">Celular</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-mobile-alt"></i>
                </span>

                <input type="text"
                       name="celular"
                       id="celular"
                       data-telefono-internacional
                       maxlength="25"
                       class="form-control @error('celular') is-invalid @enderror"
                       value="{{ old('celular', $proveedorActual?->celular ?? '') }}"
                       placeholder="Celular">
            </div>

            @error('celular')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3 mb-3">
            <label for="telefono" class="form-label">Teléfono</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-phone"></i>
                </span>

                <input type="text"
                       name="telefono"
                       id="telefono"
                       data-telefono-internacional
                       maxlength="25"
                       class="form-control @error('telefono') is-invalid @enderror"
                       value="{{ old('telefono', $proveedorActual?->telefono ?? '') }}"
                       placeholder="Teléfono">
            </div>

            @error('telefono')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-envelope"></i>
            </span>

            <input type="email"
                   name="email"
                   id="email"
                   maxlength="150"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $proveedorActual?->email ?? '') }}"
                   placeholder="correo@ejemplo.com">
        </div>

        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="direccion" class="form-label">Dirección</label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-map-marker-alt"></i>
            </span>

            <input type="text"
                   name="direccion"
                   id="direccion"
                   maxlength="255"
                   class="form-control @error('direccion') is-invalid @enderror"
                   value="{{ old('direccion', $proveedorActual?->direccion ?? '') }}"
                   placeholder="Dirección del proveedor">
        </div>

        @error('direccion')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="observaciones" class="form-label">Observaciones</label>

        <textarea name="observaciones"
                  id="observaciones"
                  rows="3"
                  class="form-control @error('observaciones') is-invalid @enderror"
                  placeholder="Información adicional del proveedor...">{{ old('observaciones', $proveedorActual?->observaciones ?? '') }}</textarea>

        @error('observaciones')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex flex-wrap justify-content-end gap-2 border-top pt-3">
        <a href="{{ route('proveedores.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Cancelar
        </a>

        @if(($textoBoton ?? '') === 'Actualizar proveedor')
            <button type="submit" class="btn btn-marisol-dorado">
                <i class="fas fa-save mr-1"></i>
                Actualizar proveedor
            </button>
        @else
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save mr-1"></i>
                Guardar proveedor
            </button>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.5.2/build/js/intlTelInput.min.js"></script>
<script src="{{ asset('js/telefono-internacional.js') }}"></script>
