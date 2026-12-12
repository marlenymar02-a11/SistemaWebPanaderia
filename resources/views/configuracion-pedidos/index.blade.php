@extends('adminlte::page')

@section('title', 'Configuración de pedidos')

@section('content_header')
    <div class="marisol-header">
        <div>
            <h1>Configuración de pedidos</h1>
            <p>Administra la recepción de pedidos y las opciones de entrega.</p>
        </div>
        <i class="fas fa-sliders-h"></i>
    </div>
@stop

@section('content')
<style>
    .marisol-config {
        --cafe: #38291f;
        --dorado: #c49a61;
        --crema: #fbf8f3;
        --texto: #66584d;
    }

    .marisol-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        color: var(--cafe);
    }

    .marisol-header h1 {
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .marisol-header p {
        color: #85766a;
        margin: 0;
    }

    .marisol-header > i {
        font-size: 30px;
        color: var(--dorado);
        margin-right: 12px;
    }

    .marisol-config .config-card {
        background: #fff;
        border: 1px solid #eee5da;
        border-radius: 13px;
        margin-bottom: 20px;
        box-shadow: 0 3px 14px rgba(56,41,31,.045);
        overflow: hidden;
    }

    .marisol-config .config-card-header {
        padding: 19px 22px;
        border-bottom: 1px solid #f0e9e0;
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .marisol-config .config-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--crema);
        color: var(--dorado);
        font-size: 18px;
    }

    .marisol-config .config-card-header h5 {
        color: var(--cafe);
        font-weight: 700;
        margin: 0 0 3px;
    }

    .marisol-config .config-card-header small {
        color: #897b70;
    }

    .marisol-config .config-card-body {
        padding: 22px;
    }

    .marisol-config .config-switch {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 15px 17px;
        background: var(--crema);
        border: 1px solid #f0e8dd;
        border-radius: 10px;
    }

    .marisol-config .config-switch strong {
        display: block;
        color: var(--cafe);
        font-size: 14px;
    }

    .marisol-config .config-switch small {
        display: block;
        color: #897b70;
        margin-top: 4px;
    }

    .marisol-config .custom-control-input:checked ~ .custom-control-label::before {
        background-color: var(--dorado);
        border-color: var(--dorado);
    }

    .marisol-config .custom-control-label::before {
        border-color: #cbbba9;
    }

    .marisol-config label.form-label {
        color: var(--cafe);
        font-weight: 600;
    }

    .marisol-config .form-control {
        border: 1px solid #e6ddd2;
        border-radius: 8px;
        height: 43px;
    }

    .marisol-config .form-control:focus {
        border-color: var(--dorado);
        box-shadow: 0 0 0 2px rgba(196,154,97,.13);
    }

    .marisol-config .input-group-text {
        background: var(--crema);
        border-color: #e6ddd2;
        color: var(--cafe);
        border-radius: 8px 0 0 8px;
    }

    .marisol-config .btn-guardar {
        background: var(--cafe);
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .marisol-config .btn-guardar:hover {
        background: #514033;
        color: #fff;
    }

    .marisol-config .info-nota {
        background: #fbf8f3;
        border-left: 3px solid var(--dorado);
        border-radius: 5px;
        padding: 13px 15px;
        color: #75675b;
        font-size: 13px;
    }

    .marisol-config .gratis {
        color: #55785c;
        font-weight: 700;
    }
</style>

<div class="marisol-config">

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Revisa los siguientes datos:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.configuracion-pedidos.update') }}">
        @csrf
        @method('PUT')

        <div class="config-card">
            <div class="config-card-header">
                <div class="config-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div>
                    <h5>Recepción de pedidos</h5>
                    <small>Control general de nuevos pedidos de clientes</small>
                </div>
            </div>

            <div class="config-card-body">
                <div class="config-switch">
                    <div>
                        <strong>Permitir nuevos pedidos</strong>
                        <small>Si se desactiva, los clientes podrán seguir viendo el catálogo, pero no finalizar compras.</small>
                    </div>

                    <div class="custom-control custom-switch">
                        <input type="checkbox"
                            class="custom-control-input"
                            id="pedidos_activos"
                            name="pedidos_activos"
                            value="1"
                            {{ old('pedidos_activos', $configuracion->pedidos_activos ?? true) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="pedidos_activos"></label>
                    </div>
                </div>
            </div>
        </div>

        <div class="config-card">
            <div class="config-card-header">
                <div class="config-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <div>
                    <h5>Servicio de Delivery</h5>
                    <small>Entrega a domicilio dentro de la zona urbana de Yauri</small>
                </div>
            </div>

            <div class="config-card-body">
                <div class="config-switch mb-4">
                    <div>
                        <strong>Habilitar Delivery</strong>
                        <small>Permite que el cliente seleccione entrega a domicilio al realizar su pedido.</small>
                    </div>

                    <div class="custom-control custom-switch">
                        <input type="checkbox"
                            class="custom-control-input"
                            id="delivery_activo"
                            name="delivery_activo"
                            value="1"
                            {{ old('delivery_activo', $configuracion->delivery_activo ?? true) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="delivery_activo"></label>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="costo_delivery">Tarifa de Delivery</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">S/</span>
                            </div>
                            <input type="number"
                                step="0.01"
                                min="0"
                                max="1000"
                                class="form-control"
                                id="costo_delivery"
                                name="costo_delivery"
                                value="{{ old('costo_delivery', $configuracion->costo_delivery ?? 3.00) }}"
                                required>
                        </div>
                        <small class="text-muted">Importe adicional por entrega a domicilio.</small>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Recojo en panadería</label>
                        <div class="form-control d-flex align-items-center"
                            style="background:#fbf8f3;">
                            <span class="gratis">
                                <i class="fas fa-check-circle mr-1"></i>
                                Gratuito — S/ 0.00
                            </span>
                        </div>
                        <small class="text-muted">El cliente recoge su pedido en el establecimiento.</small>
                    </div>
                </div>

                <div class="info-nota mt-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    El servicio de Delivery está destinado únicamente a la zona urbana de Yauri, distrito de Espinar, Cusco.
                </div>
            </div>
        </div>


        @php
    $diasSemana = [
        'lunes' => 'Lunes',
        'martes' => 'Martes',
        'miercoles' => 'Miércoles',
        'jueves' => 'Jueves',
        'viernes' => 'Viernes',
        'sabado' => 'Sábado',
        'domingo' => 'Domingo',
    ];

    $seccionesHorario = [
        'horario_recepcion' => [
            'titulo' => 'Recepción de pedidos por internet',
            'descripcion' => 'Días y horas en que los clientes pueden registrar nuevos pedidos.',
            'icono' => 'fa-globe',
        ],
        'horario_recojo' => [
            'titulo' => 'Horario de recojo en panadería',
            'descripcion' => 'Horarios disponibles para que los clientes recojan sus pedidos.',
            'icono' => 'fa-store',
        ],
        'horario_delivery' => [
            'titulo' => 'Horario de entrega por delivery',
            'descripcion' => 'Días y horas disponibles para realizar entregas a domicilio.',
            'icono' => 'fa-motorcycle',
        ],
    ];
@endphp

@foreach($seccionesHorario as $campo => $seccion)
    <div class="config-card" data-horario-panel data-campo="{{ $campo }}">
        <div class="config-card-header">
            <div class="config-icon">
                <i class="fas {{ $seccion['icono'] }}"></i>
            </div>
            <div>
                <h5>{{ $seccion['titulo'] }}</h5>
                <small>{{ $seccion['descripcion'] }}</small>
            </div>
        </div>

        <div class="config-card-body">
            <div class="info-nota mb-3">
                Organiza los días en grupos. Cada grupo puede tener un horario diferente.
            </div>

            <div class="js-grupos-horario"></div>

            <button type="button"
                class="btn btn-outline-secondary btn-sm js-agregar-grupo mt-2">
                <i class="fas fa-plus mr-1"></i>
                Agregar otro horario
            </button>

            <small class="d-block text-muted mt-3">
                Los días que no pertenezcan a ningún grupo permanecerán deshabilitados.
                Un día solamente puede pertenecer a un grupo.
            </small>

            {{-- Campos originales que recibe el controlador --}}
            <div class="d-none">
                @foreach($diasSemana as $dia => $nombreDia)
                    @php
                        $diaConfigurado = data_get($configuracion, $campo . '.' . $dia, []);
                        $activo = old($campo . '.' . $dia . '.activo', $diaConfigurado['activo'] ?? false);
                        $todoElDia = old($campo . '.' . $dia . '.todo_el_dia', $diaConfigurado['todo_el_dia'] ?? false);
                        $horaInicio = old($campo . '.' . $dia . '.hora_inicio', $diaConfigurado['hora_inicio'] ?? '');
                        $horaFin = old($campo . '.' . $dia . '.hora_fin', $diaConfigurado['hora_fin'] ?? '');
                    @endphp

                    <input type="hidden"
                        class="js-valor-activo"
                        data-dia="{{ $dia }}"
                        name="{{ $campo }}[{{ $dia }}][activo]"
                        value="{{ $activo ? '1' : '0' }}">

                    <input type="hidden"
                        class="js-valor-todo"
                        data-dia="{{ $dia }}"
                        name="{{ $campo }}[{{ $dia }}][todo_el_dia]"
                        value="{{ $todoElDia ? '1' : '0' }}">

                    <input type="hidden"
                        class="js-valor-inicio"
                        data-dia="{{ $dia }}"
                        name="{{ $campo }}[{{ $dia }}][hora_inicio]"
                        value="{{ $horaInicio }}">

                    <input type="hidden"
                        class="js-valor-fin"
                        data-dia="{{ $dia }}"
                        name="{{ $campo }}[{{ $dia }}][hora_fin]"
                        value="{{ $horaFin }}">
                @endforeach
            </div>
        </div>
    </div>
@endforeach
<div class="config-card">
            <div class="config-card-header">
                <div class="config-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <div>
                    <h5>Política de adelantos</h5>
                    <small>Establece las condiciones de pago anticipado de los pedidos</small>
                </div>
            </div>

            <div class="config-card-body">
                <div class="info-nota mb-4">
                    <i class="fas fa-info-circle mr-1"></i>
                    Los pedidos que requieran adelanto deberán abonar el porcentaje
                    establecido. El saldo restante se pagará al recoger o recibir
                    el pedido.
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="limite_sin_adelanto">
                            Importe máximo sin adelanto (recojo)
                        </label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">S/</span>
                            </div>
                            <input type="number"
                                step="0.01"
                                min="0"
                                max="100000"
                                class="form-control"
                                id="limite_sin_adelanto"
                                name="limite_sin_adelanto"
                                value="{{ old('limite_sin_adelanto', $configuracion->limite_sin_adelanto ?? 20.00) }}"
                                required>
                        </div>
                        <small class="text-muted">
                            Los pedidos de recojo que no superen este importe
                            no necesitarán adelanto.
                        </small>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="porcentaje_adelanto">
                            Porcentaje de adelanto
                        </label>
                        <div class="input-group">
                            <input type="number"
                                step="1"
                                min="1"
                                max="100"
                                class="form-control"
                                id="porcentaje_adelanto"
                                name="porcentaje_adelanto"
                                value="{{ old('porcentaje_adelanto', $configuracion->porcentaje_adelanto ?? 50) }}"
                                required>
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <small class="text-muted">
                            Porcentaje que se solicitará para los pedidos
                            que requieran adelanto.
                        </small>
                    </div>
                </div>

                <div class="info-nota mt-2">
                    <i class="fas fa-check-circle mr-1"></i>
                    <strong>Reglas actuales:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Recojo hasta S/ 20.00: sin adelanto.</li>
                        <li>Recojo superior a S/ 20.00: adelanto del 50 %.</li>
                        <li>Delivery: adelanto del 50 %.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="config-card">
            <div class="config-card-header">
                <div class="config-icon">
                    <i class="fas fa-wallet"></i>
                </div>
                <div>
                    <h5>Medios de pago</h5>
                    <small>Administración independiente de las formas de pago</small>
                </div>
            </div>

            <div class="config-card-body">
                <div class="info-nota">
                    <i class="fas fa-info-circle mr-1"></i>
                    Los medios de pago disponibles se administran desde el módulo
                    <strong>Medios de pago</strong>. Allí puedes agregar nuevos medios,
                    activarlos o desactivarlos. Los pedidos pueden requerir un adelanto según su modalidad de entrega e importe. El saldo restante se abonará al momento de recibir o recoger el pedido.
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btn btn-guardar">
                <i class="fas fa-save mr-2"></i>
                Guardar configuración
            </button>
        </div>
    </form>
</div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const diasSemana = [
        { value: 'lunes', label: 'Lunes' },
        { value: 'martes', label: 'Martes' },
        { value: 'miercoles', label: 'Miércoles' },
        { value: 'jueves', label: 'Jueves' },
        { value: 'viernes', label: 'Viernes' },
        { value: 'sabado', label: 'Sábado' },
        { value: 'domingo', label: 'Domingo' }
    ];

    document.querySelectorAll('[data-horario-panel]').forEach(function (panel) {

        const contenedor = panel.querySelector('.js-grupos-horario');
        const botonAgregar = panel.querySelector('.js-agregar-grupo');

        const propietarios = {};
        const grupos = new Map();

        let siguienteId = 1;

        function campo(clase, dia) {
            return panel.querySelector(
                '.' + clase + '[data-dia="' + dia + '"]'
            );
        }

        function obtenerValores(dia) {
            return {
                activo: campo('js-valor-activo', dia).value,
                todo: campo('js-valor-todo', dia).value,
                inicio: campo('js-valor-inicio', dia).value || '',
                fin: campo('js-valor-fin', dia).value || ''
            };
        }

        function guardarValores(dia, activo, todo, inicio, fin) {
            campo('js-valor-activo', dia).value = activo ? '1' : '0';
            campo('js-valor-todo', dia).value = activo && todo ? '1' : '0';
            campo('js-valor-inicio', dia).value =
                activo && !todo ? inicio : '';
            campo('js-valor-fin', dia).value =
                activo && !todo ? fin : '';
        }

        function actualizarDisponibilidad() {
            grupos.forEach(function (grupo, id) {
                grupo.querySelectorAll('.js-dia-grupo').forEach(function (check) {
                    const propietario = propietarios[check.value];

                    check.disabled = !!propietario && propietario !== id;
                });
            });
        }

        function crearGrupo(diasIniciales, valoresIniciales) {

            const id = siguienteId++;

            const tarjeta = document.createElement('div');
            tarjeta.className = 'border rounded p-3 mb-3 js-grupo-horario';
            tarjeta.style.background = '#faf8f5';
            tarjeta.style.borderColor = '#eee5da';

            const titulo = document.createElement('div');
            titulo.className = 'd-flex justify-content-between align-items-center mb-3';

            const encabezado = document.createElement('strong');
            encabezado.textContent = 'Grupo de horario ' + id;

            const quitar = document.createElement('button');
            quitar.type = 'button';
            quitar.className = 'btn btn-sm btn-outline-danger js-quitar-grupo';
            quitar.innerHTML = '<i class="fas fa-trash mr-1"></i> Quitar';

            titulo.appendChild(encabezado);
            titulo.appendChild(quitar);
            tarjeta.appendChild(titulo);

            const etiquetaDias = document.createElement('label');
            etiquetaDias.className = 'font-weight-bold d-block';
            etiquetaDias.textContent = 'Selecciona los días de este grupo';
            tarjeta.appendChild(etiquetaDias);

            const listaDias = document.createElement('div');
            listaDias.className = 'd-flex flex-wrap mb-3';
            listaDias.style.gap = '10px';

            diasSemana.forEach(function (dia) {

                const label = document.createElement('label');
                label.className = 'border rounded px-3 py-2 mb-0';
                label.style.cursor = 'pointer';

                const check = document.createElement('input');
                check.type = 'checkbox';
                check.className = 'js-dia-grupo mr-1';
                check.value = dia.value;
                check.checked = diasIniciales.includes(dia.value);

                label.appendChild(check);
                label.appendChild(document.createTextNode(dia.label));

                listaDias.appendChild(label);
            });

            tarjeta.appendChild(listaDias);

            const todoLabel = document.createElement('label');
            todoLabel.className = 'd-block mb-3';

            const todo = document.createElement('input');
            todo.type = 'checkbox';
            todo.className = 'js-todo-grupo mr-1';
            todo.checked = valoresIniciales ? valoresIniciales.todo === '1' : false;

            todoLabel.appendChild(todo);
            todoLabel.appendChild(
                document.createTextNode('Disponible todo el día')
            );

            tarjeta.appendChild(todoLabel);

            const fila = document.createElement('div');
            fila.className = 'row js-franja-grupo';

            const columnaInicio = document.createElement('div');
            columnaInicio.className = 'col-md-6 mb-2';

            const labelInicio = document.createElement('label');
            labelInicio.textContent = 'Hora de inicio';

            const inicio = document.createElement('input');
            inicio.type = 'time';
            inicio.className = 'form-control js-inicio-grupo';
            inicio.value = valoresIniciales ? valoresIniciales.inicio : '';

            columnaInicio.appendChild(labelInicio);
            columnaInicio.appendChild(inicio);

            const columnaFin = document.createElement('div');
            columnaFin.className = 'col-md-6 mb-2';

            const labelFin = document.createElement('label');
            labelFin.textContent = 'Hora de fin';

            const fin = document.createElement('input');
            fin.type = 'time';
            fin.className = 'form-control js-fin-grupo';
            fin.value = valoresIniciales ? valoresIniciales.fin : '';

            columnaFin.appendChild(labelFin);
            columnaFin.appendChild(fin);

            fila.appendChild(columnaInicio);
            fila.appendChild(columnaFin);
            tarjeta.appendChild(fila);

            const aplicar = document.createElement('button');
            aplicar.type = 'button';
            aplicar.className = 'btn btn-outline-secondary btn-sm mt-2 js-aplicar-grupo';
            aplicar.innerHTML = '<i class="fas fa-check mr-1"></i> Aplicar horario a este grupo';

            tarjeta.appendChild(aplicar);

            const ayuda = document.createElement('small');
            ayuda.className = 'd-block text-muted mt-2';
            ayuda.textContent = 'Aplica el horario solamente a los días seleccionados.';
            tarjeta.appendChild(ayuda);

            contenedor.appendChild(tarjeta);
            grupos.set(id, tarjeta);

            tarjeta.dataset.aplicados = JSON.stringify(diasIniciales);

            if (diasIniciales.length > 0) {
                diasIniciales.forEach(function (dia) {
                    propietarios[dia] = id;
                });
            }

            function actualizarFranja() {
                fila.style.display = todo.checked ? 'none' : '';
            }

            todo.addEventListener('change', actualizarFranja);
            actualizarFranja();

            aplicar.addEventListener('click', async function () {

                const seleccionados = Array.from(
                    tarjeta.querySelectorAll('.js-dia-grupo:checked')
                ).filter(function (check) {
                    return !check.disabled;
                });

                if (seleccionados.length === 0) {
                    await Swal.fire({
                        icon: 'warning',
                        title: 'Selecciona los días',
                        text: 'Debes seleccionar al menos un día para este grupo.',
                        confirmButtonColor: '#8B5E3C'
                    });
                    return;
                }

                if (!todo.checked) {

                    if (!inicio.value || !fin.value) {
                        await Swal.fire({
                            icon: 'warning',
                            title: 'Horario incompleto',
                            text: 'Indica la hora de inicio y la hora de fin.',
                            confirmButtonColor: '#8B5E3C'
                        });
                        return;
                    }

                    if (fin.value <= inicio.value) {
                        await Swal.fire({
                            icon: 'error',
                            title: 'Revisa las horas',
                            text: 'La hora de fin debe ser posterior a la hora de inicio.',
                            confirmButtonColor: '#8B5E3C'
                        });
                        return;
                    }
                }

                const nombres = seleccionados.map(function (check) {
                    return check.closest('label').textContent.trim();
                });

                const resultado = await Swal.fire({
                    title: '¿Aplicar este horario?',
                    html: '<p>Se aplicará a:</p><strong>' +
                        nombres.join(', ') +
                        '</strong><p class="mt-2 mb-0">' +
                        (todo.checked
                            ? 'Disponible todo el día.'
                            : 'De ' + inicio.value + ' a ' + fin.value + '.') +
                        '</p>',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, aplicar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#8B5E3C',
                    reverseButtons: true
                });

                if (!resultado.isConfirmed) {
                    return;
                }

                const diasNuevos = seleccionados.map(function (check) {
                    return check.value;
                });

                const diasAnteriores = JSON.parse(
                    tarjeta.dataset.aplicados || '[]'
                );

                diasAnteriores.forEach(function (dia) {
                    if (!diasNuevos.includes(dia) && propietarios[dia] === id) {
                        delete propietarios[dia];
                        guardarValores(dia, false, false, '', '');
                    }
                });

                diasNuevos.forEach(function (dia) {
                    propietarios[dia] = id;

                    guardarValores(
                        dia,
                        true,
                        todo.checked,
                        inicio.value,
                        fin.value
                    );
                });

                tarjeta.dataset.aplicados = JSON.stringify(diasNuevos);

                actualizarDisponibilidad();

                await Swal.fire({
                    icon: 'success',
                    title: 'Horario aplicado',
                    text: 'Recuerda guardar la configuración general.',
                    confirmButtonColor: '#8B5E3C'
                });
            });

            quitar.addEventListener('click', async function () {

                const resultado = await Swal.fire({
                    icon: 'warning',
                    title: '¿Quitar este grupo?',
                    text: 'Los días de este grupo quedarán deshabilitados.',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, quitar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#dc3545'
                });

                if (!resultado.isConfirmed) {
                    return;
                }

                const aplicados = JSON.parse(
                    tarjeta.dataset.aplicados || '[]'
                );

                aplicados.forEach(function (dia) {
                    if (propietarios[dia] === id) {
                        delete propietarios[dia];
                        guardarValores(dia, false, false, '', '');
                    }
                });

                grupos.delete(id);
                tarjeta.remove();

                actualizarDisponibilidad();
            });

            tarjeta.querySelectorAll('.js-dia-grupo').forEach(function (check) {
                check.addEventListener('change', actualizarDisponibilidad);
            });

            actualizarDisponibilidad();
        }

        // Recuperar los horarios guardados y agrupar los días
        // que tienen exactamente la misma configuración.

        const agrupados = new Map();

        diasSemana.forEach(function (dia) {

            const valores = obtenerValores(dia.value);

            if (valores.activo !== '1') {
                return;
            }

            const clave = JSON.stringify([
                valores.todo,
                valores.inicio,
                valores.fin
            ]);

            if (!agrupados.has(clave)) {
                agrupados.set(clave, {
                    dias: [],
                    valores: valores
                });
            }

            agrupados.get(clave).dias.push(dia.value);
        });

        agrupados.forEach(function (grupo) {
            crearGrupo(grupo.dias, grupo.valores);
        });

        botonAgregar.addEventListener('click', function () {
            crearGrupo([], null);
        });

        // Si todavía no hay horarios configurados,
        // mostrar un primer grupo vacío.
        if (grupos.size === 0) {
            crearGrupo([], null);
        }

    });

});
</script>
@endsection