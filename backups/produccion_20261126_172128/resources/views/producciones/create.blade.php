@extends('adminlte::page')

@section('title', 'Registrar producción')

@section('content_header')
    <h1 class="font-weight-bold">Registrar producción</h1>
@stop

@section('content')
    <form action="{{ route('producciones.store') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label>Receta *</label>

                    <select name="receta_id" id="receta_id" class="form-control" required>
                        <option value="">Seleccionar receta</option>

                        @foreach($recetas as $receta)
                            <option value="{{ $receta->id }}"
                                data-producto="{{ $receta->producto->nombre }}"
                                data-rendimiento="{{ $receta->rendimiento }}"
                                data-unidad="{{ $receta->producto->unidadMedida->abreviatura ?? 'unid.' }}"
                                @selected(old('receta_id') == $receta->id)>
                                {{ $receta->nombre }} — {{ $receta->producto->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="informacionReceta" class="alert alert-light border d-none">
                    <strong>Producto:</strong> <span id="productoReceta"></span>
                    <br>
                    <strong>Rendimiento de la receta:</strong>
                    <span id="rendimientoReceta"></span>
                </div>

                <div class="form-group">
                    <label>Cantidad que se desea producir *</label>

                    <input type="number"
                           name="cantidad_producir"
                           id="cantidad_producir"
                           class="form-control"
                           min="0.0001"
                           step="0.0001"
                           value="{{ old('cantidad_producir') }}"
                           required>

                    <small class="text-muted">
                        La cantidad se expresa en la unidad de medida del producto.
                    </small>
                </div>

                <div class="form-group">
                    <label>Observaciones</label>
                    <textarea name="observaciones"
                              class="form-control"
                              rows="3"
                              maxlength="1000">{{ old('observaciones') }}</textarea>
                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    El registro será guardado como pendiente. Los stocks no cambiarán
                    hasta que la producción sea finalizada.
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('producciones.index') }}" class="btn btn-secondary mr-2">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Registrar producción
                </button>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
    const selector = document.getElementById('receta_id');
    const informacion = document.getElementById('informacionReceta');

    function mostrarReceta() {
        const opcion = selector.options[selector.selectedIndex];

        if (!opcion || !opcion.value) {
            informacion.classList.add('d-none');
            return;
        }

        document.getElementById('productoReceta').textContent =
            opcion.dataset.producto;

        document.getElementById('rendimientoReceta').textContent =
            `${opcion.dataset.rendimiento} ${opcion.dataset.unidad}`;

        informacion.classList.remove('d-none');
    }

    selector.addEventListener('change', mostrarReceta);
    mostrarReceta();
</script>
@stop