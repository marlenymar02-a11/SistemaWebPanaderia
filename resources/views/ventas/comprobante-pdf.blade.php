<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante {{ $venta->comprobante->numero }}</title>

    <style>
        @page {
            margin: 24px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #38291f;
        }

        .encabezado {
            text-align: center;
            border-bottom: 2px solid #c49a61;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .logo {
            width: 90px;
            height: auto;
        }

        .titulo {
            font-size: 19px;
            font-weight: bold;
            color: #38291f;
            margin-top: 6px;
        }

        .subtitulo {
            color: #806d5d;
            font-size: 9px;
            margin-top: 3px;
        }

        .numero {
            font-size: 13px;
            font-weight: bold;
            color: #8b653b;
            margin-top: 9px;
        }

        .datos {
            width: 100%;
            margin-bottom: 14px;
        }

        .datos td {
            padding: 5px;
            vertical-align: top;
            border-bottom: 1px solid #eee7e0;
        }

        table.productos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .productos th {
            background: #38291f;
            color: #fff;
            padding: 8px 5px;
            text-align: left;
        }

        .productos td {
            border-bottom: 1px solid #e8dfd7;
            padding: 7px 5px;
        }

        .derecha {
            text-align: right;
        }

        .totales {
            width: 100%;
            margin-top: 14px;
        }

        .totales td {
            padding: 5px;
        }

        .total td {
            font-size: 14px;
            font-weight: bold;
            color: #38291f;
            border-top: 2px solid #c49a61;
            padding-top: 9px;
        }

        .anulado {
            text-align: center;
            color: #a52a3a;
            font-size: 22px;
            font-weight: bold;
            border: 2px solid #a52a3a;
            padding: 8px;
            margin: 15px 0;
        }

        .pie {
            border-top: 1px solid #e8dfd7;
            margin-top: 22px;
            padding-top: 10px;
            text-align: center;
            color: #806d5d;
            font-size: 8px;
        }
    </style>
</head>

<body>

    <div class="encabezado">
        <img class="logo" src="{{ public_path('images/logo-panaderia.png') }}">
        <div class="titulo">PANADER&Iacute;A MARISOL</div>
        <div class="subtitulo">Comprobante de venta</div>
        <div class="numero">{{ $venta->comprobante->numero }}</div>
    </div>

    @if($venta->estado === 'anulada')
        <div class="anulado">VENTA ANULADA</div>
    @endif

    <table class="datos">
        <tr>
            <td width="50%">
                <strong>Fecha de emision:</strong><br>
                {{ $venta->comprobante->emitido_en->format('d/m/Y H:i') }}
            </td>
            <td width="50%">
                <strong>Codigo de venta:</strong><br>
                {{ $venta->codigo }}
            </td>
        </tr>

        <tr>
            <td>
                <strong>Cliente:</strong><br>
                {{ $venta->cliente?->user?->name ?? 'Cliente general' }}
            </td>
            <td>
                <strong>Atendido por:</strong><br>
                {{ $venta->usuario?->name ?? 'No registrado' }}
            </td>
        </tr>

        <tr>
            <td colspan="2">
                <strong>Medio de pago:</strong>
                {{ $venta->medioPago?->nombre ?? 'No registrado' }}
            </td>
        </tr>
    </table>

    <table class="productos">
        <thead>
            <tr>
                <th>Producto</th>
                <th class="derecha">Cantidad</th>
                <th class="derecha">P. unitario</th>
                <th class="derecha">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            @foreach($venta->detalles as $detalle)
                <tr>
                    <td>{{ $detalle->producto_nombre }}</td>
                    <td class="derecha">{{ number_format($detalle->cantidad, 4) }}</td>
                    <td class="derecha">S/ {{ number_format($detalle->precio_unitario, 4) }}</td>
                    <td class="derecha">S/ {{ number_format($detalle->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totales">
        <tr>
            <td class="derecha">Subtotal:</td>
            <td class="derecha">S/ {{ number_format($venta->subtotal, 2) }}</td>
        </tr>

        <tr>
            <td class="derecha">Descuento:</td>
            <td class="derecha">S/ {{ number_format($venta->descuento, 2) }}</td>
        </tr>

        <tr class="total">
            <td class="derecha">TOTAL:</td>
            <td class="derecha">S/ {{ number_format($venta->total, 2) }}</td>
        </tr>
    </table>

    @if($venta->estado === 'anulada')
        <p><strong>Motivo de anulacion:</strong> {{ $venta->motivo_anulacion }}</p>
        <p><strong>Anulada el:</strong> {{ $venta->anulada_en?->format('d/m/Y H:i') }}</p>
        <p><strong>Responsable:</strong> {{ $venta->anulador?->name ?? 'No registrado' }}</p>
    @endif

    @if($venta->observaciones)
        <p><strong>Observaciones:</strong> {{ $venta->observaciones }}</p>
    @endif

    <div class="pie">
        Gracias por su preferencia.<br>

    </div>

</body>
</html>