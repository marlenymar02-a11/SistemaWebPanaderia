<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carrito | Panadería Marisol</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #faf7f1;
            color: #38271e;
            font-family: 'DM Sans', sans-serif;
        }

        header {
            background: #38271e;
            color: #fff8ed;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .marca {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        header a { color: #f3d9ad; text-decoration: none; }

        main { width: min(1050px, 92%); margin: 45px auto; }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-bottom: 8px;
        }

        .subtitulo { color: #806e60; margin-bottom: 28px; }

        .mensaje {
            padding: 13px 17px;
            border-radius: 10px;
            margin: 12px 0;
            background: #e7f4e8;
            color: #245c30;
        }

        .error { background: #fbe8e5; color: #963b30; }

        .contenedor {
            background: white;
            border: 1px solid #eee4d8;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 8px 25px rgba(65, 42, 25, .05);
        }

        .producto {
            padding: 23px 0;
            border-bottom: 1px solid #eee7df;
        }

        .producto:last-child { border-bottom: 0; }

        .nombre { font-size: 19px; font-weight: 700; }

        .detalle {
            color: #806e60;
            font-size: 14px;
            margin-top: 7px;
        }

        .precio {
            font-weight: 700;
            color: #9a602c;
            margin-top: 10px;
            font-size: 17px;
        }

        .opciones {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 20px;
        }

        .opcion {
            background: #faf7f1;
            border: 1px solid #eee4d8;
            border-radius: 13px;
            padding: 16px;
        }

        .opcion h3 {
            margin: 0 0 8px;
            font-size: 16px;
        }

        .opcion p {
            color: #806e60;
            font-size: 13px;
            margin: 0 0 12px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #d9c9b8;
            border-radius: 9px;
            font: inherit;
            margin-bottom: 10px;
        }

        button, .boton {
            border: 0;
            border-radius: 9px;
            padding: 11px 15px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .actualizar {
            background: #38271e;
            color: white;
            width: 100%;
        }

        .por-soles {
            background: #a66b32;
            color: white;
            width: 100%;
        }

        .eliminar {
            background: #f8e8e5;
            color: #a33f32;
            margin-top: 13px;
        }

        .resumen {
            margin-top: 22px;
            padding: 22px;
            background: #fff;
            border: 1px solid #eee4d8;
            border-radius: 18px;
        }

        .total {
            display: flex;
            justify-content: space-between;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .seguir { background: #38271e; color: white; }

        .vacio { text-align: center; padding: 55px 15px; }

        .vacio h2 { font-family: 'Playfair Display', serif; }

        @media (max-width: 650px) {
            main { margin: 28px auto; }
            h1 { font-size: 29px; }
            .contenedor { padding: 15px; }
            .opciones { grid-template-columns: 1fr; }
            .total { font-size: 19px; }
            header { padding: 18px 5%; }
            .marca { font-size: 21px; }
        }
    .opciones {
    display: grid;
    grid-template-columns: 1fr;
    gap: 15px;
}


        /* Distribucion principal del carrito */
        .distribucion {
            display: grid;
            grid-template-columns: minmax(0, 2.3fr) minmax(240px, 1fr);
            gap: 20px;
            align-items: start;
        }

        /* Lista de productos */
        .contenedor:not(.vacio) {
            background: transparent;
            border: 0;
            padding: 0;
            box-shadow: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* Tarjetas compactas */
        .producto {
            background: #ffffff;
            border: 1px solid #eee4d8;
            border-radius: 13px;
            padding: 13px 16px;
            box-shadow: 0 3px 12px rgba(65, 42, 25, .04);
        }

        .producto:last-child {
            border-bottom: 1px solid #eee4d8;
        }

        .nombre {
            font-size: 17px;
        }

        .detalle {
            font-size: 13px;
            margin-top: 4px;
        }

        .precio {
            font-size: 15px;
            margin-top: 5px;
        }

        .opciones {
            grid-template-columns: 1fr;
            gap: 8px;
            margin-top: 10px;
        }

        .opcion {
            padding: 10px 12px;
            border-radius: 10px;
        }

        .opcion h3 {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .opcion p {
            margin-bottom: 7px;
        }

        .opcion select,
        .opcion input {
            padding: 8px !important;
            margin: 5px 0 8px !important;
        }

        .opcion label {
            margin-bottom: 4px;
        }

        .estado-calculo {
            margin-top: 5px !important;
        }

        .eliminar {
            margin-top: 8px;
            padding: 8px 12px;
            font-size: 13px;
        }

        /* Resumen lateral */
        .resumen {
            margin-top: 0;
            padding: 20px;
            position: sticky;
            top: 20px;
            box-shadow: 0 5px 18px rgba(65, 42, 25, .06);
        }

        .total {
            font-size: 21px;
            gap: 12px;
        }

        @media (max-width: 750px) {
            .distribucion {
                grid-template-columns: 1fr;
            }

            .resumen {
                position: static;
            }
        }

        @media (max-width: 650px) {
            .producto {
                padding: 12px;
            }

            .resumen {
                padding: 16px;
            }
        }

        /* Acabado elegante de las tarjetas */
        .producto {
            background: #fff;
            border: 1px solid #eadfce;
            border-radius: 15px;
            padding: 17px;
            box-shadow: 0 4px 16px rgba(56, 39, 30, .045);
            transition: box-shadow .2s ease, border-color .2s ease;
        }

        .producto:hover {
            border-color: #d7bd9d;
            box-shadow: 0 7px 20px rgba(56, 39, 30, .08);
        }

        .producto-cuerpo {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(220px, .9fr);
            align-items: center;
            gap: 22px;
        }

        .nombre {
            color: #38271e;
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .detalle {
            color: #887565;
            font-size: 13px;
            line-height: 1.6;
            margin-top: 3px;
        }

        .precio {
            color: #98602e;
            font-size: 17px;
            font-weight: 700;
            margin-top: 9px;
        }

        .opciones {
            display: block;
            margin: 0;
        }

        .opcion {
            background: #faf7f1;
            border: 1px solid #eee3d5;
            border-radius: 12px;
            padding: 13px;
        }

        .opcion h3 {
            color: #543a29;
            font-size: 14px;
            margin: 0 0 9px;
        }

        .opcion label {
            color: #6e5948;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .opcion select,
        .opcion input {
            background: #fff;
            border: 1px solid #dfd1c1 !important;
            border-radius: 8px !important;
            color: #38271e;
            font: inherit;
            font-size: 13px;
            padding: 9px !important;
            margin: 5px 0 9px !important;
            width: 100%;
        }

        .estado-calculo {
            color: #8a673f;
            font-size: 12px !important;
        }

        .eliminar {
            background: transparent;
            color: #a45b4d;
            border: 1px solid #f0dcd6;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 12px;
            margin-top: 11px;
        }

        .eliminar:hover {
            background: #fbefec;
        }

        .resumen {
            border: 1px solid #eadfce;
            box-shadow: 0 6px 22px rgba(56, 39, 30, .07);
        }

        .total {
            color: #38271e;
        }

        .seguir {
            background: #38271e;
            transition: background .2s ease;
        }

        .seguir:hover {
            background: #67462f;
        }

        @media (max-width: 750px) {
            .producto-cuerpo {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .opcion {
                padding: 12px;
            }
        }


        /* AJUSTE FINAL TARJETAS HORIZONTALES */
        .producto {
            padding: 15px 17px;
            border: 1px solid #eadfce;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(56, 39, 30, .045);
        }

        .producto-cuerpo {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(230px, .95fr);
            align-items: center;
            gap: 22px;
        }

        .producto-info {
            min-width: 0;
            padding: 3px 0;
        }

        .producto-info .nombre {
            font-size: 18px;
            color: #38271e;
            margin-bottom: 8px;
        }

        .producto-info .detalle {
            font-size: 13px;
            margin-top: 4px;
        }

        .producto-info .precio {
            font-size: 17px;
            margin-top: 8px;
            color: #98602e;
        }

        .producto-cuerpo .opciones {
            display: block;
            margin: 0;
            min-width: 0;
        }

        .producto-cuerpo .opcion {
            background: #faf7f1;
            border: 1px solid #eee3d5;
            border-radius: 11px;
            padding: 12px 14px;
        }

        .producto-cuerpo .opcion h3 {
            font-size: 14px;
            color: #543a29;
            margin: 0 0 8px;
        }

        .producto-cuerpo .opcion label {
            font-size: 12px;
            margin-bottom: 4px;
        }

        .producto-cuerpo .opcion select,
        .producto-cuerpo .opcion input {
            width: 100%;
            padding: 8px 10px !important;
            margin: 5px 0 8px !important;
            border: 1px solid #dfd1c1 !important;
            border-radius: 8px !important;
            background: #fff;
            font-size: 13px;
        }

        .producto-cuerpo .estado-calculo {
            font-size: 12px !important;
            margin-top: 4px !important;
        }

        .producto > form {
            margin-top: 8px;
        }

        .producto .eliminar {
            padding: 6px 10px;
            margin-top: 0;
            font-size: 12px;
            background: transparent;
            border: 1px solid #f0dcd6;
            color: #a45b4d;
        }

        .producto .eliminar:hover {
            background: #fbefec;
        }

        @media (max-width: 750px) {
            .producto-cuerpo {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }


        /* FONDO ELEGANTE PANADERIA MARISOL */
        body {
            background:
                radial-gradient(ellipse at 8% 12%, rgba(222, 190, 145, .20), transparent 32%),
                radial-gradient(ellipse at 92% 85%, rgba(196, 151, 101, .13), transparent 34%),
                linear-gradient(135deg, #fbf7ef 0%, #f5ecdf 48%, #fcf8f1 100%);
            background-attachment: fixed;
        }

        main {
            width: min(1160px, 92%);
            margin: 38px auto 55px;
        }

        h1 {
            color: #38271e;
            letter-spacing: -.7px;
        }

        .subtitulo {
            color: #806e60;
        }

        .producto {
            background: rgba(255, 255, 255, .96);
            border-color: #eadbc8;
        }

        .resumen {
            background: linear-gradient(145deg, #fffefa, #f8f0e5);
            border-color: #e8d6bf;
        }

        .contenedor.vacio {
            background: rgba(255, 255, 255, .88);
        }

        header {
            background: linear-gradient(110deg, #38271e, #563b2a 65%, #765033);
            box-shadow: 0 4px 18px rgba(56, 39, 30, .16);
        }

        /* FONDO CON IMAGEN PANADERIA MARISOL */
        body {
            background:
                linear-gradient(
                    rgba(250, 246, 238, 0.72),
                    rgba(250, 246, 238, 0.78)
                ),
                url('/images/fondo-login.jpg') center center / cover fixed no-repeat;
            background-color: #f8f1e7;
        }
</style>
</head>

<body>
<header>
    <div class="marca">Panadería Marisol</div>
    <a class="boton seguir" href="{{ route('catalogo') }}#catalogo">
    Seguir comprando
    </a>
</header>

<main>
    <h1>Mi carrito</h1>
    <p class="subtitulo">Elige cómo deseas comprar cada producto.</p>

    @if(session('success'))
        <div class="mensaje">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mensaje error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="mensaje error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(count($items) > 0)
        <div class="distribucion">
        <section class="contenedor">

            @foreach($items as $item)
                <article class="producto"
    data-precio-unidad="{{ $item['precio_unidad'] }}"
    data-id="{{ $item['producto']->id }}">

    <div class="producto-cuerpo">
    <div class="producto-info">
    <div class="nombre">
        {{ $item['producto']->nombre }}
    </div>

    <div class="detalle">
        Precio por unidad: S/ {{ number_format($item['precio_unidad'], 4) }}
    </div>

    <div class="detalle">
        Cantidad actual:
        <span class="cantidad-actual">{{ $item['cantidad'] }}</span>
        {{ $item['producto']->unidadMedida->nombre ?? 'unidades' }}
    </div>

    <div class="precio">
        Subtotal: S/ <span class="subtotal-producto">{{ number_format($item['subtotal'], 2, '.', '') }}</span>
    </div>

    <div class="detalle detalle-soles" {{ $item['tipo_venta'] !== 'soles' ? 'hidden' : '' }}>
        Importe solicitado: S/ <span class="importe-mostrado">{{ number_format($item['importe_solicitado'], 2, '.', '') }}</span>
    </div>

    <div class="detalle detalle-soles saldo-mostrado" {{ $item['tipo_venta'] !== 'soles' ? 'hidden' : '' }}>
        Saldo no utilizado: S/ <span class="saldo-producto">{{ number_format(max(0, $item['importe_solicitado'] - $item['subtotal']), 2, '.', '') }}</span>
    </div>

    </div>

    <div class="opciones">
        <div class="opcion">
            <h3>¿Cómo deseas comprar?</h3>

            <form class="form-compra" action="{{ route('carrito.actualizar', $item['producto']) }}" method="POST">
                @csrf
                @method('PATCH')

                <label>Selecciona tu forma de compra:</label>

                <select name="tipo_venta" class="selector-modo-compra"
                    style="width:100%;padding:12px;margin:10px 0 18px;border:1px solid #ccc;border-radius:8px;">
                    <option value="cantidad" {{ $item['tipo_venta'] !== 'soles' ? 'selected' : '' }}>Por unidad</option>
                    <option value="soles" {{ $item['tipo_venta'] === 'soles' ? 'selected' : '' }}>Por soles</option>
                </select>

                <div class="campo-cantidad" {{ $item['tipo_venta'] === 'soles' ? 'hidden' : '' }}>
                    <label>¿Cuántas unidades deseas?</label>
                    <input type="number" name="cantidad" min="1" max="10000"
                        value="{{ $item['cantidad'] }}"
                        {{ $item['tipo_venta'] === 'soles' ? 'disabled' : 'required' }}
                        style="width:100%;padding:12px;margin:10px 0;border:1px solid #ccc;border-radius:8px;">
                </div>

                <div class="campo-soles" {{ $item['tipo_venta'] !== 'soles' ? 'hidden' : '' }}>
                    <label>¿Cuánto deseas comprar en soles?</label>
                    <input type="number" name="importe" min="0.01" max="100000" step="0.01"
                        value="{{ number_format($item['tipo_venta'] === 'soles' ? $item['importe_solicitado'] : $item['subtotal'], 2, '.', '') }}"
                        {{ $item['tipo_venta'] !== 'soles' ? 'disabled' : 'required' }}
                        style="width:100%;padding:12px;margin:10px 0;border:1px solid #ccc;border-radius:8px;">
                </div>

                <div class="estado-calculo" style="margin-top:10px;font-size:14px;" aria-live="polite"></div>
            </form>
        </div>
    </div>
    </div>

    <form action="{{ route('carrito.eliminar', $item['producto']) }}" method="POST">
        @csrf
        @method('DELETE')
        <button class="eliminar" type="submit">Eliminar producto</button>
    </form>

</article>
            @endforeach

        </section>

        <section class="resumen">
            <div class="total">
                <span>Total</span>
                <span id="total-carrito">S/ {{ number_format($total, 2) }}</span>
            </div>

            <a class="boton seguir" href="{{ route('catalogo') }}#catalogo">
                Seguir comprando
            </a>
            <a href="{{ route('checkout') }}" style="display:block;text-align:center;margin-top:12px;background:#765039;color:white;padding:14px 16px;border-radius:12px;text-decoration:none;font-weight:800;">
                Continuar al pago →
            </a>
        </section>
        </div>

    @else
        <section class="contenedor vacio">
            <h2>Tu carrito está vacío</h2>
            <p class="subtitulo">Todavía no has agregado productos.</p>
            <a class="boton seguir" href="{{ route('catalogo') }}#catalogo">
                Ver catálogo
            </a>
        </section>
    @endif
</main>
<script>
function dinero(valor) {
    return Number(valor).toFixed(2);
}

function actualizarTotalVisual() {
    let total = 0;

    document.querySelectorAll('.producto').forEach(function(producto) {
        const subtotal = parseFloat(producto.querySelector('.subtotal-producto').textContent) || 0;
        total += subtotal;
    });

    document.getElementById('total-carrito').textContent = 'S/ ' + dinero(total);
}

function calcularVista(formulario) {
    const producto = formulario.closest('.producto');
    const selector = formulario.querySelector('.selector-modo-compra');
    const modo = selector.value;

    const campoCantidad = formulario.querySelector('.campo-cantidad');
    const campoSoles = formulario.querySelector('.campo-soles');

    const inputCantidad = campoCantidad.querySelector('input');
    const inputSoles = campoSoles.querySelector('input');

    const precioUnidad = parseFloat(producto.dataset.precioUnidad);

    campoCantidad.hidden = modo !== 'cantidad';
    campoSoles.hidden = modo !== 'soles';

    inputCantidad.disabled = modo !== 'cantidad';
    inputSoles.disabled = modo !== 'soles';

    inputCantidad.required = modo === 'cantidad';
    inputSoles.required = modo === 'soles';

    let cantidad = 0;
    let importe = 0;

    if (modo === 'cantidad') {
        cantidad = parseInt(inputCantidad.value) || 0;
    } else {
        importe = parseFloat(inputSoles.value) || 0;
        cantidad = Math.floor((importe + 0.000001) / precioUnidad);
    }

    const subtotal = Math.round(precioUnidad * cantidad * 100) / 100;

    producto.querySelector('.cantidad-actual').textContent = cantidad;
    producto.querySelector('.subtotal-producto').textContent = dinero(subtotal);

    const detallesSoles = producto.querySelectorAll('.detalle-soles');

    detallesSoles.forEach(function(detalle) {
        detalle.hidden = modo !== 'soles';
    });

    if (modo === 'soles') {
        producto.querySelector('.importe-mostrado').textContent = dinero(importe);
        producto.querySelector('.saldo-producto').textContent = dinero(Math.max(0, importe - subtotal));
    }

    actualizarTotalVisual();

    return cantidad > 0 && (modo === 'cantidad' ? cantidad <= 10000 : importe > 0 && importe <= 100000);
}

async function guardarCambio(formulario) {
    if (!calcularVista(formulario)) {
        formulario.querySelector('.estado-calculo').textContent = 'Ingresa un valor válido para calcular.';
        return;
    }

    const estado = formulario.querySelector('.estado-calculo');
    estado.textContent = 'Guardando...';

    try {
        const respuesta = await fetch(formulario.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new FormData(formulario)
        });

        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.message || datos.error || 'No se pudo guardar el cambio.');
        }

        const producto = formulario.closest('.producto');

        producto.querySelector('.cantidad-actual').textContent = datos.cantidad;
        producto.querySelector('.subtotal-producto').textContent = dinero(datos.subtotal);

        if (formulario.querySelector('.selector-modo-compra').value === 'soles') {
            producto.querySelector('.importe-mostrado').textContent = dinero(datos.importe_solicitado);
            producto.querySelector('.saldo-producto').textContent = dinero(datos.saldo);
        }

        document.getElementById('total-carrito').textContent = 'S/ ' + dinero(datos.total);

        estado.textContent = 'Precio actualizado.';
    } catch (error) {
        estado.textContent = error.message;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-compra').forEach(function(formulario) {
        calcularVista(formulario);

        formulario.querySelector('.selector-modo-compra').addEventListener('change', function() {
            calcularVista(formulario);
            guardarCambio(formulario);
        });

        formulario.querySelectorAll('input').forEach(function(input) {
            input.addEventListener('input', function() {
                calcularVista(formulario);
            });

            input.addEventListener('change', function() {
                guardarCambio(formulario);
            });
        });
    });
});
</script>

</body>
</html>

