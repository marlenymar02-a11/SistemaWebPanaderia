<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Finalizar pedido | Panadería Marisol</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 28px 16px;
            font-family: Arial, sans-serif;
            color: #493426;
            background: linear-gradient(rgba(250,246,238,.88),rgba(250,246,238,.92)),
                url('/images/fondo-login.jpg') center/cover fixed;
        }

        .pagina { max-width: 1050px; margin: auto; }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
        }

        .marca { font-size: 22px; font-weight: 800; color: #70452f; }

        a { color: #875a3d; text-decoration: none; font-weight: 700; }

        h1 { margin-bottom: 8px; font-size: 30px; }

        .subtitulo { color: #8b7767; margin-top: 0; margin-bottom: 24px; }

        .columnas {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .panel {
            background: #fffefa;
            border: 1px solid #eadfce;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 8px 25px #51351a12;
        }

        h2 { font-size: 19px; margin: 0 0 20px; color: #68432f; }

        label {
            display: block;
            font-weight: 700;
            font-size: 14px;
            margin: 15px 0 7px;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dfd2c2;
            border-radius: 10px;
            background: white;
            color: #493426;
            font-size: 15px;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #a77a55;
            box-shadow: 0 0 0 3px #a77a551c;
        }

        input[readonly] {
            background: #f7f1e8;
            color: #70533e;
            font-weight: 600;
        }

        textarea { min-height: 85px; resize: vertical; }

        .opcion {
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 13px;
            border: 1px solid #e8ddcf;
            border-radius: 12px;
            margin: 10px 0;
        }

        .opcion input { width: auto; accent-color: #765039; }
        .opcion label { margin: 0; cursor: pointer; }

        .ayuda { color: #806e5e; font-size: 13px; line-height: 1.5; }

        .fila {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #eee5d9;
            font-size: 14px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 21px;
            font-weight: 800;
            padding-top: 18px;
        }

        .boton {
            display: block;
            width: 100%;
            margin-top: 22px;
            padding: 15px;
            border: 0;
            border-radius: 12px;
            background: #765039;
            color: white;
            font-weight: 800;
            font-size: 16px;
            cursor: pointer;
        }

        .boton:hover { background: #5d3d2b; }

        .error { color: #a33f32; font-size: 13px; margin-top: 5px; }

        .alerta {
            padding: 13px;
            border-radius: 10px;
            background: #fff3df;
            color: #765039;
            font-size: 13px;
            line-height: 1.5;
            margin-top: 12px;
        }

        .separador {
            border: 0;
            border-top: 1px solid #eee5d9;
            margin: 22px 0;
        }

        .campo-fecha {
            background: #fffaf2;
            border-color: #d8c3aa;
        }

        @media(max-width: 750px) {
            .columnas { grid-template-columns: 1fr; }
            header { align-items: flex-start; gap: 12px; }
            .panel { padding: 18px; }
            h1 { font-size: 26px; }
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

                <h2>Datos del cliente</h2>

                <label for="cliente_nombre">Nombre completo</label>
                <input
                    id="cliente_nombre"
                    value="{{ $usuario->name }}"
                    readonly
                >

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

                <hr class="separador">

                <h2>Fecha de entrega</h2>

                <label for="fecha_entrega">¿Para cuándo necesitas tu pedido?</label>
                <input
                    class="campo-fecha"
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

                <hr class="separador">

                <h2>Forma de entrega</h2>

                <label for="tipo_entrega">¿Cómo deseas recibir tu pedido?</label>
                <select id="tipo_entrega" name="tipo_entrega" required>
                    <option value="recojo" @selected(old('tipo_entrega', 'recojo') === 'recojo')>
                        Recojo en panadería
                    </option>
                    <option value="delivery" @selected(old('tipo_entrega') === 'delivery')>
                        Entrega a domicilio
                    </option>
                </select>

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
                        El costo y la disponibilidad de entrega se coordinarán con la panadería.
                    </p>
                </div>

                <label for="observaciones">Observaciones (opcional)</label>
                <textarea
                    id="observaciones"
                    name="observaciones"
                    maxlength="1000"
                    placeholder="Algún detalle adicional sobre tu pedido..."
                >{{ old('observaciones') }}</textarea>

                <hr class="separador">

                <h2>Medio de pago</h2>

                <div class="opcion">
                    <input
                        type="radio"
                        id="pago-yape"
                        name="modalidad_pago"
                        value="Yape"
                        @checked(old('modalidad_pago', 'Yape') === 'Yape')
                        required
                    >
                    <label for="pago-yape">Yape</label>
                </div>

                <div class="opcion">
                    <input
                        type="radio"
                        id="pago-efectivo"
                        name="modalidad_pago"
                        value="Efectivo"
                        @checked(old('modalidad_pago') === 'Efectivo')
                    >
                    <label for="pago-efectivo">Efectivo al recibir o recoger</label>
                </div>

                <div id="yape-contenedor">
                    <div class="alerta">
                        El número o código QR oficial de Yape de la panadería se colocará aquí antes de habilitar los pagos por este medio.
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

                @error('modalidad_pago')
                    <div class="error">{{ $message }}</div>
                @enderror

            </section>

            <aside class="panel">

                <h2>Resumen de tu pedido</h2>

                @foreach($items as $item)
                    <div class="fila">
                        <span>{{ $item['producto']->nombre }} × {{ $item['cantidad'] }}</span>
                        <strong>S/ {{ number_format($item['subtotal'], 2) }}</strong>
                    </div>
                @endforeach

                <div class="fila">
                    <span>Subtotal</span>
                    <strong>S/ {{ number_format($total, 2) }}</strong>
                </div>

                <div class="fila">
                    <span>Entrega</span>
                    <strong>Por coordinar</strong>
                </div>

                <div class="total">
                    <span>Total productos</span>
                    <span>S/ {{ number_format($total, 2) }}</span>
                </div>

                <p class="ayuda">
                    El importe de entrega, si corresponde, se coordinará antes de confirmar el despacho.
                </p>

                <button class="boton" type="submit">Registrar mi pedido</button>

            </aside>

        </div>
    </form>
</div>

<script>
const tipoEntrega = document.getElementById('tipo_entrega');
const direccion = document.getElementById('direccion-contenedor');
const pagoYape = document.getElementById('pago-yape');
const pagoEfectivo = document.getElementById('pago-efectivo');
const yape = document.getElementById('yape-contenedor');
const comprobante = document.getElementById('comprobante');

function actualizarEntrega() {
    const esDelivery = tipoEntrega.value === 'delivery';
    direccion.style.display = esDelivery ? 'block' : 'none';
}

function actualizarPago() {
    const usaYape = pagoYape.checked;

    yape.style.display = usaYape ? 'block' : 'none';
    comprobante.required = usaYape;

    if (pagoEfectivo.checked) {
        comprobante.value = '';
    }
}

tipoEntrega.addEventListener('change', actualizarEntrega);

document.querySelectorAll('input[name="modalidad_pago"]').forEach(el => {
    el.addEventListener('change', actualizarPago);
});

actualizarEntrega();
actualizarPago();
</script>

</body>
</html>