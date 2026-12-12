
<div class="marisol-formulario">
    <div class="row">

        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="nombre">
                    Nombre de la categoría
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    class="form-control @error('nombre') is-invalid @enderror"
                    value="{{ old('nombre', $categoria->nombre) }}"
                    placeholder="Ej. Panes, Harinas, Lácteos..."
                    maxlength="100"
                    required
                    autofocus
                >

                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="col-md-6">
            <div class="form-group mb-4">
                <label for="tipo">
                    Tipo de categoría
                    <span class="text-danger">*</span>
                </label>

                <select
                    id="tipo"
                    name="tipo"
                    class="form-control @error('tipo') is-invalid @enderror"
                    required
                >
                    <option value="">Seleccionar tipo</option>

                    <option
                        value="producto"
                        @selected(old('tipo', $categoria->tipo) === 'producto')
                    >
                        Producto
                    </option>

                    <option
                        value="insumo"
                        @selected(old('tipo', $categoria->tipo) === 'insumo')
                    >
                        Insumo
                    </option>
                </select>

                @error('tipo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if($categoria->exists && (($categoria->productos_count ?? 0) > 0 || ($categoria->insumos_count ?? 0) > 0))
                    <small class="text-warning d-block mt-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Esta categoría tiene registros relacionados.
                        No podrás cambiar su tipo mientras existan.
                    </small>
                @else
                    <small class="text-muted d-block mt-2">
                        Selecciona si la categoría corresponde a productos o insumos.
                    </small>
                @endif
            </div>
        </div>

        <div class="col-12">
            <div class="form-group mb-0">
                <label for="descripcion">Descripción</label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="3"
                    maxlength="255"
                    class="form-control @error('descripcion') is-invalid @enderror"
                    placeholder="Escribe una descripción breve..."
                >{{ old('descripcion', $categoria->descripcion) }}</textarea>

                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Campo opcional. Máximo 255 caracteres.
                </small>
            </div>
        </div>

    </div>
</div>
