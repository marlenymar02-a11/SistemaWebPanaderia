
@php
    $actual = $producto ?? null;
    $esEdicion = $actual !== null;
@endphp

<div class="marisol-card {{ $esEdicion ? 'marisol-card-warning' : 'marisol-card-success' }}">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas {{ $esEdicion ? 'fa-edit' : 'fa-info-circle' }} mr-2"></i>
            {{ $esEdicion ? 'Información del producto' : 'Datos del nuevo producto' }}
        </h3>
    </div>

    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle mr-1"></i>
                Revisa los campos señalados antes de continuar.
            </div>
        @endif

        {{-- INFORMACIÓN GENERAL --}}
        <div class="mb-4">
            <h5 class="font-weight-bold mb-1">
                <i class="fas fa-info-circle mr-2 text-muted"></i>
                Información general
            </h5>
            <p class="text-muted small mb-3">
                Ingresa el nombre, la categoría y la unidad de medida del producto.
            </p>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nombre">
                        Nombre del producto <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="nombre"
                        id="nombre"
                        maxlength="150"
                        class="form-control @error('nombre') is-invalid @enderror"
                        value="{{ old('nombre', $actual?->nombre) }}"
                        placeholder="Ej. Pan normal"
                        required
                    >
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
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
                                    @selected(old('categoria_id', $actual?->categoria_id) == $c->id)
                                >
                                    {{ $c->nombre }}
                                </option>
                            @endforeach
                        </select>

                        <div class="input-group-append">
                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                data-bs-toggle="modal"
                                data-bs-target="#modalCategoria"
                                title="Crear categoría"
                            >
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>

                    @error('categoria_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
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
                                @selected(old('unidad_medida_id', $actual?->unidad_medida_id) == $u->id)
                            >
                                {{ $u->nombre }} ({{ $u->abreviatura }})
                            </option>
                        @endforeach
                    </select>

                    @error('unidad_medida_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="activo">
                        Estado del producto <span class="text-danger">*</span>
                    </label>

                    <select
                        name="activo"
                        id="activo"
                        class="form-control @error('activo') is-invalid @enderror"
                        required
                    >
                        <option value="1"
                            @selected((string) old('activo', $actual?->activo ?? 1) === '1')>
                            Activo
                        </option>
                        <option value="0"
                            @selected((string) old('activo', $actual?->activo ?? 1) === '0')>
                            Inactivo
                        </option>
                    </select>

                    @error('activo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <hr>

        {{-- PRESENTACIÓN Y PRECIOS --}}
        <div class="mb-4">
            <h5 class="font-weight-bold mb-1">
                <i class="fas fa-tags mr-2 text-muted"></i>
                Presentación y precios
            </h5>
            <p class="text-muted small mb-3">
                Define la cantidad de unidades por presentación y su precio de venta.
            </p>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="cantidad_presentacion">
                        Cantidad por presentación <span class="text-danger">*</span>
                    </label>

                    <input
                        type="number"
                        name="cantidad_presentacion"
                        id="cantidad_presentacion"
                        min="0.001"
                        step="0.001"
                        class="form-control @error('cantidad_presentacion') is-invalid @enderror"
                        value="{{ old('cantidad_presentacion', $actual?->cantidad_presentacion ?? 4) }}"
                        required
                    >

                    <small class="form-text text-muted">
                        Ejemplo: 4 panes por presentación.
                    </small>

                    @error('cantidad_presentacion')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="precio_presentacion">
                        Precio de presentación (S/) <span class="text-danger">*</span>
                    </label>

                    <input
                        type="number"
                        name="precio_presentacion"
                        id="precio_presentacion"
                        min="0"
                        step="0.01"
                        class="form-control @error('precio_presentacion') is-invalid @enderror"
                        value="{{ old('precio_presentacion', $actual?->precio_presentacion ?? '1.00') }}"
                        required
                    >

                    <small class="form-text text-muted">
                        Precio total de la presentación.
                    </small>

                    @error('precio_presentacion')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="modalidad_venta">
                        Modalidad de venta <span class="text-danger">*</span>
                    </label>

                    <select name="modalidad_venta"
                            id="modalidad_venta"
                            class="form-control @error('modalidad_venta') is-invalid @enderror"
                            required>
                        <option value="presentacion" @selected(old('modalidad_venta', $actual?->modalidad_venta ?? 'presentacion') === 'presentacion')>Por presentación</option>
                        <option value="unidad" @selected(old('modalidad_venta', $actual?->modalidad_venta ?? 'presentacion') === 'unidad')>Por unidad</option>
                        <option value="importe" @selected(old('modalidad_venta', $actual?->modalidad_venta ?? 'presentacion') === 'importe')>Por importe</option>
                        <option value="ambos" @selected(old('modalidad_venta', $actual?->modalidad_venta ?? 'presentacion') === 'ambos')>Presentación o importe</option>
                    </select>

                    <small class="form-text text-muted">
                        Decide cómo podrá comprar este producto el cliente.
                    </small>

                    @error('modalidad_venta')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="marisol-observaciones">
                <div class="marisol-detalle-icono">
                    <i class="fas fa-calculator"></i>
                </div>
                <div>
                    <small>Precio equivalente por unidad</small>
                    <strong class="h5 mb-0 d-block" id="precioUnitario">
                        S/ 0.2500
                    </strong>
                    <small>
                        Se calcula dividiendo el precio de presentación entre su cantidad.
                    </small>
                </div>
            </div>
        </div>

        <hr>

        {{-- DESCRIPCIÓN --}}
        <div class="mb-4">
            <h5 class="font-weight-bold mb-1">
                <i class="fas fa-align-left mr-2 text-muted"></i>
                Descripción adicional
            </h5>
            <p class="text-muted small mb-3">
                Agrega información complementaria del producto.
            </p>

            <div class="mb-2">
                <label for="descripcion">Descripción</label>

                <textarea
                    name="descripcion"
                    id="descripcion"
                    rows="3"
                    maxlength="500"
                    class="form-control @error('descripcion') is-invalid @enderror"
                    placeholder="Escribe una descripción del producto (opcional)"
                >{{ old('descripcion', $actual?->descripcion) }}</textarea>

                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <hr>

        {{-- IMAGEN --}}
        <div class="mb-2">
            <h5 class="font-weight-bold mb-1">
                <i class="fas fa-image mr-2 text-muted"></i>
                Imagen del producto
            </h5>
            <p class="text-muted small mb-3">
                Puedes subir una fotografía para identificar visualmente el producto.
                Este campo es opcional.
            </p>

            <div class="row align-items-center">
                <div class="col-md-5 mb-3">
                    <div
                        class="border rounded bg-light d-flex align-items-center justify-content-center p-2"
                        style="min-height:210px;"
                    >
                        <img
                            id="vistaPreviaImagen"
                            src="{{ $actual?->imagen ? asset($actual->imagen) : '' }}"
                            alt="Vista previa del producto"
                            class="img-fluid rounded {{ $actual?->imagen ? '' : 'd-none' }}"
                            style="max-height:200px; object-fit:contain;"
                        >

                        <div
                            id="sinImagen"
                            class="text-center text-muted {{ $actual?->imagen ? 'd-none' : '' }}"
                        >
                            <i class="fas fa-image fa-3x mb-2"></i>
                            <div>Sin imagen seleccionada</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-7 mb-3">
                    <label for="imagen">Seleccionar fotografía</label>

                    <input
                        type="file"
                        name="imagen"
                        id="imagen"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        class="form-control-file @error('imagen') is-invalid @enderror"
                    >

                    <small class="form-text text-muted">
                        Formatos permitidos: JPG, JPEG, PNG y WEBP. Máximo 2 MB.
                    </small>

                    @error('imagen')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    @if($actual?->imagen)
                        <small class="text-success d-block mt-2">
                            <i class="fas fa-check-circle mr-1"></i>
                            Este producto ya tiene una imagen registrada.
                        </small>
                        <small class="text-muted d-block">
                            Si no seleccionas otra fotografía, se conservará la actual.
                        </small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card-footer d-flex flex-wrap justify-content-end">
        <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary mr-2 mb-1">
            <i class="fas fa-times mr-1"></i>Cancelar
        </a>

        <button type="submit" class="btn btn-marisol-dorado mb-1">
            <i class="fas fa-save mr-1"></i>
            {{ $esEdicion ? 'Guardar cambios' : 'Registrar producto' }}
        </button>
    </div>
</div>

{{-- MODAL DE REGISTRO RÁPIDO DE CATEGORÍA --}}
<div class="modal fade"
     id="modalCategoria"
     data-url="{{ route('categorias.store') }}"
     data-token="{{ csrf_token() }}"
     tabindex="-1"
     aria-labelledby="tituloModalCategoria"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="tituloModalCategoria">
                    <i class="fas fa-folder-plus mr-2"></i>Nueva categoría
                </h5>

                <button type="button"
                        class="close"
                        data-bs-dismiss="modal"
                        aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p class="text-muted small">
                    Registra una categoría para seleccionarla automáticamente en el producto.
                </p>

                <div class="form-group mb-3">
                    <label for="nombreCategoriaRapida">
                        Nombre <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="nombreCategoriaRapida"
                        class="form-control"
                        maxlength="100"
                        placeholder="Nombre de la categoría"
                    >
                </div>

                <div class="form-group mb-3">
                    <label for="descripcionCategoriaRapida">Descripción</label>
                    <input
                        type="text"
                        id="descripcionCategoriaRapida"
                        class="form-control"
                        maxlength="255"
                        placeholder="Descripción opcional"
                    >
                </div>

                <div id="errorCategoria" class="text-danger small" role="alert"></div>
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                    Cancelar
                </button>

                <button type="button"
                        class="btn btn-marisol-dorado"
                        id="crearCategoriaRapida">
                    <i class="fas fa-plus mr-1"></i>Crear y seleccionar
                </button>
            </div>

        </div>
    </div>
</div>

@section('adminlte_js')
@parent

<script>
(function () {

    const modalCategoria = document.getElementById('modalCategoria');
    const urlCategoria = modalCategoria.dataset.url;
    const tokenCsrf = modalCategoria.dataset.token;

    const cantidad = document.getElementById('cantidad_presentacion');
    const precio = document.getElementById('precio_presentacion');
    const salida = document.getElementById('precioUnitario');

    function calcularPrecioUnitario() {
        const c = parseFloat(cantidad.value) || 0;
        const p = parseFloat(precio.value) || 0;
        const resultado = c > 0 ? p / c : 0;

        salida.textContent = 'S/ ' + resultado.toFixed(4);
    }

    cantidad.addEventListener('input', calcularPrecioUnitario);
    precio.addEventListener('input', calcularPrecioUnitario);
    calcularPrecioUnitario();

    const inputImagen = document.getElementById('imagen');
    const vistaPrevia = document.getElementById('vistaPreviaImagen');
    const sinImagen = document.getElementById('sinImagen');

    if (inputImagen && vistaPrevia && sinImagen) {
        inputImagen.addEventListener('change', function () {
            const archivo = this.files && this.files[0];

            if (!archivo) {
                return;
            }

            if (vistaPrevia.dataset.urlTemporal) {
                URL.revokeObjectURL(vistaPrevia.dataset.urlTemporal);
            }

            const urlTemporal = URL.createObjectURL(archivo);

            vistaPrevia.src = urlTemporal;
            vistaPrevia.dataset.urlTemporal = urlTemporal;
            vistaPrevia.style.display = 'block';
            sinImagen.style.display = 'none';
        });
    }

    const botonCrear = document.getElementById('crearCategoriaRapida');

    if (botonCrear) {
        botonCrear.addEventListener('click', async function () {
            const nombre = document.getElementById('nombreCategoriaRapida');
            const descripcion = document.getElementById('descripcionCategoriaRapida');
            const error = document.getElementById('errorCategoria');

            error.textContent = '';

            if (!nombre.value.trim()) {
                error.textContent = 'Escribe el nombre de la categoría.';
                nombre.focus();
                return;
            }

            const datos = new FormData();
            datos.append('tipo', 'producto');
            datos.append('nombre', nombre.value.trim());
            datos.append('descripcion', descripcion.value.trim());

            botonCrear.disabled = true;

            try {
                const respuesta = await fetch(urlCategoria, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': tokenCsrf,
                        'Accept': 'application/json'
                    },
                    body: datos
                });

                const resultado = await respuesta.json();

                if (!respuesta.ok) {
                    throw new Error(
                        resultado.message ||
                        Object.values(resultado.errors || {}).flat().join(' ') ||
                        'No se pudo registrar la categoría.'
                    );
                }

                if (!resultado.id || !resultado.nombre) {
                    throw new Error('La respuesta del servidor no contiene los datos de la categoría.');
                }

                const opcion = new Option(resultado.nombre, resultado.id, true, true);
                document.getElementById('categoria_id').add(opcion);

                const modal = document.getElementById('modalCategoria');

                if (window.bootstrap && bootstrap.Modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).hide();
                } else if (window.jQuery) {
                    $('#modalCategoria').modal('hide');
                }

                nombre.value = '';
                descripcion.value = '';
                error.textContent = '';

            } catch (e) {
                error.textContent = e.message;
            } finally {
                botonCrear.disabled = false;
            }
        });
    }
})();
</script>
@stop
