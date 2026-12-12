@php
    $editando = isset($receta);

    $detallesIniciales = old(
        'insumos',
        $editando
            ? $receta->detalles->map(fn ($detalle) => [
                'insumo_id' => $detalle->insumo_id,
                'cantidad' => $detalle->cantidad,
            ])->toArray()
            : [['insumo_id' => '', 'cantidad' => '']]
    );
@endphp

<div class="card marisol-card {{ $editando ? 'marisol-card-warning' : 'marisol-card-success' }}">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas {{ $editando ? 'fa-edit' : 'fa-file-circle-plus' }} mr-2"></i>
            {{ $editando ? 'Información de la receta' : 'Datos de la nueva receta' }}
        </h3>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <div class="font-weight-bold mb-2">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    Revisa la información ingresada
                </div>
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. DATOS GENERALES --}}
        <div class="mb-4">

            <div class="d-flex align-items-center mb-3">
                <span class="mr-2 text-warning">
                    <i class="fas fa-info-circle fa-lg"></i>
                </span>
                <div>
                    <h5 class="font-weight-bold mb-0">Datos generales</h5>
                    <small class="text-muted">
                        Identifica la receta y el producto que se elaborará.
                    </small>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="nombre">Nombre de la receta <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            class="form-control @error('nombre') is-invalid @enderror"
                            maxlength="150"
                            value="{{ old('nombre', $receta->nombre ?? '') }}"
                            placeholder="Ej. Pan francés"
                            required
                        >
                        @error('nombre')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label for="producto_id">Producto elaborado <span class="text-danger">*</span></label>
                        <select
                            id="producto_id"
                            name="producto_id"
                            class="form-control @error('producto_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Seleccionar producto</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    @selected(old('producto_id', $receta->producto_id ?? '') == $producto->id)>
                                    {{ $producto->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('producto_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-md-0">
                        <label for="rendimiento">Rendimiento de la receta <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            id="rendimiento"
                            name="rendimiento"
                            class="form-control @error('rendimiento') is-invalid @enderror"
                            min="0.0001"
                            step="0.0001"
                            value="{{ old('rendimiento', isset($receta) ? rtrim(rtrim(number_format((float) $receta->rendimiento, 4, '.', ''), '0'), '.') : '') }}"
                            placeholder="Ej. 100"
                            required
                        >
                        <small class="form-text text-muted">
                            Cantidad de producto obtenida con todos los ingredientes indicados.
                        </small>
                        @error('rendimiento')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group mb-0">
                        <label for="descripcion">Descripción</label>
                        <textarea
                            id="descripcion"
                            name="descripcion"
                            class="form-control @error('descripcion') is-invalid @enderror"
                            rows="3"
                            placeholder="Describe brevemente esta receta...">{{ old('descripcion', $receta->descripcion ?? '') }}</textarea>
                        @error('descripcion')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        <hr>

        {{-- 2. PREPARACION --}}
        <div class="mb-4">

            <div class="d-flex align-items-center mb-3">
                <span class="mr-2 text-warning">
                    <i class="fas fa-clipboard-list fa-lg"></i>
                </span>
                <div>
                    <h5 class="font-weight-bold mb-0">Preparación</h5>
                    <small class="text-muted">
                        Registra las instrucciones de elaboración en orden.
                    </small>
                </div>
            </div>

            <div class="form-group mb-0">
                <label for="preparacion">Pasos de elaboración</label>
                <textarea
                    id="preparacion"
                    name="preparacion"
                    class="form-control @error('preparacion') is-invalid @enderror"
                    rows="6"
                    maxlength="20000"
                    placeholder="1. Preparar los ingredientes&#10;2. Realizar el mezclado&#10;3. Continuar con el proceso de elaboración...">{{ old('preparacion', $receta->preparacion ?? '') }}</textarea>
                <small class="form-text text-muted">
                    Puedes escribir cada paso en una línea diferente.
                </small>
                @error('preparacion')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <hr>

        {{-- 3. INGREDIENTES --}}
        <div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                <div class="d-flex align-items-center mb-2 mb-md-0">
                    <span class="mr-2 text-warning">
                        <i class="fas fa-list-ul fa-lg"></i>
                    </span>
                    <div>
                        <h5 class="font-weight-bold mb-0">Ingredientes e insumos</h5>
                        <small class="text-muted">
                            Indica cada insumo y la cantidad necesaria para el rendimiento establecido.
                        </small>
                    </div>
                </div>

                <button type="button" class="btn btn-success btn-sm" id="agregarInsumo">
                    <i class="fas fa-plus mr-1"></i>
                    Agregar ingrediente
                </button>
            </div>

            @error('insumos')
                <div class="alert alert-danger py-2">{{ $message }}</div>
            @enderror

            <div class="rounded border p-3" style="background:#fcfbf9;">

                <div class="row text-muted small font-weight-bold mb-2 d-none d-md-flex">
                    <div class="col-md-7">INSUMO</div>
                    <div class="col-md-3">CANTIDAD</div>
                    <div class="col-md-2 text-center">ACCIÓN</div>
                </div>

                <div
                    id="listaInsumos"
                    data-siguiente="{{ max(array_keys($detallesIniciales)) + 1 }}"
                >
                    @foreach($detallesIniciales as $i => $detalle)
                        <div class="row ingrediente align-items-end mb-3">

                            <div class="col-md-7">
                                <label class="small font-weight-bold">Insumo <span class="text-danger">*</span></label>
                                <select
                                    name="insumos[{{ $i }}][insumo_id]"
                                    class="form-control"
                                    required
                                >
                                    <option value="">Seleccionar insumo</option>
                                    @foreach($insumos as $insumo)
                                        <option value="{{ $insumo->id }}"
                                            @selected(($detalle['insumo_id'] ?? '') == $insumo->id)>
                                            {{ $insumo->nombre }}
                                            ({{ $insumo->unidadMedida->abreviatura ?? 'sin unidad' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="small font-weight-bold">Cantidad <span class="text-danger">*</span></label>
                                <input
                                    type="number"
                                    name="insumos[{{ $i }}][cantidad]"
                                    class="form-control"
                                    min="0.0001"
                                    step="0.0001"
                                    value="{{ $detalle['cantidad'] ?? '' }}"
                                    placeholder="0.0000"
                                    required
                                >
                            </div>

                            <div class="col-md-2">
                                <label class="small font-weight-bold d-md-block d-none">&nbsp;</label>
                                <button
                                    type="button"
                                    class="btn btn-outline-danger btn-block quitarInsumo"
                                    title="Quitar ingrediente"
                                >
                                    <i class="fas fa-trash-alt"></i>
                                    <span class="d-md-none ml-1">Quitar</span>
                                </button>
                            </div>

                        </div>
                    @endforeach
                </div>

            </div>

            <small class="form-text text-muted mt-2">
                <i class="fas fa-lightbulb text-warning mr-1"></i>
                Registra las cantidades correspondientes a una receta completa, según su rendimiento.
            </small>

        </div>

    </div>

    <div class="card-footer d-flex justify-content-between align-items-center flex-wrap">

        <small class="text-muted mb-2 mb-md-0">
            <span class="text-danger">*</span> Campos obligatorios
        </small>

        <div>
            <a href="{{ route('recetas.index') }}" class="btn btn-secondary mr-2">
                <i class="fas fa-times mr-1"></i>
                Cancelar
            </a>

            <button type="submit" class="btn {{ $editando ? 'btn-warning' : 'btn-success' }}">
                <i class="fas fa-save mr-1"></i>
                {{ $editando ? 'Guardar cambios' : 'Registrar receta' }}
            </button>
        </div>

    </div>

</div>

<template id="plantillaInsumo">
    <div class="row ingrediente align-items-end mb-3">

        <div class="col-md-7">
            <label class="small font-weight-bold">Insumo <span class="text-danger">*</span></label>
            <select class="form-control campoInsumo" required>
                <option value="">Seleccionar insumo</option>
                @foreach($insumos as $insumo)
                    <option value="{{ $insumo->id }}">
                        {{ $insumo->nombre }}
                        ({{ $insumo->unidadMedida->abreviatura ?? 'sin unidad' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="small font-weight-bold">Cantidad <span class="text-danger">*</span></label>
            <input
                type="number"
                class="form-control campoCantidad"
                min="0.0001"
                step="0.0001"
                placeholder="0.0000"
                required
            >
        </div>

        <div class="col-md-2">
            <label class="small font-weight-bold d-md-block d-none">&nbsp;</label>
            <button type="button" class="btn btn-outline-danger btn-block quitarInsumo">
                <i class="fas fa-trash-alt"></i>
                <span class="d-md-none ml-1">Quitar</span>
            </button>
        </div>

    </div>
</template>

@section('js')
<script>
    let siguienteInsumo = Number(
        document.getElementById('listaInsumos').dataset.siguiente
    );

    document.getElementById('agregarInsumo').addEventListener('click', function () {
        const plantilla = document.getElementById('plantillaInsumo');
        const fila = plantilla.content.cloneNode(true);
        const elemento = fila.querySelector('.ingrediente');

        elemento.querySelector('.campoInsumo')
            .name = `insumos[${siguienteInsumo}][insumo_id]`;

        elemento.querySelector('.campoCantidad')
            .name = `insumos[${siguienteInsumo}][cantidad]`;

        document.getElementById('listaInsumos').appendChild(fila);
        siguienteInsumo++;
    });

    document.getElementById('listaInsumos').addEventListener('click', function (event) {
        const boton = event.target.closest('.quitarInsumo');

        if (!boton) return;

        const filas = document.querySelectorAll('#listaInsumos .ingrediente');

        if (filas.length <= 1) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Ingrediente obligatorio',
                    text: 'La receta debe tener al menos un ingrediente.',
                    icon: 'warning',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#6B3E2E'
                });
            } else {
                window.alert('La receta debe tener al menos un ingrediente.');
            }

            return;
        }

        boton.closest('.ingrediente').remove();
    });
</script>
@stop