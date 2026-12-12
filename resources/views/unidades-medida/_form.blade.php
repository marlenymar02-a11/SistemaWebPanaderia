@php
    $unidadActual = $unidad ?? null;

    $estadoActual = old(
        'activo',
        $unidadActual ? ($unidadActual->activo ? '1' : '0') : '1'
    );

    $tipoActual = old('tipo', $unidadActual?->tipo ?? 'peso');

    $baseActual = old(
        'unidad_base_id',
        $unidadActual?->unidad_base_id ?? ''
    );

    $factorActual = old(
        'factor_conversion',
        $unidadActual?->factor_conversion ?? '1'
    );
@endphp

<div class="marisol-formulario">

    <div class="row">
        <div class="col-md-5 mb-3">
            <label for="nombre" class="form-label">
                Nombre de la unidad <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-balance-scale"></i>
                </span>

                <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    maxlength="100"
                    class="form-control @error('nombre') is-invalid @enderror"
                    value="{{ old('nombre', $unidadActual?->nombre ?? '') }}"
                    placeholder="Ej. Kilogramo, gramo, litro..."
                    required
                >
            </div>

            @error('nombre')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3 mb-3">
            <label for="abreviatura" class="form-label">
                Abreviatura <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-font"></i>
                </span>

                <input
                    type="text"
                    name="abreviatura"
                    id="abreviatura"
                    maxlength="15"
                    class="form-control @error('abreviatura') is-invalid @enderror"
                    value="{{ old('abreviatura', $unidadActual?->abreviatura ?? '') }}"
                    placeholder="Ej. kg, g, L..."
                    required
                >
            </div>

            @error('abreviatura')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-4 mb-3">
            <label for="tipo" class="form-label">
                Tipo de unidad <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-layer-group"></i>
                </span>

                <select
                    name="tipo"
                    id="tipo"
                    class="form-control @error('tipo') is-invalid @enderror"
                    required
                >
                    <option value="peso" @selected($tipoActual === 'peso')>
                        Peso
                    </option>
                    <option value="volumen" @selected($tipoActual === 'volumen')>
                        Volumen
                    </option>
                    <option value="longitud" @selected($tipoActual === 'longitud')>
                        Longitud
                    </option>
                    <option value="unidad" @selected($tipoActual === 'unidad')>
                        Unidad
                    </option>
                </select>
            </div>

            @error('tipo')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="unidad_base_id" class="form-label">
                Unidad base
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-link"></i>
                </span>

                <select
                    name="unidad_base_id"
                    id="unidad_base_id"
                    class="form-control @error('unidad_base_id') is-invalid @enderror"
                >
                    <option value="">Es una unidad base</option>

                    @foreach($unidadesBase as $unidadBase)
                        <option
                            value="{{ $unidadBase->id }}"
                            @selected((string) $baseActual === (string) $unidadBase->id)
                        >
                            {{ $unidadBase->nombre }}
                            ({{ $unidadBase->abreviatura }})
                            - {{ ucfirst($unidadBase->tipo) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <small class="form-text text-muted">
                Selecciona una unidad base si esta unidad se convierte a otra.
            </small>

            @error('unidad_base_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="factor_conversion" class="form-label">
                Factor de conversión <span class="text-danger">*</span>
            </label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-calculator"></i>
                </span>

                <input
                    type="number"
                    name="factor_conversion"
                    id="factor_conversion"
                    min="0.000001"
                    step="0.000001"
                    class="form-control @error('factor_conversion') is-invalid @enderror"
                    value="{{ $factorActual }}"
                    required
                >
            </div>

            <small class="form-text text-muted">
                Para una unidad base, el factor de conversión es 1.
            </small>

            @error('factor_conversion')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label for="activo" class="form-label">
            Estado <span class="text-danger">*</span>
        </label>

        <div class="input-group">
            <span class="input-group-text">
                <i class="fas fa-toggle-on"></i>
            </span>

            <select
                name="activo"
                id="activo"
                class="form-control @error('activo') is-invalid @enderror"
                required
            >
                <option value="1" @selected((string) $estadoActual === '1')>
                    Activo
                </option>
                <option value="0" @selected((string) $estadoActual === '0')>
                    Inactivo
                </option>
            </select>
        </div>

        @error('activo')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="alert alert-light border small mb-4">
        <i class="fas fa-info-circle mr-1"></i>
        Las unidades derivadas utilizan una unidad base y un factor de conversión.
        Las unidades base no pueden eliminarse mientras tengan unidades derivadas.
    </div>

    <div class="d-flex flex-wrap justify-content-end border-top pt-3">
        <a
            href="{{ route('unidades-medida.index') }}"
            class="btn btn-secondary mr-2 mb-2"
        >
            <i class="fas fa-arrow-left mr-1"></i>
            Cancelar
        </a>

        @if(($textoBoton ?? '') === 'Actualizar unidad')
            <button type="submit" class="btn btn-warning mb-2">
                <i class="fas fa-save mr-1"></i>
                Actualizar unidad
            </button>
        @else
            <button type="submit" class="btn btn-success mb-2">
                <i class="fas fa-save mr-1"></i>
                Guardar unidad
            </button>
        @endif
    </div>

</div>