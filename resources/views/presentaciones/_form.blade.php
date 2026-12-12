
@if($errors->any())
    <div class="alert alert-danger">
        <strong>Revisa los datos ingresados.</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form
    method="POST"
    action="{{ isset($presentacion) ? route('presentaciones.update', [$insumo, $presentacion]) : route('presentaciones.store', $insumo) }}"
    data-tipo-base="{{ $insumo->unidadMedida?->tipo }}"
    data-raiz-base="{{ $insumo->unidadMedida ? ($insumo->unidadMedida->unidad_base_id ?: $insumo->unidadMedida->id) : '' }}"
>
    @csrf
    @if(isset($presentacion))
        @method('PUT')
    @endif

    <div class="card marisol-card">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">Datos de la presentación</h3>
        </div>

        <div class="card-body">
            <div class="alert alert-light border">
                <strong>Insumo:</strong> {{ $insumo->nombre }}.
                <strong>Unidad base:</strong> {{ $insumo->unidadMedida?->nombre ?? 'No definida' }}
                ({{ $insumo->unidadMedida?->abreviatura ?? '—' }}).
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="nombre">Nombre de presentación <span class="text-danger">*</span></label>
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        class="form-control"
                        maxlength="100"
                        required
                        value="{{ old('nombre', $presentacion->nombre ?? '') }}"
                        placeholder="Ej. Caja de 20 unidades"
                    >
                </div>

                <div class="form-group col-md-6">
                    <label for="tipo_contenido">Tipo de presentación <span class="text-danger">*</span></label>
                    <select name="tipo_contenido" id="tipo_contenido" class="form-control" required>
                        <option value="medida" @selected(old('tipo_contenido', $presentacion->tipo_contenido ?? 'medida') === 'medida')>
                            Contenido por medida
                        </option>

                        @if(($insumo->unidadMedida?->tipo ?? '') === 'unidad')
                            <option value="unidades" @selected(old('tipo_contenido', $presentacion->tipo_contenido ?? '') === 'unidades')>
                                Unidades individuales
                            </option>
                        @else
                            <option value="compuesta" @selected(old('tipo_contenido', $presentacion->tipo_contenido ?? '') === 'compuesta')>
                                Compuesta (unidades × contenido por unidad)
                            </option>
                        @endif
                    </select>
                </div>
            </div>

            {{-- CANTIDAD Y UNIDAD DE CONTENIDO --}}
            <div id="campos-medida" class="form-row">
                <div class="form-group col-md-4">
                    <label for="cantidad_contenido">Cantidad de contenido</label>
                    <input
                        type="number"
                        min="0.0001"
                        step="0.0001"
                        name="cantidad_contenido"
                        id="cantidad_contenido"
                        class="form-control"
                        value="{{ old('cantidad_contenido', $presentacion->cantidad_contenido ?? '') }}"
                    >
                </div>

                <div class="form-group col-md-4">
                    <label for="unidad_medida_id">Unidad de contenido</label>
                    <select name="unidad_medida_id" id="unidad_medida_id" class="form-control">
                        <option value="">Selecciona unidad</option>
                        @foreach($unidades as $unidad)
                            <option
                                value="{{ $unidad->id }}"
                                data-tipo="{{ $unidad->tipo }}"
                                data-raiz="{{ $unidad->unidad_base_id ?: $unidad->id }}"
                                @selected(old('unidad_medida_id', $presentacion->unidad_medida_id ?? '') == $unidad->id)
                            >
                                {{ $unidad->nombre }} ({{ $unidad->abreviatura }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Debe ser compatible con la unidad base del insumo.</small>
                </div>
            </div>

            {{-- UNIDADES POR PRESENTACIÓN --}}
            <div id="campos-unidades" class="form-row">
                <div class="form-group col-md-6">
                    <label for="unidades_por_presentacion">Unidades por presentación</label>
                    <input
                        type="number"
                        min="0.0001"
                        step="0.0001"
                        name="unidades_por_presentacion"
                        id="unidades_por_presentacion"
                        class="form-control"
                        value="{{ old('unidades_por_presentacion', $presentacion->unidades_por_presentacion ?? '') }}"
                    >
                    <small class="text-muted">Indica cuántas unidades contiene cada presentación.</small>
                </div>
            </div>

            <div id="ayuda-compuesta" class="alert alert-info">
                <strong>Presentación compuesta:</strong>
                indica cuántas unidades contiene el paquete y cuánto contenido tiene cada unidad.
                Por ejemplo: 20 unidades × 0.55 kg.
            </div>

            @if(isset($presentacion))
                <div class="alert alert-light border mb-0">
                    Estado actual:
                    <strong>{{ $presentacion->activo ? 'Activa' : 'Inactiva' }}</strong>.
                    Puedes cambiarlo desde el listado.
                </div>
            @endif
        </div>

        <div class="card-footer d-flex justify-content-end">
            <a href="{{ route('presentaciones.index', $insumo) }}" class="btn btn-secondary mr-2">
                Cancelar
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Guardar presentación
            </button>
        </div>
    </div>
</form>

@push('js')
<script>
(function () {
    'use strict';

    const formulario = document.querySelector('form[data-tipo-base]');
    if (!formulario) return;

    const tipoBase = formulario.dataset.tipoBase;
    const raizBase = formulario.dataset.raizBase;

    const tipoContenido = document.getElementById('tipo_contenido');
    const camposMedida = document.getElementById('campos-medida');
    const camposUnidades = document.getElementById('campos-unidades');
    const ayudaCompuesta = document.getElementById('ayuda-compuesta');

    const cantidad = document.getElementById('cantidad_contenido');
    const unidad = document.getElementById('unidad_medida_id');
    const unidades = document.getElementById('unidades_por_presentacion');

    function configurar(campo, requerido, habilitado) {
        campo.required = requerido;
        campo.disabled = !habilitado;
    }

    function actualizarCampos() {
        const tipo = tipoContenido.value;

        camposMedida.style.display = 'none';
        camposUnidades.style.display = 'none';
        ayudaCompuesta.style.display = 'none';

        configurar(cantidad, false, false);
        configurar(unidad, false, false);
        configurar(unidades, false, false);

        if (tipo === 'medida') {
            camposMedida.style.display = '';
            configurar(cantidad, true, true);
            configurar(unidad, true, true);
        }

        if (tipo === 'unidades') {
            camposUnidades.style.display = '';
            configurar(unidades, true, true);
        }

        if (tipo === 'compuesta') {
            camposMedida.style.display = '';
            camposUnidades.style.display = '';
            ayudaCompuesta.style.display = '';

            configurar(cantidad, true, true);
            configurar(unidad, true, true);
            configurar(unidades, true, true);
        }
    }

    Array.from(unidad.options).forEach(function (opcion) {
        if (!opcion.value) return;

        const compatible =
            opcion.dataset.tipo === tipoBase &&
            String(opcion.dataset.raiz) === String(raizBase);

        opcion.disabled = !compatible;
    });

    tipoContenido.addEventListener('change', actualizarCampos);
    actualizarCampos();
})();
</script>
@endpush
