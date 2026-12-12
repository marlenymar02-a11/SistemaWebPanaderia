<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finalizar pedido | Panadería Marisol</title>

    <style>
        * { box-sizing: border-box; }

        :root {
            --cafe: #38291f;
            --cafe-medio: #765039;
            --dorado: #c49a61;
            --texto: #49382d;
            --suave: #8b796b;
            --borde: #eee4d8;
            --fondo: #faf7f1;
        }

        body {
            margin: 0;
            padding: 32px 18px;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--texto);
            background:
                linear-gradient(rgba(250,247,241,.94),rgba(250,247,241,.96)),
                url('/images/fondo-login.jpg') center/cover fixed;
        }

        .pagina { max-width: 1080px; margin: auto; }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 34px;
        }

        .marca {
            font-family: Georgia, serif;
            font-size: 23px;
            font-weight: 700;
            color: var(--cafe);
            letter-spacing: .2px;
        }

        a {
            color: var(--cafe-medio);
            text-decoration: none;
            font-weight: 650;
        }

        a:hover { color: var(--dorado); }

        h1 {
            margin: 0 0 7px;
            color: var(--cafe);
            font-family: Georgia, serif;
            font-size: 31px;
        }

        .subtitulo {
            color: var(--suave);
            margin: 0 0 26px;
            font-size: 14px;
        }

        .columnas {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(290px, .85fr);
            gap: 22px;
            align-items: start;
        }

        .panel {
            background: rgba(255,254,250,.97);
            border: 1px solid var(--borde);
            border-radius: 17px;
            padding: 25px;
            box-shadow: 0 8px 28px rgba(56,41,31,.055);
        }

        h2 {
            margin: 0 0 18px;
            color: var(--cafe);
            font-family: Georgia, serif;
            font-size: 19px;
        }

        .seccion { margin-top: 25px; }
        .seccion:first-child { margin-top: 0; }

        .separador {
            height: 1px;
            border: 0;
            background: var(--borde);
            margin: 23px 0;
        }

        label {
            display: block;
            margin: 14px 0 7px;
            color: #5d493b;
            font-size: 13px;
            font-weight: 700;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #e7ddd1;
            border-radius: 9px;
            background: #fff;
            color: var(--texto);
            font-family: inherit;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--dorado);
            box-shadow: 0 0 0 3px rgba(196,154,97,.13);
        }

        input[readonly] {
            background: #f8f4ed;
            color: #755c48;
            font-weight: 600;
        }

        textarea { min-height: 78px; resize: vertical; }

        .ayuda {
            margin: 7px 0 0;
            color: var(--suave);
            font-size: 12px;
            line-height: 1.55;
        }

        .error {
            margin-top: 6px;
            color: #a44739;
            font-size: 12px;
        }

        .opcion {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 9px 0;
            padding: 13px 15px;
            border: 1px solid var(--borde);
            border-radius: 11px;
            background: #fffefa;
            cursor: pointer;
            transition: .2s;
        }

        .opcion:has(input:checked) {
            border-color: var(--dorado);
            background: #fcf7ee;
            box-shadow: 0 0 0 2px rgba(196,154,97,.09);
        }

        .opcion input {
            width: 16px;
            height: 16px;
            margin: 0;
            accent-color: var(--cafe-medio);
            flex-shrink: 0;
        }

        .opcion label {
            margin: 0;
            cursor: pointer;
            font-size: 13px;
            color: var(--cafe);
        }

        .alerta {
            padding: 12px 14px;
            border: 1px solid #efe0c8;
            border-radius: 10px;
            background: #fcf6eb;
            color: #76583e;
            font-size: 12px;
            line-height: 1.55;
            margin: 12px 0;
        }

        .yape-detalle {
            padding: 15px;
            margin-top: 13px;
            border: 1px solid var(--borde);
            border-radius: 12px;
            background: #fffefa;
        }

        .yape-numero {
            margin: 12px 0;
            color: var(--cafe);
            font-size: 15px;
        }

        .qr {
            display: flex;
            justify-content: center;
            margin: 16px 0;
        }

        .qr img {
            max-width: 210px;
            max-height: 210px;
            object-fit: contain;
            padding: 8px;
            border: 1px solid var(--borde);
            border-radius: 12px;
            background: white;
        }

        .resumen { position: sticky; top: 20px; }

        .producto {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            padding: 12px 0;
            border-bottom: 1px solid #f0e9df;
            font-size: 13px;
        }

        .producto-nombre { line-height: 1.5; }
        .producto-precio { white-space: nowrap; font-weight: 700; }

        .resumen-fila {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            color: var(--suave);
            font-size: 13px;
        }

        .resumen-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 8px;
            padding: 17px 0 4px;
            border-top: 1px solid var(--borde);
            color: var(--cafe);
            font-weight: 750;
            font-size: 15px;
        }

        .importe {
            color: var(--cafe-medio);
            font-size: 25px;
            font-weight: 800;
            white-space: nowrap;
        }

        .boton {
            width: 100%;
            margin-top: 23px;
            padding: 14px 18px;
            border: 0;
            border-radius: 10px;
            background: var(--cafe-medio);
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 750;
            cursor: pointer;
            transition: .2s;
        }

        .boton:hover:not(:disabled) {
            background: var(--cafe);
            transform: translateY(-1px);
        }

        .boton:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        .nota-resumen {
            margin-top: 14px;
            color: var(--suave);
            font-size: 11px;
            line-height: 1.6;
            text-align: center;
        }

        @media(max-width: 760px) {
            body { padding: 22px 13px; }
            .columnas { grid-template-columns: 1fr; }
            .resumen { position: static; }
            .panel { padding: 19px; }
            h1 { font-size: 27px; }
            header { gap: 12px; }
            .marca { font-size: 19px; }
        }

        @media(max-width: 390px) {
            header { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>

<body>
<div class="pagina">

    <header>
        <div class="marca">Panadería Marisol</div>
        <a href="{{ route('carrito.index') }}">← Volver al carrito</a>
    </header>

    <h1>Finalizar pedido</h1>
    <p class="subtitulo">Completa los detalles para preparar tu pedido.</p>

    @if(session('error'))
        <div class="alerta">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alerta">Revisa los datos del formulario antes de continuar.</div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="columnas">

            <section class="panel">

                <div class="seccion">
                    <h2>Datos del cliente</h2>

                    <label for="cliente_nombre">Nombre completo</label>
                    <input id="cliente_nombre" value="{{ $usuario->name }}" readonly>

                    @if(!empty($cliente->celular))
                        <label>Celular de contacto</label>
                        <input value="{{ $cliente->celular }}" readonly>
                        <p class="ayuda">Usaremos el número registrado en tu cuenta.</p>
                    @else
                        <label for="cliente_celular">Celular de contacto</label>
                        <input
                            id="cliente_celular"
                            name="cliente_celular"
                            value="{{ old('cliente_celular') }}"
                            required
                            maxlength="30"
                            inputmode="tel"
                            placeholder="Ejemplo: +51987654321"
                        >
                        @error('cliente_celular')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    @endif
                </div>

                <hr class="separador">

                <div class="seccion">
                    <h2>Tipo de entrega</h2>

                    <label for="tipo_entrega">¿Cómo deseas recibir tu pedido?</label>
                    <select id="tipo_entrega" name="tipo_entrega" required>
    <option value="recojo" @selected(!$deliveryActivo || old('tipo_entrega', 'recojo') !== 'delivery')>
        Recojo en panader&iacute;a (gratis)
    </option>
    @if($deliveryActivo)
        <option value="delivery" @selected(old('tipo_entrega') === 'delivery')>
            Entrega a domicilio
        </option>
    @endif
</select>

@error('tipo_entrega')
    <div class="error">{{ $message }}</div>
@enderror

                    <div id="direccion-contenedor" style="display:none">
                        <label for="direccion_entrega">Dirección de entrega</label>
                        <textarea
                            id="direccion_entrega"
                            name="direccion_entrega"
                            maxlength="500"
                            placeholder="Escribe la dirección donde recibirás tu pedido"
                        >{{ old('direccion_entrega', $cliente->direccion) }}</textarea>

                        @error('direccion_entrega')
                            <div class="error">{{ $message }}</div>
                        @enderror

                        <p class="ayuda">
    @if($deliveryActivo)
        Delivery disponible únicamente en la zona urbana de Yauri,
        distrito de Espinar, Cusco. Tarifa: S/ {{ number_format($costoDelivery, 2) }}.
    @else
        Actualmente solo está disponible el recojo en panadería.
    @endif
</p>
                    </div>

                    <label for="observaciones">Observaciones (opcional)</label>
                    <textarea
                        id="observaciones"
                        name="observaciones"
                        maxlength="1000"
                        placeholder="Algún detalle adicional sobre tu pedido..."
                    >{{ old('observaciones') }}</textarea>
                </div>

                
                <hr class="separador">
<div class="seccion">
                    <h2>Fecha de entrega</h2>

                    <label for="fecha_entrega">¿Para cuándo necesitas tu pedido?</label>
                    <input
                        type="date"
                        id="fecha_entrega"
                        name="fecha_entrega"
                        value="{{ old('fecha_entrega', now()->toDateString()) }}"
                        min="{{ now()->toDateString() }}"
                        required
                    >

                    @error('fecha_entrega')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <p class="ayuda">Puedes elegir hoy o cualquier fecha futura.</p>
                    <label for="hora_entrega_solicitada">Hora de entrega</label>
                    <select id="hora_entrega_solicitada" name="hora_entrega_solicitada" required>
                        <option value="">Primero selecciona una fecha</option>
                    </select>

                    @error('hora_entrega_solicitada')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    <p class="ayuda">
                        Selecciona la hora en que necesitas tu pedido.
                        La panadería confirmará la disponibilidad.
                    </p>
                </div>

                <hr class="separador">

                <div class="seccion">
                    <h2>Medios de pago</h2>

                    @if($yapeDisponible)
                        <div class="opcion">
                            <input
                                type="radio"
                                id="pago-yape"
                                name="modalidad_pago"
                                value="Yape"
                                @checked(old('modalidad_pago', $yapeDisponible ? 'Yape' : 'Efectivo') === 'Yape')
                                required
                            >
                            <label for="pago-yape">Yape</label>
                        </div>
                    @endif

                    @if($efectivoDisponible)
                        <div class="opcion">
                            <input
                                type="radio"
                                id="pago-efectivo"
                                name="modalidad_pago"
                                value="Efectivo"
                                @checked(old('modalidad_pago', $yapeDisponible ? 'Yape' : 'Efectivo') === 'Efectivo')
                                @if(!$yapeDisponible) required @endif
                            >
                            <label for="pago-efectivo">Efectivo al recibir o recoger</label>
                        </div>
                    @endif

                    @if(!$yapeDisponible && !$efectivoDisponible)
                        <div class="error">
                            Actualmente no hay medios de pago disponibles. Comunícate con la panadería.
                        </div>
                    @endif

                    @if($yapeDisponible)
                        <div id="yape-contenedor" class="yape-detalle">

                            <div class="alerta">
                                Realiza el pago únicamente al número o código QR oficial que aparece aquí.
                                Verifica que el destinatario sea la panadería.
                            </div>

                            @if($configuracionYape->numero_yape)
                                <p class="yape-numero">
                                    <strong>Número de Yape:</strong>
                                    {{ $configuracionYape->numero_yape }}
                                </p>
                            @endif

                            @if($configuracionYape->qr_path)
                                <div class="qr">
                                    <img
                                        src="{{ asset($configuracionYape->qr_path) }}"
                                        alt="Código QR oficial de Yape"
                                    >
                                </div>
                            @endif

                            <p class="ayuda">
                                El comprobante no confirma automáticamente el pago.
                                La panadería verificará que el dinero haya llegado a su cuenta.
                            </p>


                            <div class="campo-adelanto">
                                <label for="monto_pago">¿Cuánto deseas pagar ahora?</label>

                                <input
                                    id="monto_pago"
                                    type="number"
                                    name="monto_pago"
                                    min="0.01"
                                    step="0.01"
                                    max="{{ $total + $costoDelivery }}"
                                    value="{{ old('monto_pago') }}"
                                    placeholder="Ejemplo: 15.00"
                                >

                                <p class="ayuda">
                                    Adelanto mínimo obligatorio:
                                    <strong id="adelanto-minimo">S/ 0.00</strong>
                                </p>


                                @error('monto_pago')
                                    <div class="error">{{ $message }}</div>
                                @enderror
                            </div>

                            <label for="comprobante">Comprobante de Yape</label>
                            <input
                                id="comprobante"
                                type="file"
                                name="comprobante"
                                accept=".jpg,.jpeg,.png,.webp,.pdf"
                            >

                            <p class="ayuda">Formatos: JPG, PNG, WEBP o PDF. Máximo 5 MB.</p>

                            @error('comprobante')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    @error('modalidad_pago')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

            </section>

            <aside class="panel resumen">

                <h2>Resumen de tu pedido</h2>

                @foreach($items as $item)
                    <div class="producto">
                        <span class="producto-nombre">
                            {{ $item['producto']->nombre }} × {{ $item['cantidad'] }}
                        </span>
                        <strong class="producto-precio">
                            S/ {{ number_format($item['subtotal'], 2) }}
                        </strong>
                    </div>
                @endforeach

                <div class="resumen-fila">
                    <span>Subtotal</span>
                    <strong>S/ {{ number_format($total, 2) }}</strong>
                </div>

                <div class="resumen-fila">
    <span>Costo de delivery</span>
    <strong id="resumen-entrega">
        S/ {{ number_format($deliveryActivo && old('tipo_entrega', 'recojo') === 'delivery' ? $costoDelivery : 0, 2) }}
    </strong>
</div>

<div class="resumen-total">
    <span>Total a pagar</span>
    <span class="importe" id="resumen-total">
        S/ {{ number_format($total + ($deliveryActivo && old('tipo_entrega', 'recojo') === 'delivery' ? $costoDelivery : 0), 2) }}
    </span>
</div>


<div class="resumen-fila">
    <span id="texto-pago-ahora">Pagas ahora</span>
    <strong id="resumen-adelanto">S/ 0.00</strong>
</div>

<div class="resumen-fila">
    <span>Saldo restante por pagar</span>
    <strong id="resumen-pendiente">S/ 0.00</strong>
</div>


<p class="nota-resumen" id="aviso-adelanto">
    Si eliges efectivo, deberás entregar el adelanto en la panadería.
    El pedido no se confirmará hasta completar el adelanto obligatorio.
</p>


<p class="nota-resumen">
    El costo de entrega se suma al subtotal cuando eliges Delivery.
    El recojo en panader&iacute;a no tiene costo adicional.
</p>

                <button class="boton" id="boton-registrar" type="submit">
                    Registrar mi pedido
                </button>

            </aside>

        </div>
    </form>
</div>


<script>
const tipoEntrega = document.getElementById('tipo_entrega');
const direccion = document.getElementById('direccion-contenedor');
const campoDireccion = document.getElementById('direccion_entrega');

const fechaEntrega = document.getElementById('fecha_entrega');
const horaEntrega = document.getElementById('hora_entrega_solicitada');

const horariosRecojo = @json($horariosRecojo);
const horariosDelivery = @json($horariosDelivery);
const horaAnterior = @json(old('hora_entrega_solicitada', ''));

const diasSemana = [
    'domingo',
    'lunes',
    'martes',
    'miercoles',
    'jueves',
    'viernes',
    'sabado'
];

function actualizarHorarios() {
    if (!fechaEntrega || !horaEntrega || !tipoEntrega) return;

    const fecha = fechaEntrega.value;

    horaEntrega.innerHTML = '';

    const opcionInicial = document.createElement('option');
    opcionInicial.value = '';
    opcionInicial.textContent = 'Selecciona una hora disponible';
    horaEntrega.appendChild(opcionInicial);

    if (!fecha) return;

    const partes = fecha.split('-').map(Number);
    const fechaLocal = new Date(partes[0], partes[1] - 1, partes[2]);
    const dia = diasSemana[fechaLocal.getDay()];

    const horarios = tipoEntrega.value === 'delivery'
        ? horariosDelivery
        : horariosRecojo;

    const franja = horarios[dia];

    if (!franja || !franja.activo) {
        opcionInicial.textContent = 'No hay entregas disponibles este día';
        return;
    }

    let inicio = 0;
    let fin = 1430;

    if (!franja.todo_el_dia) {
        const partesInicio = (franja.hora_inicio || '00:00').split(':').map(Number);
        const partesFin = (franja.hora_fin || '00:00').split(':').map(Number);

        inicio = partesInicio[0] * 60 + partesInicio[1];
        fin = partesFin[0] * 60 + partesFin[1];
    }

    const ahora = new Date();
    const hoy = [
        ahora.getFullYear(),
        String(ahora.getMonth() + 1).padStart(2, '0'),
        String(ahora.getDate()).padStart(2, '0')
    ].join('-');

    const esHoy = fecha === hoy;
    const minutosActuales = ahora.getHours() * 60 + ahora.getMinutes();

    let cantidad = 0;

    for (let minutos = inicio; minutos <= fin; minutos += 30) {
        if (esHoy && minutos <= minutosActuales) {
            continue;
        }

        const horas = String(Math.floor(minutos / 60)).padStart(2, '0');
        const minutosTexto = String(minutos % 60).padStart(2, '0');
        const valor = horas + ':' + minutosTexto;

        const opcion = document.createElement('option');
        opcion.value = valor;
        opcion.textContent = valor;

        if (valor === horaAnterior) {
            opcion.selected = true;
        }

        horaEntrega.appendChild(opcion);
        cantidad++;
    }

    if (cantidad === 0) {
        opcionInicial.textContent = 'No quedan horarios disponibles para esta fecha';
    }
}

const pagoYape = document.getElementById('pago-yape');
const pagoEfectivo = document.getElementById('pago-efectivo');

const yape = document.getElementById('yape-contenedor');
const comprobante = document.getElementById('comprobante');
const montoPago = document.getElementById('monto_pago');
const botonRegistrar = document.getElementById('boton-registrar');

const subtotalPedido = @json((float) $total);
const costoDelivery = @json((float) $costoDelivery);
const maximoSinAdelanto = @json((float) $maximoSinAdelanto);
const porcentajeAdelanto = @json((float) $porcentajeAdelanto);

const resumenEntrega = document.getElementById('resumen-entrega');
const resumenTotal = document.getElementById('resumen-total');
const adelantoMinimoTexto = document.getElementById('adelanto-minimo');

const resumenAdelanto = document.getElementById('resumen-adelanto');
const resumenPendiente = document.getElementById('resumen-pendiente');
const textoPagoAhora = document.getElementById('texto-pago-ahora');
const avisoAdelanto = document.getElementById('aviso-adelanto');

function obtenerTotal() {
    const esDelivery = tipoEntrega && tipoEntrega.value === 'delivery';
    return subtotalPedido + (esDelivery ? costoDelivery : 0);
}

function obtenerAdelantoMinimo(total) {
    const esDelivery = tipoEntrega && tipoEntrega.value === 'delivery';

    if (esDelivery || total > maximoSinAdelanto) {
        return Math.round((total * porcentajeAdelanto / 100) * 100) / 100;
    }

    return 0;
}


function actualizarImportes() {
    const total = obtenerTotal();
    const adelantoMinimo = obtenerAdelantoMinimo(total);
    const usaYape = pagoYape !== null && pagoYape.checked;

    const importeYape = usaYape && montoPago
        ? (parseFloat(montoPago.value) || 0)
        : 0;

    const importePendiente = usaYape
        ? Math.max(0, total - importeYape)
        : adelantoMinimo;

    if (adelantoMinimoTexto) {
        adelantoMinimoTexto.textContent =
            'S/ ' + adelantoMinimo.toFixed(2);
    }

    if (resumenAdelanto) {
        const importeMostrar = usaYape
            ? importeYape
            : adelantoMinimo;

        resumenAdelanto.textContent =
            'S/ ' + importeMostrar.toFixed(2);
    }

    if (textoPagoAhora) {
        textoPagoAhora.textContent = usaYape
            ? 'Pagas ahora por Yape'
            : 'Adelanto pendiente de entregar';
    }

    if (resumenPendiente) {
        resumenPendiente.textContent =
            'S/ ' + importePendiente.toFixed(2);
    }

    if (textoFormaAdelanto) {
        textoFormaAdelanto.textContent = usaYape
            ? 'Saldo restante del pedido'
            : 'Adelanto pendiente de entregar';
    }

    if (avisoAdelanto) {
        avisoAdelanto.textContent = usaYape
            ? 'Tu pago por Yape será verificado por la panadería. El saldo restante se pagará al recoger o recibir el pedido.'
            : (adelantoMinimo > 0
                ? 'Debes entregar S/ ' + adelantoMinimo.toFixed(2) + ' en efectivo en la panadería. El pedido no se confirmará hasta completar el adelanto obligatorio.'
                : 'No necesitas adelanto para este pedido. Puedes pagar al recogerlo en la panadería.');
    }

    if (montoPago) {
        montoPago.max = total.toFixed(2);
        montoPago.min = Math.max(0.01, adelantoMinimo).toFixed(2);

        if (usaYape) {
            montoPago.setCustomValidity('');

            if (importeYape <= 0) {
                montoPago.setCustomValidity(
                    'Ingresa un importe mayor que S/ 0.'
                );
            } else if (importeYape < adelantoMinimo) {
                montoPago.setCustomValidity(
                    'El adelanto mínimo es S/ ' +
                    adelantoMinimo.toFixed(2)
                );
            } else if (importeYape > total) {
                montoPago.setCustomValidity(
                    'El importe no puede superar el total.'
                );
            }
        } else {
            montoPago.setCustomValidity('');
        }
    }

}


function actualizarEntrega() {
    if (!tipoEntrega) return;

    const esDelivery = tipoEntrega.value === 'delivery';

    actualizarHorarios();

    if (direccion) {
        direccion.style.display = esDelivery ? 'block' : 'none';
    }

    if (campoDireccion) {
        campoDireccion.required = esDelivery;
    }

    const costo = esDelivery ? costoDelivery : 0;

    if (resumenEntrega) {
        resumenEntrega.textContent = 'S/ ' + costo.toFixed(2);
    }

    if (resumenTotal) {
        resumenTotal.textContent =
            'S/ ' + (subtotalPedido + costo).toFixed(2);
    }

    actualizarImportes();
}

function actualizarPago() {
    const usaYape = pagoYape !== null && pagoYape.checked;

    if (yape) {
        yape.style.display = usaYape ? 'block' : 'none';
    }

    if (comprobante) {
        comprobante.required = usaYape;

        if (!usaYape) {
            comprobante.value = '';
        }
    }

    if (montoPago) {
        montoPago.disabled = !usaYape;
        montoPago.required = usaYape;
    }

    actualizarImportes();
}

if (tipoEntrega) {
    tipoEntrega.addEventListener('change', actualizarEntrega);
}

if (fechaEntrega) {
    fechaEntrega.addEventListener('change', actualizarHorarios);
}

document.querySelectorAll('input[name="modalidad_pago"]').forEach(el => {
    el.addEventListener('change', actualizarPago);
});

if (montoPago) {
    montoPago.addEventListener('input', actualizarImportes);
}

if (botonRegistrar) {
    botonRegistrar.disabled = !pagoYape && !pagoEfectivo;
}

actualizarEntrega();
actualizarPago();
</script>


</body>
</html>