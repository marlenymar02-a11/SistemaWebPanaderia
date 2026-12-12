
@php
    $actual = $insumo ?? null;
    $esEdicion = $actual !== null;
@endphp

<form method="POST" action="{{ $rutaFormulario }}" class="marisol-formulario">
    @csrf

    @if($metodoFormulario === 'PUT')
        @method('PUT')
    @endif

    <div class="card marisol-card {{ $esEdicion ? 'marisol-card-warning' : 'marisol-card-success' }}">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle mr-2"></i>
                Información del insumo
            </h3>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        Revisa los siguientes campos:
                    </strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">

                <div class="col-md-6 form-group">
                    <label for="nombre">
                        Nombre del insumo <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        class="form-control @error('nombre') is-invalid @enderror"
                        maxlength="150"
                        value="{{ old('nombre', $actual?->nombre) }}"
                        placeholder="Ej. Harina de trigo"
                        required
                    >
                    @error('nombre')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 form-group">
                    <label for="categoria_id">
                        Categoría <span class="text-danger">*</span>
                    </label>

                    <div class="input-group">
                        <select
                            name="categoria_id"
                            id="categoria_id"
                            class="form-control @error('categoria_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Seleccionar categoría</option>

                            @foreach($categorias as $c)
                                <option
                                    value="{{ $c->id }}"
                                    @selected((string) old('categoria_id', $actual?->categoria_id) === (string) $c->id)
                                >
                                    {{ $c->nombre }}
                                </option>
                            @endforeach
                        </select>

                        <div class="input-group-append">
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                data-toggle="modal"
                                data-target="#modalCategoria"
                                title="Crear categoría"
                            >
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    @error('categoria_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 form-group">
                    <label for="unidad_medida_id">
                        Unidad de medida <span class="text-danger">*</span>
                    </label>

                    <select
                        name="unidad_medida_id"
                        id="unidad_medida_id"
                        class="form-control @error('unidad_medida_id') is-invalid @enderror"
                        required
                    >
                        <option value="">Seleccionar unidad</option>

                        @foreach($unidades as $u)
                            <option
                                value="{{ $u->id }}"
                                @selected((string) old('unidad_medida_id', $actual?->unidad_medida_id) === (string) $u->id)
                            >
                                {{ $u->nombre }} ({{ $u->abreviatura }})
                            </option>
                        @endforeach
                    </select>

                    @error('unidad_medida_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 form-group">
                    <label>Costo unitario</label>
                    <div class="form-control bg-light text-muted">
                        <i class="fas fa-calculator mr-1"></i>
                        Se calculará automáticamente mediante las compras.
                    </div>
                    <small class="form-text text-muted">
                        No necesitas ingresar este dato al registrar el insumo.
                    </small>
                </div>

                <div class="col-12 form-group">
                    <label for="descripcion">Descripción</label>

                    <textarea
                        name="descripcion"
                        id="descripcion"
                        class="form-control @error('descripcion') is-invalid @enderror"
                        rows="3"
                        maxlength="500"
                        placeholder="Descripción u observaciones del insumo..."
                    >{{ old('descripcion', $actual?->descripcion) }}</textarea>

                    @error('descripcion')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 form-group">
    <label>Control de inventario</label>
    <div class="custom-control custom-switch">
        <input type="hidden" name="controla_stock" value="0">
        <input
            type="checkbox"
            class="custom-control-input"
            id="controla_stock"
            name="controla_stock"
            value="1"
            @checked((string) old('controla_stock', $actual?->controla_stock ?? 1) === '1')
        >
        <label class="custom-control-label" for="controla_stock">
            Controlar existencias
        </label>
    </div>
    <small class="form-text text-muted">
        Desactívalo para insumos de suministro continuo, como el agua.
    </small>
    @error('controla_stock')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>
<div class="col-md-4 form-group mb-0">
                    <label for="activo">Estado</label>

                    <select name="activo" id="activo" class="form-control">
                        <option value="1" @selected((string) old('activo', $actual?->activo ?? 1) === '1')>
                            Activo
                        </option>
                        <option value="0" @selected((string) old('activo', $actual?->activo ?? 1) === '0')>
                            Inactivo
                        </option>
                    </select>
                </div>

            </div>
        </div>

        <div class="card-footer d-flex flex-wrap justify-content-end">
            <a href="{{ route('insumos.index') }}" class="btn btn-secondary mr-2 mb-1">
                <i class="fas fa-arrow-left mr-1"></i>
                Cancelar
            </a>

            <button type="submit" class="btn btn-marisol-dorado mb-1">
                <i class="fas fa-save mr-1"></i>
                {{ $esEdicion ? 'Guardar cambios' : 'Registrar insumo' }}
            </button>
        </div>
    </div>
</form>

{{-- MODAL PARA CREAR CATEGORÍA --}}
<div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog" aria-labelledby="tituloModalCategoria" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formCategoriaRapida" class="modal-content">
            @csrf

            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalCategoria">
                    <i class="fas fa-folder-plus mr-2 text-warning"></i>
                    Crear categoría de insumo
                </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="tipo" value="insumo">

                <div class="form-group">
                    <label for="nombreCategoria">
                        Nombre <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="nombreCategoria"
                        name="nombre"
                        class="form-control"
                        maxlength="100"
                        required
                        placeholder="Ej. Harinas"
                    >
                </div>

                <div class="form-group mb-0">
                    <label for="descripcionCategoria">Descripción</label>
                    <input
                        type="text"
                        id="descripcionCategoria"
                        name="descripcion"
                        class="form-control"
                        maxlength="255"
                        placeholder="Descripción de la categoría"
                    >
                </div>

                <div id="errorCategoria" class="text-danger small mt-2"></div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    Cancelar
                </button>

                <button type="submit" class="btn btn-marisol-dorado">
                    <i class="fas fa-plus mr-1"></i>
                    Crear y seleccionar
                </button>
            </div>
        </form>
    </div>
</div>

@section('adminlte_js')
    @parent

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const formulario = document.getElementById('formCategoriaRapida');

            if (!formulario) return;

            formulario.addEventListener('submit', async function (e) {
                e.preventDefault();

                const boton = formulario.querySelector('button[type="submit"]');
                const error = document.getElementById('errorCategoria');
                const textoOriginal = boton.innerHTML;

                boton.disabled = true;
                boton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Creando...';
                error.textContent = '';

                try {
                    const respuesta = await fetch(
                        @json(route('categorias.store')),
                        {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': @json(csrf_token()),
                                'Accept': 'application/json'
                            },
                            body: new FormData(formulario)
                        }
                    );

                    const datos = await respuesta.json();

                    if (!respuesta.ok) {
                        const mensajes = Object.values(datos.errors || {}).flat();
                        throw new Error(
                            mensajes.join(' ') ||
                            datos.message ||
                            'No se pudo crear la categoría.'
                        );
                    }

                    const opcion = new Option(datos.nombre, datos.id, true, true);
                    document.getElementById('categoria_id').add(opcion);

                    $('#modalCategoria').modal('hide');
                    formulario.reset();
                    error.textContent = '';

                } catch (excepcion) {
                    error.textContent = excepcion.message;
                } finally {
                    boton.disabled = false;
                    boton.innerHTML = textoOriginal;
                }
            });
        });
    </script>
@stop
