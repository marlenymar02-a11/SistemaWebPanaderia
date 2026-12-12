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
            <div class="config-card">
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
                        Puedes habilitar cada día, establecer un horario específico
                        o seleccionar atención durante todo el día.
                    </div>

                    @foreach($diasSemana as $dia => $nombreDia)
                        @php
                            $diaConfigurado = data_get($configuracion, $campo . '.' . $dia, []);
                            $activo = old($campo . '.' . $dia . '.activo', $diaConfigurado['activo'] ?? false);
                            $todoElDia = old($campo . '.' . $dia . '.todo_el_dia', $diaConfigurado['todo_el_dia'] ?? false);
                            $horaInicio = old($campo . '.' . $dia . '.hora_inicio', $diaConfigurado['hora_inicio'] ?? '');
                            $horaFin = old($campo . '.' . $dia . '.hora_fin', $diaConfigurado['hora_fin'] ?? '');
                        @endphp

                        <div class="border rounded p-3 mb-3" style="border-color:#eee5da !important;">
                            <div class="row align-items-center">
                                <div class="col-lg-3 mb-2 mb-lg-0">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox"
                                            class="custom-control-input"
                                            id="{{ $campo }}_{{ $dia }}_activo"
                                            name="{{ $campo }}[{{ $dia }}][activo]"
                                            value="1"
                                            @checked($activo)>
                                        <label class="custom-control-label font-weight-bold"
                                            for="{{ $campo }}_{{ $dia }}_activo">
                                            {{ $nombreDia }}
                                        </label>
                                    </div>
                                </div>

                                <div class="col-lg-3 mb-2 mb-lg-0">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox"
                                            class="custom-control-input"
                                            id="{{ $campo }}_{{ $dia }}_todo"
                                            name="{{ $campo }}[{{ $dia }}][todo_el_dia]"
                                            value="1"
                                            @checked($todoElDia)>
                                        <label class="custom-control-label"
                                            for="{{ $campo }}_{{ $dia }}_todo">
                                            Todo el día
                                        </label>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-6">
                                    <label class="small mb-1">Desde</label>
                                    <input type="time"
                                        class="form-control"
                                        name="{{ $campo }}[{{ $dia }}][hora_inicio]"
                                        value="{{ $horaInicio }}">
                                </div>

                                <div class="col-lg-3 col-6">
                                    <label class="small mb-1">Hasta</label>
                                    <input type="time"
                                        class="form-control"
                                        name="{{ $campo }}[{{ $dia }}][hora_fin]"
                                        value="{{ $horaFin }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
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